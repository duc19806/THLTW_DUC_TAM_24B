import { ORDER_STATUS } from "@/data/mock";

const orderColors = [
  "bg-yellow-100 text-yellow-700",
  "bg-blue-100 text-blue-700",
  "bg-indigo-100 text-indigo-700",
  "bg-green-100 text-green-700",
  "bg-gray-200 text-gray-600",
];

export default function StatusBadge({ status, type }) {
  const label = type === "order" ? ORDER_STATUS[status] : status === 1 ? "Hiển thị" : "Ẩn";
  const color = type === "order" ? orderColors[status] : status === 1 ? orderColors[3] : orderColors[4];
  return <span className={`rounded-full px-2 py-0.5 text-xs font-medium ${color}`}>{label}</span>;
}
