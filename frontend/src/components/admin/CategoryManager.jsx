"use client";

import { useEffect, useState } from "react";
import { categoryService } from "@/services/apiService";
import { getErrorMessage, getFieldErrors } from "@/lib/axios";
import Alert from "@/components/ui/Alert";
import Field from "@/components/ui/Field";
import Pagination from "@/components/ui/Pagination";
import StatusBadge from "./StatusBadge";
import Table from "./Table";

const PER_PAGE = 3;

export default function CategoryManager({ q, page }) {
  const [result, setResult] = useState(null);
  const [allCategories, setAllCategories] = useState([]);
  const [editing, setEditing] = useState(null);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState("");
  const [errors, setErrors] = useState({});
  const [notice, setNotice] = useState("");
  const [reloadKey, setReloadKey] = useState(0);

  useEffect(() => {
    let ignore = false;
    Promise.all([
      categoryService.getAll({ keyword: q || undefined, page, per_page: PER_PAGE }),
      categoryService.getAll({ all: 1 }),
    ])
      .then(([listRes, allRes]) => {
        if (!ignore) {
          setResult(listRes.data);
          setAllCategories(allRes.data.data ?? []);
          setError("");
        }
      })
      .catch((err) => {
        if (!ignore) setError(getErrorMessage(err));
      })
      .finally(() => {
        if (!ignore) setLoading(false);
      });

    return () => {
      ignore = true;
    };
  }, [q, page, reloadKey]);

  const parents = allCategories.filter((c) => !c.parent_id && c.id !== editing?.id);

  async function handleSubmit(e) {
        e.preventDefault();
    const formEl = e.currentTarget;
    const form = new FormData(formEl);
    const payload = {
      name: form.get("name"),
      slug: form.get("slug") || "",
      parent_id: form.get("parent_id") ? Number(form.get("parent_id")) : null,
      sort_order: Number(form.get("sort_order") || 0),
      status: form.has("status") ? "active" : "hidden",
    };

    setSaving(true);
    setError("");
    setErrors({});
    setNotice("");

    try {
      const res = editing
        ? await categoryService.update(editing.id, payload)
        : await categoryService.create(payload);

      setNotice(res.data.message || (editing ? "Cập nhật thành công." : "Thêm mới thành công."));
      setEditing(null);
      formEl.reset();
      setReloadKey((k) => k + 1);
    } catch (err) {
      setError(getErrorMessage(err));
      setErrors(getFieldErrors(err));
    } finally {
      setSaving(false);
    }
  }

  if (loading && !result) {
    return <p className="py-6 text-center text-gray-500">Đang tải dữ liệu...</p>;
  }

  const categories = result?.data ?? [];
  const meta = result?.meta;

  return (
    <div className="grid items-start gap-6 lg:grid-cols-[320px_1fr]">
      <form
        key={editing?.id ?? "new"}
        onSubmit={handleSubmit}
        className="h-fit space-y-4 rounded-lg border bg-white p-5"
      >
        <h2 className="font-semibold">
          {editing ? `Sửa: ${editing.name}` : "Thêm danh mục"}
        </h2>

        <Alert type="error">{error}</Alert>
        <Alert>{notice}</Alert>

        <Field label="Tên danh mục *" error={errors.name}>
          <input name="name" defaultValue={editing?.name ?? ""} required className="input" />
        </Field>

        <Field label="Slug (bỏ trống để tự tạo)" error={errors.slug}>
          <input name="slug" defaultValue={editing?.slug ?? ""} className="input" />
        </Field>

        <Field label="Danh mục cha" error={errors.parent_id}>
          <select name="parent_id" defaultValue={editing?.parent_id ?? ""} className="input">
            <option value="">-- Không (danh mục gốc) --</option>
            {parents.map((c) => (
              <option key={c.id} value={c.id}>
                {c.name}
              </option>
            ))}
          </select>
        </Field>

        <Field label="Thứ tự" error={errors.sort_order}>
          <input
            type="number"
            name="sort_order"
            min={0}
            defaultValue={editing?.sort_order ?? 0}
            className="input"
          />
        </Field>

        <label className="flex items-center gap-2 text-sm">
          <input
            type="checkbox"
            name="status"
            defaultChecked={editing ? editing.status === "active" : true}
          />{" "}
          Hiển thị
        </label>

        <div className="flex gap-2">
          <button disabled={saving} className="btn disabled:opacity-50">
            {saving ? "Đang lưu..." : editing ? "Cập nhật" : "Thêm mới"}
          </button>
          {editing && (
            <button
              type="button"
              onClick={() => {
                setEditing(null);
                setErrors({});
              }}
              className="btn-outline"
            >
              Hủy
            </button>
          )}
        </div>
      </form>

      <div>
        <Table headers={["ID", "Tên danh mục", "Slug", "Thứ tự", "Trạng thái", "Thao tác"]}>
          {categories.length === 0 && (
            <tr>
              <td colSpan={6} className="text-center text-gray-500">
                Không có danh mục nào.
              </td>
            </tr>
          )}
          {categories.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td className="font-medium">{c.name}</td>
              <td>{c.slug}</td>
              <td>{c.sort_order}</td>
              <td>
                <StatusBadge status={c.status} />
              </td>
              <td className="space-x-3 whitespace-nowrap">
                <button
                  type="button"
                  onClick={() => {
                    setEditing(c);
                    setErrors({});
                    setError("");
                  }}
                  className="text-brand"
                >
                  Sửa
                </button>
              </td>
            </tr>
          ))}
        </Table>

        {meta && (
          <>
            <p className="mt-3 text-sm text-gray-500">Tổng: {meta.total} danh mục</p>
            <Pagination meta={meta} basePath="/admin/categories" query={q ? { q } : {}} />
          </>
        )}
      </div>
    </div>
  );
}