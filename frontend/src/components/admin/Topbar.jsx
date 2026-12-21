import Link from "next/link";

export default function Topbar() {
  return (
    <header className="flex items-center justify-between border-b bg-white px-6 py-3">
      <Link href="/admin" className="text-sm font-medium text-gray-500 hover:text-brand">
        Trang quản trị ShopPC
      </Link>
      <div className="flex items-center gap-3 text-sm">
        <span>
          Xin chào, <b>admin</b>
        </span>
        <Link href="/admin/login" className="btn-outline py-1">
          Đăng xuất
        </Link>
      </div>
    </header>
  );
}
