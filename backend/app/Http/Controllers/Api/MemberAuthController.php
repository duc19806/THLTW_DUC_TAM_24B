<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\MemberResource;
use App\Models\Cart;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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
                // Khách đã có giỏ trước khi đăng nhập -> gộp vào giỏ thành viên
        if ($sessionId = $request->header('X-Cart-Session')) {
            Cart::mergeGuestCart($sessionId, $member);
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

    // PUT /api/auth/profile
    public function updateProfile(Request $request): JsonResponse
    {
        $member = $request->user();

        $validated = $request->validate([
            'full_name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone'     => ['sometimes', 'nullable', 'string', 'max:20'],
            'address'   => ['sometimes', 'nullable', 'string', 'max:255'],
            'avatar'    => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Cập nhật thông tin thành công.',
            'member'  => new MemberResource($member->refresh()),
        ]);
    }

    // POST /api/auth/send-otp
    public function sendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:members,email'],
        ], [
            'email.exists' => 'Email này chưa được đăng ký trong hệ thống.',
        ]);

        $otp = (string) rand(100000, 999999);

        DB::table('password_otps')->where('email', $request->email)->delete();
        DB::table('password_otps')->insert([
            'email'      => $request->email,
            'otp'        => $otp,
            'expires_at' => Carbon::now()->addMinutes(5),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Mail::raw("Mã OTP xác thực đổi mật khẩu của bạn là: {$otp}. Mã có hiệu lực trong 5 phút.", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Mã xác thực OTP đổi mật khẩu');
        });

        return response()->json([
            'message' => 'Mã OTP đã được gửi đến email của bạn.',
        ]);
    }

    // POST /api/auth/verify-otp
    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp'   => ['required', 'string', 'size:6'],
        ]);

        $record = DB::table('password_otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (! $record) {
            return response()->json(['message' => 'Mã OTP không chính xác.'], 400);
        }

        if (Carbon::parse($record->expires_at)->isPast()) {
            return response()->json(['message' => 'Mã OTP đã hết hạn.'], 400);
        }

        return response()->json(['message' => 'Xác thực OTP thành công.']);
    }

    // POST /api/auth/reset-password
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => ['required', 'email', 'exists:members,email'],
            'otp'      => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $record = DB::table('password_otps')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (! $record || Carbon::parse($record->expires_at)->isPast()) {
            return response()->json(['message' => 'Mã OTP không hợp lệ hoặc đã hết hạn.'], 400);
        }

        $member = Member::where('email', $request->email)->first();
        $member->update([
            'password' => $request->password,
        ]);

        DB::table('password_otps')->where('email', $request->email)->delete();

        return response()->json([
            'message' => 'Đổi mật khẩu thành công.',
        ]);
    }
}