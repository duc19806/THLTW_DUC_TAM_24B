import Link from "next/link";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import CategoryManager from "@/components/admin/CategoryManager";

export const metadata = { title: "Quản lý danh mục" };

export default async function AdminCategoriesPage({ searchParams }) {
  const { q = "", page = "1" } = await searchParams;

  return (
    <div>
      <PageHeader title="Quản lý danh mục" />
      <div className="mb-4 flex items-start justify-between gap-4">
        <SearchForm
          action="/admin/categories"
          defaultValue={q}
          placeholder="Tên danh mục..."
        />
        <Link href="/admin/categories/trash" className="btn-outline">
          Thùng rác
        </Link>
      </div>
      <CategoryManager key={q} q={q} page={page} />
    </div>
  );
}