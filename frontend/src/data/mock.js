export const categories = [
  { id: 1, parent_id: null, name: "Linh kiện PC", slug: "linh-kien-pc", sort_order: 1, is_featured: 1, status: "active" },
  { id: 2, parent_id: 1, name: "CPU - Vi xử lý", slug: "cpu-vi-xu-ly", sort_order: 2, is_featured: 1, status: "active" },
  { id: 3, parent_id: 1, name: "VGA - Card màn hình", slug: "vga-card-man-hinh", sort_order: 3, is_featured: 1, status: "active" },
  { id: 4, parent_id: 1, name: "RAM & Ổ cứng SSD", slug: "ram-o-cung-ssd", sort_order: 4, is_featured: 0, status: "active" },
  { id: 5, parent_id: 1, name: "Mainboard - Bo mạch chủ", slug: "mainboard-bo-mach-chu", sort_order: 5, is_featured: 0, status: "active" },
  { id: 6, parent_id: 1, name: "Nguồn PSU & Tản nhiệt", slug: "nguon-psu-tan-nhiet", sort_order: 6, is_featured: 0, status: "active" },
  { id: 7, parent_id: null, name: "Laptop Gaming", slug: "laptop-gaming", sort_order: 7, is_featured: 1, status: "active" },
  { id: 8, parent_id: null, name: "Màn hình & Gear", slug: "man-hinh-gear", sort_order: 8, is_featured: 1, status: "active" },
  { id: 9, parent_id: 8, name: "Bàn phím cơ", slug: "ban-phim-co", sort_order: 9, is_featured: 0, status: "hidden" },
];

export const banners = [
  { id: 1, title: "Build PC Gaming Chuẩn Hiệu Năng – Bảo Hành Chính Hãng", image_url: null, link_url: "/products", sort_order: 1, status: "active" },
  { id: 2, title: "VGA RTX 40 Series Giảm Giá Sốc Cuối Năm", image_url: null, link_url: "/products?category=vga-card-man-hinh", sort_order: 2, status: "active" },
  { id: 3, title: "Combo CPU + Mainboard DDR5 Trả Góp 0%", image_url: null, link_url: "/products?category=cpu-vi-xu-ly", sort_order: 3, status: "active" },
  { id: 4, title: "Laptop Gaming ROG & Katana Sẵn Hàng", image_url: null, link_url: "/products?category=laptop-gaming", sort_order: 4, status: "active" },
  { id: 5, title: "Màn Hình 2K 180Hz Tối Ưu Cho FPS", image_url: null, link_url: "/products?category=man-hinh-gear", sort_order: 5, status: "hidden" },
];

export const brands = [
  { id: 1, name: "ASUS", slug: "asus", sort_order: 1, status: "active" },
  { id: 2, name: "MSI", slug: "msi", sort_order: 2, status: "active" },
  { id: 3, name: "Gigabyte", slug: "gigabyte", sort_order: 3, status: "active" },
  { id: 4, name: "Intel", slug: "intel", sort_order: 4, status: "active" },
  { id: 5, name: "AMD", slug: "amd", sort_order: 5, status: "active" },
  { id: 6, name: "Corsair", slug: "corsair", sort_order: 6, status: "active" },
  { id: 7, name: "Logitech", slug: "logitech", sort_order: 7, status: "hidden" },
];

