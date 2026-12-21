import Link from "next/link";

export default function Pagination({ meta, basePath, query = {} }) {
  const { current_page, last_page } = meta;
  if (last_page <= 1) return null;

  const hrefFor = (page) => {
    const params = new URLSearchParams();
    Object.entries(query).forEach(([key, val]) => {
      if (val !== undefined && val !== null && val !== "") {
        params.set(key, String(val));
      }
    });
    params.set("page", String(page));
    return `${basePath}?${params.toString()}`;
  };

  const pages = Array.from({ length: last_page }, (_, i) => i + 1);
  const base = "rounded-md border px-3 py-1.5 text-sm";

  return (
    <nav className="mt-6 flex justify-center gap-1">
      {current_page > 1 && (
        <Link href={hrefFor(current_page - 1)} className={`${base} bg-white hover:bg-gray-100`}>
          «
        </Link>
      )}
      {pages.map((p) => (
        <Link
          key={p}
          href={hrefFor(p)}
          className={`${base} ${
            p === current_page ? "border-brand bg-brand text-white" : "bg-white hover:bg-gray-100"
          }`}
        >
          {p}
        </Link>
      ))}
      {current_page < last_page && (
        <Link href={hrefFor(current_page + 1)} className={`${base} bg-white hover:bg-gray-100`}>
          »
        </Link>
      )}
    </nav>
  );
}
