import Link from "next/link";
import { categories, products } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export const metadata = { title: "Quản lý danh mục" };

export default async function AdminCategoriesPage({ searchParams }) {
  const { edit } = await searchParams;
  const editing = categories.find((c) => c.id === Number(edit));
  const countProducts = (id) => products.filter((p) => p.category_id === id).length;
  const parents = categories.filter((c) => !c.parent_id && c.id !== editing?.id);

  return (
    <div>
      <PageHeader title="Quản lý danh mục" />
      <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
        <DemoForm
          key={editing?.id ?? "new"}
          className="h-fit space-y-4 rounded-lg border bg-white p-5"
          message={editing ? "Đã cập nhật danh mục (dữ liệu mẫu)." : "Đã thêm danh mục (dữ liệu mẫu)."}
        >
          <h2 className="font-semibold">
            {editing ? `Sửa: ${editing.name}` : "Thêm danh mục"}
          </h2>
          <Field label="Tên danh mục">
            <input name="name" defaultValue={editing?.name} required className="input" />
          </Field>
          <Field label="Slug">
            <input name="slug" defaultValue={editing?.slug} className="input" />
          </Field>
          <Field label="Danh mục cha">
            <select name="parent_id" defaultValue={editing?.parent_id ?? ""} className="input">
              <option value="">-- Không (danh mục gốc) --</option>
              {parents.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.name}
                </option>
              ))}
            </select>
          </Field>
          <Field label="Thứ tự">
            <input type="number" name="sort_order" min={0} defaultValue={editing?.sort_order ?? 0} className="input" />
          </Field>
          <Field label="Trạng thái">
            <select name="status" defaultValue={editing?.status ?? "active"} className="input">
              <option value="active">Hiển thị (active)</option>
              <option value="hidden">Ẩn (hidden)</option>
            </select>
          </Field>
          <label className="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" defaultChecked={editing?.is_featured === 1} /> Nổi bật
          </label>
          <div className="flex gap-2">
            <button className="btn">{editing ? "Cập nhật" : "Thêm mới"}</button>
            {editing && (
              <Link href="/admin/categories" className="btn-outline">
                Hủy
              </Link>
            )}
          </div>
        </DemoForm>

        <Table headers={["ID", "Tên danh mục", "Slug", "Số SP", "Trạng thái", "Thao tác"]}>
          {categories.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td className="font-medium">
                {c.parent_id ? "— " : ""}
                {c.name}
              </td>
              <td>{c.slug}</td>
              <td>{countProducts(c.id)}</td>
              <td>
                <StatusBadge status={c.status} />
              </td>
              <td className="space-x-3 whitespace-nowrap">
                <Link href={`/admin/categories?edit=${c.id}`} className="text-brand hover:underline">
                  Sửa
                </Link>
                <button className="text-accent hover:underline">Xóa</button>
              </td>
            </tr>
          ))}
        </Table>
      </div>
    </div>
  );
}
