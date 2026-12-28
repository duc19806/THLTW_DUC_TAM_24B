"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { catalogService, productService } from "@/services/apiService";
import { getErrorMessage } from "@/lib/axios";
import { formatPrice } from "@/lib/format";
import Alert from "@/components/ui/Alert";
import StatCard from "./StatCard";
import StatusBadge from "./StatusBadge";
import Table from "./Table";

export default function DashboardOverview() {
  const [data, setData] = useState(null);
  const [error, setError] = useState("");

  useEffect(() => {
    let ignore = false;

    Promise.all([
      productService.getAll({ page: 1, per_page: 5 }),
      catalogService.getCategories(),
      catalogService.getBrands(),
    ])
      .then(([prodRes, catRes, brandRes]) => {
        if (ignore) return;
        setData({
          products: prodRes.data.data ?? [],
          totalProducts: prodRes.data.meta?.total ?? 0,
          totalCategories: catRes.data.meta?.total ?? (catRes.data.data?.length ?? 0),
          totalBrands: brandRes.data.meta?.total ?? (brandRes.data.data?.length ?? 0),
        });
        setError("");
      })
      .catch((err) => {
        if (!ignore) setError(getErrorMessage(err));
      });

    return () => {
      ignore = true;
    };
  }, []);

  if (error) return <Alert type="error">{error}</Alert>;
  if (!data) return <p className="py-6 text-center text-gray-500">Đang tải dữ liệu...</p>;

  const { products, totalProducts, totalCategories, totalBrands } = data;
  const activeCount = products.filter(
    (p) => p.status === 1 || p.status === "active"
  ).length;

  return (
    <div className="space-y-6">
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Tổng sản phẩm" value={totalProducts} />
        <StatCard label="Hiển thị (trang 1)" value={`${activeCount}/${products.length}`} />
        <StatCard label="Danh mục" value={totalCategories} />
        <StatCard label="Thương hiệu" value={totalBrands} />
      </div>

      <section>
        <div className="mb-3 flex items-center justify-between">
          <h2 className="text-lg font-semibold">Sản phẩm mới nhất</h2>
          <Link href="/admin/products" className="text-sm text-brand hover:underline">
            Xem tất cả →
          </Link>
        </div>
        <Table headers={["ID", "Tên sản phẩm", "Danh mục", "Nhãn hàng", "Giá bán", "Trạng thái"]}>
          {products.length === 0 && (
            <tr>
              <td colSpan={6} className="text-center text-gray-500">
                Chưa có sản phẩm nào.
              </td>
            </tr>
          )}
          {products.map((p) => (
            <tr key={p.id}>
              <td>{p.id}</td>
              <td className="font-medium">
                <Link href={`/admin/products/${p.id}/edit`} className="hover:text-brand">
                  {p.name}
                </Link>
              </td>
              <td>{p.category?.name ?? "—"}</td>
              <td>{p.brand?.name ?? "—"}</td>
              <td>{formatPrice(p.final_price ?? p.sale_price ?? p.price)}</td>
              <td>
                <StatusBadge status={p.status} />
              </td>
            </tr>
          ))}
        </Table>
      </section>
    </div>
  );
}