export const products = [
  { id: 1, category_id: 2, brand_id: 4, name: "CPU Intel Core i5-14400F", slug: "cpu-intel-core-i5-14400f", price: 5290000, sale_price: 4890000, quantity: 25, thumbnail: null, is_featured: 1, status: "active" },
  { id: 2, category_id: 2, brand_id: 5, name: "CPU AMD Ryzen 5 7500F", slug: "cpu-amd-ryzen-5-7500f", price: 4590000, sale_price: 4290000, quantity: 18, thumbnail: null, is_featured: 1, status: "active" },
  { id: 3, category_id: 2, brand_id: 5, name: "CPU AMD Ryzen 7 7800X3D", slug: "cpu-amd-ryzen-7-7800x3d", price: 11290000, sale_price: 10690000, quantity: 9, thumbnail: null, is_featured: 1, status: "active" },
  { id: 4, category_id: 3, brand_id: 1, name: "VGA ASUS Dual GeForce RTX 4060 OC 8GB", slug: "vga-asus-dual-rtx-4060-oc-8gb", price: 8490000, sale_price: 7990000, quantity: 12, thumbnail: null, is_featured: 1, status: "active" },
  { id: 5, category_id: 3, brand_id: 2, name: "VGA MSI GeForce RTX 4070 SUPER Ventus 2X OC 12GB", slug: "vga-msi-rtx-4070-super-ventus-2x-12gb", price: 16990000, sale_price: null, quantity: 8, thumbnail: null, is_featured: 1, status: "active" },
  { id: 6, category_id: 3, brand_id: 3, name: "VGA Gigabyte Radeon RX 7800 XT Gaming OC 16GB", slug: "vga-gigabyte-rx-7800-xt-16gb", price: 14590000, sale_price: 13990000, quantity: 6, thumbnail: null, is_featured: 1, status: "active" },
  { id: 7, category_id: 4, brand_id: 6, name: "RAM Corsair Vengeance RGB 32GB (2x16GB) DDR5 6000MHz", slug: "ram-corsair-vengeance-rgb-32gb-ddr5", price: 3490000, sale_price: 3190000, quantity: 30, thumbnail: null, is_featured: 1, status: "active" },
  { id: 8, category_id: 4, brand_id: 6, name: "SSD Corsair MP600 CORE XT 1TB NVMe Gen4", slug: "ssd-corsair-mp600-core-xt-1tb", price: 2190000, sale_price: 1890000, quantity: 22, thumbnail: null, is_featured: 0, status: "active" },
  { id: 9, category_id: 5, brand_id: 3, name: "Mainboard Gigabyte B760M AORUS ELITE AX DDR5", slug: "mainboard-gigabyte-b760m-aorus-elite-ax", price: 4390000, sale_price: null, quantity: 11, thumbnail: null, is_featured: 0, status: "active" },
  { id: 10, category_id: 5, brand_id: 1, name: "Mainboard ASUS TUF GAMING B650M-PLUS WIFI", slug: "mainboard-asus-tuf-b650m-plus-wifi", price: 5190000, sale_price: 4890000, quantity: 7, thumbnail: null, is_featured: 0, status: "active" },
  { id: 11, category_id: 6, brand_id: 6, name: "Nguồn Corsair RM750e 750W 80 Plus Gold ATX 3.0", slug: "nguon-corsair-rm750e-750w", price: 2890000, sale_price: 2650000, quantity: 16, thumbnail: null, is_featured: 0, status: "active" },
  { id: 12, category_id: 6, brand_id: 1, name: "Tản nhiệt nước AIO ASUS TUF Gaming LC II 240 ARGB", slug: "tan-nhiet-asus-tuf-lc-ii-240", price: 2590000, sale_price: null, quantity: 0, thumbnail: null, is_featured: 0, status: "active" },
  { id: 13, category_id: 7, brand_id: 1, name: "Laptop ASUS ROG Strix G16 i7-13650HX / RTX 4060", slug: "laptop-asus-rog-strix-g16", price: 35990000, sale_price: 32990000, quantity: 5, thumbnail: null, is_featured: 1, status: "active" },
  { id: 14, category_id: 7, brand_id: 2, name: "Laptop MSI Katana 15 B13VEK", slug: "laptop-msi-katana-15", price: 24990000, sale_price: null, quantity: 0, thumbnail: null, is_featured: 0, status: "active" },
  { id: 15, category_id: 8, brand_id: 1, name: "Màn hình ASUS TUF Gaming VG27AQ3A 27 inch 2K 180Hz", slug: "man-hinh-asus-tuf-vg27aq3a", price: 6890000, sale_price: 6290000, quantity: 14, thumbnail: null, is_featured: 1, status: "active" },
  { id: 16, category_id: 8, brand_id: 7, name: "Chuột Logitech G Pro X Superlight 2", slug: "chuot-logitech-g-pro-x-superlight-2", price: 3590000, sale_price: 3290000, quantity: 20, thumbnail: null, is_featured: 0, status: "active" },
  { id: 17, category_id: 9, brand_id: 6, name: "Bàn phím cơ Corsair K70 CORE RGB", slug: "ban-phim-co-corsair-k70-core", price: 2790000, sale_price: 2490000, quantity: 4, thumbnail: null, is_featured: 0, status: "hidden" },
];

export const ORDER_STATUS_META = {
  pending:   { label: "Chờ xác nhận", color: "bg-yellow-100 text-yellow-700" },
  confirmed: { label: "Đã xác nhận",  color: "bg-blue-100 text-blue-700" },
  shipping:  { label: "Đang giao",    color: "bg-indigo-100 text-indigo-700" },
  completed: { label: "Hoàn tất",     color: "bg-green-100 text-green-700" },
  cancelled: { label: "Đã hủy",       color: "bg-gray-200 text-gray-600" },
};

export function getCategoryName(id) {
  return categories.find((c) => c.id === Number(id))?.name ?? "—";
}

export function getBrandName(id) {
  return brands.find((b) => b.id === Number(id))?.name ?? "—";
}
export function getProductById(id) {
  return products.find((p) => p.id === Number(id)) ?? null;
}