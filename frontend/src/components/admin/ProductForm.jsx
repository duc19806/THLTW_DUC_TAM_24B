import Link from "next/link";
import { categories, brands } from "@/data/mock";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

export default function ProductForm({ product }) {
  const p = product ?? {};
  const isEdit = Boolean(product);

  return (
    <DemoForm
      className="space-y-4 rounded-lg border bg-white p-6"
      message={
        isEdit
          ? "Đã lưu thay đổi sản phẩm (dữ liệu mẫu)."
          : "Đã thêm sản phẩm mới (dữ liệu mẫu)."
      }
    >
      <div className="grid gap-4 md:grid-cols-2">
        <Field label="Tên sản phẩm">
          <input name="name" defaultValue={p.name} required className="input" />
        </Field>
        <Field label="Slug">
          <input name="slug" defaultValue={p.slug} className="input" />
        </Field>
        <Field label="Danh mục">
          <select name="category_id" defaultValue={p.category_id ?? ""} required className="input">
            <option value="">-- Chọn danh mục --</option>
            {categories.map((c) => (
              <option key={c.id} value={c.id}>
                {c.name}
              </option>
            ))}
          </select>
        </Field>
        <Field label="Thương hiệu">
          <select name="brand_id" defaultValue={p.brand_id ?? ""} required className="input">
            <option value="">-- Chọn thương hiệu --</option>
            {brands.map((b) => (
              <option key={b.id} value={b.id}>
                {b.name}
              </option>
            ))}
          </select>
        </Field>
        <Field label="Giá bán (VNĐ)">
          <input type="number" name="price" min={0} defaultValue={p.price} required className="input" />
        </Field>
        <Field label="Giá khuyến mãi (VNĐ)">
          <input type="number" name="sale_price" min={0} defaultValue={p.sale_price ?? ""} className="input" />
        </Field>
        <Field label="Bảo hành (tháng)">
          <input type="number" name="warranty_months" min={0} defaultValue={p.warranty_months ?? 12} className="input" />
        </Field>
        <Field label="Số lượng tồn">
          <input type="number" name="quantity" min={0} defaultValue={p.quantity ?? 0} className="input" />
        </Field>
      </div>

      <Field label="Mô tả">
        <textarea name="description" rows={3} defaultValue={p.description} className="input" />
      </Field>

      <Field label="Trạng thái">
        <select name="status" defaultValue={p.status ?? "active"} className="input max-w-xs">
          <option value="active">Hiển thị (active)</option>
          <option value="hidden">Ẩn (hidden)</option>
        </select>
      </Field>

      <div className="flex gap-2">
        <button className="btn">{isEdit ? "Cập nhật" : "Thêm mới"}</button>
        <Link href="/admin/products" className="btn-outline">
          Quay lại
        </Link>
      </div>
    </DemoForm>
  );
}
