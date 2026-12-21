export default function Table({ headers, children }) {
  return (
    <div className="overflow-x-auto rounded-lg border bg-white">
      <table className="w-full text-sm">
        <thead className="bg-gray-50 text-left text-gray-600">
          <tr>
            {headers.map((h, i) => (
              <th key={h || i} className="px-4 py-3 font-medium">
                {h}
              </th>
            ))}
          </tr>
        </thead>
        <tbody className="[&_td]:border-t [&_td]:px-4 [&_td]:py-3">{children}</tbody>
      </table>
    </div>
  );
}
