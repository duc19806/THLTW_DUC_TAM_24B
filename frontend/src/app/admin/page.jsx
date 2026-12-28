import { categories, banners, products } from "@/data/mock";
import { formatPrice, formatDate } from "@/lib/format";
import StatCard from "@/components/admin/StatCard";
import StatusBadge from "@/components/admin/StatusBadge";
import Table from "@/components/admin/Table";

export const metadata = { title: "Tổng quan" };

export default function AdminHomePage() {
  const activeProducts = products.filter((p) => p.status === "active").length;
  const activeCategories = categories.filter((c) => c.status === "active").length;
  const activeBanners = banners.filter((b) => b.status === "active").length;
  const inventoryValue = products.reduce(
    (sum, p) => sum + (p.sale_price ?? p.price) * p.quantity,
    0
  );
  const recentProducts = [...products].sort((a, b) => b.id - a.id).slice(0, 5);

  return (
    <div className="space-y-6">
      <h1 className="text-2xl font-bold">Tổng quan</h1>

      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Giá trị tồn kho" value={formatPrice(inventoryValue)} />
        <StatCard label="Sản phẩm hiển thị" value={`${activeProducts}/${products.length}`} />
        <StatCard label="Danh mục hiển thị" value={`${activeCategories}/${categories.length}`} />
        <StatCard label="Banner hiển thị" value={`${activeBanners}/${banners.length}`} />
      </div>

      <section>
        <h2 className="mb-3 text-lg font-semibold">Sản phẩm mới cập nhật</h2>
        <Table headers={["ID", "Tên sản phẩm", "Giá bán", "Tồn kho", "Trạng thái"]}>
          {recentProducts.map((p) => (
            <tr key={p.id}>
              <td>{p.id}</td>
              <td className="font-medium">{p.name}</td>
              <td>{formatPrice(p.sale_price ?? p.price)}</td>
              <td>{p.quantity}</td>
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