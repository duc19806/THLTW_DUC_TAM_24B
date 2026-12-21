import Link from "next/link";

export default function PageHeader({ title, actionHref, actionLabel }) {
  return (
    <div className="mb-6 flex items-center justify-between gap-4">
      <h1 className="text-2xl font-bold">{title}</h1>
      {actionHref && (
        <Link href={actionHref} className="btn">
          {actionLabel}
        </Link>
      )}
    </div>
  );
}
