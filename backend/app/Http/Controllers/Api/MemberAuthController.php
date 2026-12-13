<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberAuthController extends Controller
{
    // POST /api/auth/register — Đăng ký tài khoản thành viên mới
    public function register(RegisterRequest $request): JsonResponse
    {
        // Lưu thông tin thành viên mới vào bảng members (mật khẩu tự băm trong Model)
        $member = Member::create($request->validated());

        // Tạo token đăng nhập Sanctum cho thành viên vừa đăng ký
        $token = $member->createToken('member-token')->plainTextToken;

        // Trả về token (Bearer) và thông tin thành viên kèm mã 201 Created
        return response()->json([
            'message'    => 'Đăng ký thành công.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'member'     => new MemberResource($member->refresh()),
        ], 201);
    }

    // POST /api/auth/login — Đăng nhập thành viên
    public function login(Request $request): JsonResponse
    {
        // Kiểm tra email và password gửi lên
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Tìm thành viên theo email
        $member = Member::where('email', $data['email'])->first();

        // Không tìm thấy hoặc sai mật khẩu -> trả 401
        if (! $member || ! Hash::check($data['password'], $member->password)) {
            return response()->json(['message' => 'Email hoặc mật khẩu không đúng.'], 401);
        }

        // Tài khoản bị khóa (status khác 1) -> trả 403
        if ($member->status !== 1) {
            return response()->json(['message' => 'Tài khoản đã bị khóa.'], 403);
        }

        // Tạo token mới cho phiên đăng nhập hiện tại
        $token = $member->createToken('member-token')->plainTextToken;

        return response()->json([
            'message'    => 'Đăng nhập thành công.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'member'     => new MemberResource($member),
        ]);
    }

    // POST /api/auth/logout — Đăng xuất (xóa token đang dùng)
    public function logout(Request $request): JsonResponse
    {
        // Xóa token hiện tại trong bảng personal_access_tokens (các thiết bị khác không bị ảnh hưởng)
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }

    // GET /api/auth/me — Lấy thông tin thành viên đang đăng nhập
    public function me(Request $request): MemberResource
    {
        // $request->user() là thành viên tương ứng với Bearer token gửi lên
        return new MemberResource($request->user());
    }
}