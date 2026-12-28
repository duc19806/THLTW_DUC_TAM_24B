import Link from "next/link";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import BrandManager from "@/components/admin/BrandManager";

export const metadata = { title: "Quản lý nhãn hàng" };

export default async function AdminBrandsPage({ searchParams }) {
  const { q = "", page = "1" } = await searchParams;

  return (
    <div>
      <PageHeader title="Quản lý nhãn hàng" />
      <div className="mb-4 flex items-start justify-between gap-4">
        <SearchForm
          action="/admin/brands"
          defaultValue={q}
          placeholder="Tên nhãn hàng..."
        />
        <Link href="/admin/brands/trash" className="btn-outline">
          Thùng rác
        </Link>
      </div>
      <BrandManager key={q} q={q} page={page} />
    </div>
  );
}