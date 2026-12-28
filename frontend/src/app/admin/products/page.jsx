import Link from "next/link";
import PageHeader from "@/components/admin/PageHeader";
import SearchForm from "@/components/admin/SearchForm";
import ProductTable from "@/components/admin/ProductTable";
import Alert from "@/components/ui/Alert";

export const metadata = { title: "Sản phẩm" };

const MESSAGES = {
  created: "Đã thêm sản phẩm thành công.",
  updated: "Đã cập nhật sản phẩm thành công.",
};

export default async function AdminProductsPage({ searchParams }) {
  const { q = "", page = "1", success } = await searchParams;

  return (
    <div className="space-y-4">
      <PageHeader
        title="Sản phẩm"
        actionHref="/admin/products/create"
        actionLabel="+ Thêm sản phẩm"
      />

      {MESSAGES[success] && <Alert>{MESSAGES[success]}</Alert>}

      <div className="flex flex-wrap items-center justify-between gap-3">
        <SearchForm
          action="/admin/products"
          defaultValue={q}
          placeholder="Tên hoặc SKU..."
        />
        <Link href="/admin/products/trash" className="btn-outline">
          Thùng rác
        </Link>
      </div>

      <ProductTable key={q} q={q} page={page} />
    </div>
  );
}
