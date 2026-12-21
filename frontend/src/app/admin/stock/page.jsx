import { stockLogs } from "@/data/mock";
import { formatDate } from "@/lib/format";
import PageHeader from "@/components/admin/PageHeader";
import Table from "@/components/admin/Table";

export const metadata = { title: "Kho hàng" };

export default function AdminStockPage() {
  return (
    <div>
      <PageHeader title="Lịch sử nhập / xuất kho" />
      <Table headers={["ID", "Sản phẩm", "Loại", "Số lượng", "Ghi chú", "Người lập", "Ngày lập"]}>
        {stockLogs.map((r) => (
          <tr key={r.id}>
            <td className="font-mono font-semibold">#{r.id}</td>
            <td className="font-medium">{r.product_name}</td>
            <td>
              <span
                className={`rounded-full px-2 py-0.5 text-xs ${
                  r.type === "import"
                    ? "bg-green-100 text-green-700"
                    : "bg-yellow-100 text-yellow-700"
                }`}
              >
                {r.type === "import" ? "Nhập kho" : "Xuất kho"}
              </span>
            </td>
            <td>{r.quantity}</td>
            <td>{r.note}</td>
            <td>{r.created_by}</td>
            <td>{formatDate(r.created_at)}</td>
          </tr>
        ))}
      </Table>
    </div>
  );
}
