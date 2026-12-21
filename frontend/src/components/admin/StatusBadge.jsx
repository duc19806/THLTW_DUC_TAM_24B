import { ORDER_STATUS_META } from "@/data/mock";

export default function StatusBadge({ status, type }) {
  if (type === "order") {
    const meta = ORDER_STATUS_META[status] ?? {
      label: String(status),
      color: "bg-gray-200 text-gray-600",
    };
    return (
      <span className={`rounded-full px-2 py-0.5 text-xs font-medium ${meta.color}`}>
        {meta.label}
      </span>
    );
  }

  const isActive = status === "active" || status === 1;
  return (
    <span
      className={`rounded-full px-2 py-0.5 text-xs font-medium ${
        isActive ? "bg-green-100 text-green-700" : "bg-gray-200 text-gray-600"
      }`}
    >
      {isActive ? "Hiển thị" : "Ẩn"}
    </span>
  );
}
