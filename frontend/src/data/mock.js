// Dữ liệu mẫu khớp với các thuộc tính bảng trong database chính (csdl_shoppc + migrations)
// categories, brands, products, members, orders, order_items, cart_items, promotions, banners, menus, posts, contacts, site_configs

export const categories = [
  { id: 1, parent_id: null, name: "Linh kiện PC", slug: "linh-kien-pc", sort_order: 1, is_featured: 1, status: "active" },
  { id: 2, parent_id: 1, name: "CPU - Vi xử lý", slug: "cpu-vi-xu-ly", sort_order: 2, is_featured: 1, status: "active" },
  { id: 3, parent_id: 1, name: "VGA - Card màn hình", slug: "vga-card-man-hinh", sort_order: 3, is_featured: 1, status: "active" },
  { id: 4, parent_id: 1, name: "RAM & Ổ cứng SSD", slug: "ram-o-cung-ssd", sort_order: 4, is_featured: 0, status: "active" },
  { id: 5, parent_id: null, name: "Laptop Gaming", slug: "laptop-gaming", sort_order: 5, is_featured: 1, status: "active" },
  { id: 6, parent_id: null, name: "Màn hình & Gear", slug: "man-hinh-gear", sort_order: 6, is_featured: 1, status: "active" },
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
  {
    id: 1,
    category_id: 2,
    brand_id: 4,
    name: "CPU Intel Core i5-14400F",
    slug: "cpu-intel-core-i5-14400f",
    description: "Bộ vi xử lý Intel thế hệ 14 với 10 nhân 16 luồng, tối ưu cho gaming và đồ họa tầm trung.",
    specs: { socket: "LGA 1700", cores: "10 nhân / 16 luồng", boost: "4.7 GHz" },
    warranty_months: 36,
    price: 5290000,
    sale_price: 4890000,
    quantity: 25,
    thumbnail: null,
    sort_order: 1,
    is_featured: 1,
    status: "active",
  },
  {
    id: 2,
    category_id: 2,
    brand_id: 5,
    name: "CPU AMD Ryzen 5 7500F",
    slug: "cpu-amd-ryzen-5-7500f",
    description: "Kiến trúc Zen 4 mạnh mẽ trên nền tảng AM5, hỗ trợ RAM DDR5 và PCIe 5.0.",
    specs: { socket: "AM5", cores: "6 nhân / 12 luồng", boost: "5.0 GHz" },
    warranty_months: 36,
    price: 4590000,
    sale_price: 4290000,
    quantity: 18,
    thumbnail: null,
    sort_order: 2,
    is_featured: 1,
    status: "active",
  },
  {
    id: 3,
    category_id: 3,
    brand_id: 1,
    name: "VGA ASUS Dual GeForce RTX 4060 OC 8GB",
    slug: "vga-asus-dual-rtx-4060-oc-8gb",
    description: "Card đồ họa kiến trúc Ada Lovelace, hỗ trợ DLSS 3 và Ray Tracing mượt mà ở Full HD.",
    specs: { vram: "8GB GDDR6", bus: "128-bit", psu: "550W" },
    warranty_months: 36,
    price: 8490000,
    sale_price: 7990000,
    quantity: 12,
    thumbnail: null,
    sort_order: 3,
    is_featured: 1,
    status: "active",
  },
  {
    id: 4,
    category_id: 3,
    brand_id: 2,
    name: "VGA MSI GeForce RTX 4070 SUPER Ventus 2X OC 12GB",
    slug: "vga-msi-rtx-4070-super-ventus-2x-12gb",
    description: "Hiệu năng vượt trội cho gaming 2K và dựng hình 3D chuyên nghiệp.",
    specs: { vram: "12GB GDDR6X", bus: "192-bit", psu: "650W" },
    warranty_months: 36,
    price: 16990000,
    sale_price: null,
    quantity: 8,
    thumbnail: null,
    sort_order: 4,
    is_featured: 1,
    status: "active",
  },
  {
    id: 5,
    category_id: 3,
    brand_id: 3,
    name: "VGA Gigabyte Radeon RX 7800 XT Gaming OC 16GB",
    slug: "vga-gigabyte-rx-7800-xt-16gb",
    description: "Dung lượng VRAM 16GB rộng rãi, hệ thống tản nhiệt 3 quạt WINDFORCE mát mẻ.",
    specs: { vram: "16GB GDDR6", bus: "256-bit", psu: "700W" },
    warranty_months: 36,
    price: 14590000,
    sale_price: 13990000,
    quantity: 6,
    thumbnail: null,
    sort_order: 5,
    is_featured: 1,
    status: "active",
  },
  {
    id: 6,
    category_id: 4,
    brand_id: 6,
    name: "RAM Corsair Vengeance RGB 32GB (2x16GB) DDR5 6000MHz",
    slug: "ram-corsair-vengeance-rgb-32gb-ddr5",
    description: "Bộ nhớ DDR5 tốc độ cao tích hợp LED RGB iCUE đồng bộ hệ thống.",
    specs: { capacity: "32GB (2x16GB)", type: "DDR5", bus: "6000MHz" },
    warranty_months: 36,
    price: 3490000,
    sale_price: 3190000,
    quantity: 30,
    thumbnail: null,
    sort_order: 6,
    is_featured: 1,
    status: "active",
  },
  {
    id: 7,
    category_id: 5,
    brand_id: 1,
    name: "Laptop ASUS ROG Strix G16 i7-13650HX / RTX 4060",
    slug: "laptop-asus-rog-strix-g16",
    description: "Laptop gaming màn hình 16 inch 165Hz chuẩn màu sRGB 100%, tản nhiệt 3 quạt.",
    specs: { cpu: "Core i7-13650HX", ram: "16GB DDR5", gpu: "RTX 4060 8GB" },
    warranty_months: 24,
    price: 35990000,
    sale_price: 32990000,
    quantity: 5,
    thumbnail: null,
    sort_order: 7,
    is_featured: 1,
    status: "active",
  },
  {
    id: 8,
    category_id: 5,
    brand_id: 2,
    name: "Laptop MSI Katana 15 B13VEK",
    slug: "laptop-msi-katana-15",
    description: "Thiết kế gọn nhẹ hiệu năng cao cho sinh viên kỹ thuật và game thủ.",
    specs: { cpu: "Core i7-13620H", ram: "16GB", gpu: "RTX 4050 6GB" },
    warranty_months: 24,
    price: 24990000,
    sale_price: null,
    quantity: 0,
    thumbnail: null,
    sort_order: 8,
    is_featured: 0,
    status: "active",
  },
  {
    id: 9,
    category_id: 6,
    brand_id: 1,
    name: "Màn hình ASUS TUF Gaming VG27AQ3A 27 inch 2K 180Hz",
    slug: "man-hinh-asus-tuf-vg27aq3a",
    description: "Tấm nền Fast IPS 1ms, tần số quét 180Hz hỗ trợ FreeSync Premium và G-Sync.",
    specs: { size: "27 inch", resolution: "2560x1440 (2K)", refresh: "180Hz" },
    warranty_months: 36,
    price: 6890000,
    sale_price: 6290000,
    quantity: 14,
    thumbnail: null,
    sort_order: 9,
    is_featured: 1,
    status: "active",
  },
  {
    id: 10,
    category_id: 6,
    brand_id: 7,
    name: "Chuột Logitech G Pro X Superlight 2",
    slug: "chuot-logitech-g-pro-x-superlight-2",
    description: "Chuột không dây siêu nhẹ 60g, cảm biến HERO 2 32000 DPI.",
    specs: { weight: "60g", sensor: "HERO 2", battery: "95 giờ" },
    warranty_months: 24,
    price: 3590000,
    sale_price: 3290000,
    quantity: 20,
    thumbnail: null,
    sort_order: 10,
    is_featured: 0,
    status: "active",
  },
  {
    id: 11,
    category_id: 1,
    brand_id: 3,
    name: "Mainboard Gigabyte B760M AORUS ELITE AX DDR5",
    slug: "mainboard-gigabyte-b760m-aorus-elite-ax",
    description: "Bo mạch chủ mATX hỗ trợ Intel Gen 12/13/14, tích hợp Wi-Fi 6E và 2 khe M.2 PCIe 4.0.",
    specs: { socket: "LGA 1700", chipset: "B760", ram: "4x DDR5" },
    warranty_months: 36,
    price: 4390000,
    sale_price: null,
    quantity: 11,
    thumbnail: null,
    sort_order: 11,
    is_featured: 0,
    status: "active",
  },
  {
    id: 12,
    category_id: 4,
    brand_id: 6,
    name: "SSD Corsair MP600 CORE XT 1TB NVMe Gen4",
    slug: "ssd-corsair-mp600-core-xt-1tb",
    description: "Ổ cứng SSD M.2 PCIe Gen4 tốc độ đọc lên tới 5000MB/s.",
    specs: { capacity: "1TB", interface: "PCIe Gen4 x4", read: "5000 MB/s" },
    warranty_months: 60,
    price: 2190000,
    sale_price: 1890000,
    quantity: 0,
    thumbnail: null,
    sort_order: 12,
    is_featured: 0,
    status: "hidden",
  },
];

export const members = [
  { id: 1, full_name: "Nguyễn Văn An", email: "an.nguyen@gmail.com", role: "member", phone: "0901234567", address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM", status: 1, created_at: "2026-10-01T08:00:00" },
  { id: 2, full_name: "Trần Thị Bình", email: "binh.tran@gmail.com", role: "member", phone: "0912345678", address: "45 Lê Lợi, Quận 1, TP.HCM", status: 1, created_at: "2026-10-05T10:30:00" },
  { id: 3, full_name: "Lê Minh Châu", email: "chau.le@gmail.com", role: "member", phone: "0923456789", address: "88 Cầu Giấy, Hà Nội", status: 0, created_at: "2026-10-12T14:15:00" },
  { id: 4, full_name: "Phạm Quốc Dũng", email: "dung.pham@gmail.com", role: "member", phone: "0934567890", address: "19 Nguyễn Huệ, Đà Nẵng", status: 1, created_at: "2026-11-02T09:45:00" },
  { id: 5, full_name: "Võ Thu Hà", email: "ha.vo@gmail.com", role: "member", phone: "0945678901", address: "102 Võ Văn Ngân, Thủ Đức, TP.HCM", status: 1, created_at: "2026-11-10T16:20:00" },
  { id: 6, full_name: "Quản trị viên ShopPC", email: "admin@shoppc.vn", role: "admin", phone: "0909000111", address: "Trụ sở ShopPC", status: 1, created_at: "2026-09-15T08:00:00" },
];

// Khớp enum orders.order_status trong DB: pending | confirmed | shipping | completed | cancelled
export const ORDER_STATUS_META = {
  pending:   { label: "Chờ xác nhận", color: "bg-yellow-100 text-yellow-700" },
  confirmed: { label: "Đã xác nhận",  color: "bg-blue-100 text-blue-700" },
  shipping:  { label: "Đang giao",    color: "bg-indigo-100 text-indigo-700" },
  completed: { label: "Hoàn tất",     color: "bg-green-100 text-green-700" },
  cancelled: { label: "Đã hủy",       color: "bg-gray-200 text-gray-600" },
};

export const orders = [
  {
    id: 1,
    order_code: "DH2612150001",
    user_id: 1,
    shipping_recipient: "Nguyễn Văn An",
    shipping_phone: "0901234567",
    shipping_address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM",
    promo_code: "GIAM10",
    subtotal: 12880000,
    shipping_fee: 0,
    discount_amount: 200000,
    total_amount: 12680000,
    payment_method: "COD",
    payment_status: "paid",
    order_status: "completed",
    note: "Giao giờ hành chính",
    created_at: "2026-12-15T09:15:00",
  },
  {
    id: 2,
    order_code: "DH2612160002",
    user_id: 2,
    shipping_recipient: "Trần Thị Bình",
    shipping_phone: "0912345678",
    shipping_address: "45 Lê Lợi, Quận 1, TP.HCM",
    promo_code: null,
    subtotal: 4290000,
    shipping_fee: 0,
    discount_amount: 0,
    total_amount: 4290000,
    payment_method: "BANK_TRANSFER",
    payment_status: "paid",
    order_status: "shipping",
    note: null,
    created_at: "2026-12-16T14:02:00",
  },
  {
    id: 3,
    order_code: "DH2612180003",
    user_id: 1,
    shipping_recipient: "Nguyễn Văn An",
    shipping_phone: "0901234567",
    shipping_address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM",
    promo_code: null,
    subtotal: 32990000,
    shipping_fee: 0,
    discount_amount: 0,
    total_amount: 32990000,
    payment_method: "VNPAY",
    payment_status: "paid",
    order_status: "confirmed",
    note: "Kiểm tra seal trước khi giao",
    created_at: "2026-12-18T10:40:00",
  },
  {
    id: 4,
    order_code: "DH2612190004",
    user_id: 4,
    shipping_recipient: "Phạm Quốc Dũng",
    shipping_phone: "0934567890",
    shipping_address: "19 Nguyễn Huệ, Đà Nẵng",
    promo_code: null,
    subtotal: 3290000,
    shipping_fee: 0,
    discount_amount: 0,
    total_amount: 3290000,
    payment_method: "MOMO",
    payment_status: "unpaid",
    order_status: "cancelled",
    note: "Đổi ý sang mẫu khác",
    created_at: "2026-12-19T16:25:00",
  },
  {
    id: 5,
    order_code: "DH2612200005",
    user_id: 5,
    shipping_recipient: "Võ Thu Hà",
    shipping_phone: "0945678901",
    shipping_address: "102 Võ Văn Ngân, Thủ Đức, TP.HCM",
    promo_code: null,
    subtotal: 16990000,
    shipping_fee: 0,
    discount_amount: 0,
    total_amount: 16990000,
    payment_method: "COD",
    payment_status: "unpaid",
    order_status: "pending",
    note: "Gọi trước 30 phút",
    created_at: "2026-12-20T08:05:00",
  },
  {
    id: 6,
    order_code: "DH2612210006",
    user_id: 2,
    shipping_recipient: "Trần Thị Bình",
    shipping_phone: "0912345678",
    shipping_address: "45 Lê Lợi, Quận 1, TP.HCM",
    promo_code: null,
    subtotal: 6290000,
    shipping_fee: 0,
    discount_amount: 0,
    total_amount: 6290000,
    payment_method: "BANK_TRANSFER",
    payment_status: "unpaid",
    order_status: "pending",
    note: null,
    created_at: "2026-12-21T09:30:00",
  },
];

export const orderItems = [
  { id: 1, order_id: 1, variant_id: 1, product_name_snapshot: "CPU Intel Core i5-14400F", variant_name_snapshot: "Tray / Chính hãng", unit_price: 4890000, quantity: 1 },
  { id: 2, order_id: 1, variant_id: 3, product_name_snapshot: "VGA ASUS Dual GeForce RTX 4060 OC 8GB", variant_name_snapshot: "8GB GDDR6", unit_price: 7990000, quantity: 1 },
  { id: 3, order_id: 2, variant_id: 2, product_name_snapshot: "CPU AMD Ryzen 5 7500F", variant_name_snapshot: "Box Chính hãng", unit_price: 4290000, quantity: 1 },
  { id: 4, order_id: 3, variant_id: 7, product_name_snapshot: "Laptop ASUS ROG Strix G16 i7-13650HX / RTX 4060", variant_name_snapshot: "16GB / 512GB / RTX 4060", unit_price: 32990000, quantity: 1 },
  { id: 5, order_id: 4, variant_id: 10, product_name_snapshot: "Chuột Logitech G Pro X Superlight 2", variant_name_snapshot: "Đen", unit_price: 3290000, quantity: 1 },
  { id: 6, order_id: 5, variant_id: 4, product_name_snapshot: "VGA MSI GeForce RTX 4070 SUPER Ventus 2X OC 12GB", variant_name_snapshot: "12GB GDDR6X", unit_price: 16990000, quantity: 1 },
  { id: 7, order_id: 6, variant_id: 9, product_name_snapshot: "Màn hình ASUS TUF Gaming VG27AQ3A 27 inch 2K 180Hz", variant_name_snapshot: "27 inch 2K", unit_price: 6290000, quantity: 1 },
];

export const cartItems = [
  { id: 1, product_id: 1, quantity: 1, price: 4890000 },
  { id: 2, product_id: 6, quantity: 2, price: 3190000 },
];

export const settings = {
  site_name: "ShopPC",
  phone: "1900 6868",
  email: "hotro@shoppc.vn",
  address: "12 Nguyễn Văn Bảo, Gò Vấp, TP.HCM",
  facebook: "https://facebook.com/shoppc",
  shipping_fee: 30000,
  free_shipping_from: 500000,
};

export const postCategories = [
  { id: 1, name: "Tin công nghệ", slug: "tin-cong-nghe", status: "active" },
  { id: 2, name: "Khuyến mãi", slug: "khuyen-mai", status: "active" },
  { id: 3, name: "Hướng dẫn Build PC", slug: "huong-dan-build-pc", status: "active" },
];

export const posts = [
  {
    id: 1,
    post_category_id: 1,
    type: "post",
    title: "Đánh giá Intel Core i5-14400F: Quốc dân phân khúc tầm trung",
    slug: "danh-gia-intel-core-i5-14400f",
    summary: "Hiệu năng đơn nhân và đa nhân ổn định, dễ ghép nối với RTX 4060.",
    content: "<p>Intel Core i5-14400F sở hữu 10 nhân 16 luồng, mức TDP hợp lý, chạy mát với tản khí tầm trung.</p><p>Khi kết hợp cùng RTX 4060 8GB, cấu hình chiến mượt mọi tựa game eSports và AAA ở Full HD.</p>",
    thumbnail: null,
    status: "active",
    created_at: "2026-12-10T08:00:00",
  },
  {
    id: 2,
    post_category_id: 2,
    type: "post",
    title: "Ưu đãi cuối năm: Nhập mã GIAM10 giảm 10% tối đa 200.000đ",
    slug: "uu-dai-cuoi-nam-giam10",
    summary: "Áp dụng cho mọi đơn hàng linh kiện PC từ 500.000đ.",
    content: "<p>Chương trình khuyến mãi áp dụng đến hết tháng 12/2026 cho toàn bộ linh kiện và màn hình tại ShopPC.</p>",
    thumbnail: null,
    status: "active",
    created_at: "2026-12-14T08:00:00",
  },
  {
    id: 3,
    post_category_id: 3,
    type: "post",
    title: "Cách chọn nguồn (PSU) phù hợp cho RTX 4060 và RTX 4070 SUPER",
    slug: "cach-chon-nguon-psu-cho-rtx-4000",
    summary: "Những lưu ý về công suất thực và chuẩn ATX 3.0 khi nâng cấp VGA.",
    content: "<p>Với RTX 4060, nguồn công suất thực từ 550W chuẩn 80 Plus Bronze trở lên là lựa chọn an toàn.</p><p>Đối với RTX 4070 SUPER, nên dùng nguồn 650W–750W có đầu cấp nguồn PCIe 5.0.</p>",
    thumbnail: null,
    status: "active",
    created_at: "2026-12-18T08:00:00",
  },
];

export const pages = [
  { id: 1, type: "page", title: "Giới thiệu ShopPC", slug: "gioi-thieu", content: "<p>ShopPC chuyên cung cấp linh kiện máy tính, PC Gaming, Laptop chính hãng với chế độ bảo hành minh bạch.</p>", status: "active", updated_at: "2026-12-01T08:00:00" },
  { id: 2, type: "page", title: "Chính sách bảo hành & đổi trả", slug: "chinh-sach-doi-tra", content: "<p>Hỗ trợ 1 đổi 1 trong 7 ngày đầu nếu phát sinh lỗi phần cứng từ nhà sản xuất.</p>", status: "active", updated_at: "2026-12-01T08:00:00" },
  { id: 3, type: "page", title: "Hướng dẫn mua hàng", slug: "huong-dan-mua-hang", content: "<p>Bước 1: Chọn linh kiện cần mua. Bước 2: Kiểm tra giỏ hàng. Bước 3: Điền thông tin giao hàng và đặt hàng.</p>", status: "active", updated_at: "2026-12-01T08:00:00" },
];

export const menus = [
  { id: 1, parent_id: null, title: "Trang chủ", url: "/", position: "header", sort_order: 1, status: "active" },
  { id: 2, parent_id: null, title: "Sản phẩm", url: "/products", position: "header", sort_order: 2, status: "active" },
  { id: 3, parent_id: null, title: "Tin tức", url: "/posts", position: "header", sort_order: 3, status: "active" },
  { id: 4, parent_id: null, title: "Liên hệ", url: "/contact", position: "header", sort_order: 4, status: "active" },
  { id: 5, parent_id: null, title: "Giới thiệu", url: "/pages/gioi-thieu", position: "footer", sort_order: 1, status: "active" },
  { id: 6, parent_id: null, title: "Chính sách đổi trả", url: "/pages/chinh-sach-doi-tra", position: "footer", sort_order: 2, status: "active" },
  { id: 7, parent_id: null, title: "Hướng dẫn mua hàng", url: "/pages/huong-dan-mua-hang", position: "footer", sort_order: 3, status: "active" },
];

export const banners = [
  { id: 1, title: "Build PC Gaming Chuẩn Hiệu Năng – Bảo Hành Chính Hãng", image_url: null, link_url: "/products", sort_order: 1, status: "active" },
  { id: 2, title: "VGA RTX 40 Series Giảm Giá Sốc Cuối Năm", image_url: null, link_url: "/products?category=vga-card-man-hinh", sort_order: 2, status: "active" },
];

export const promotions = [
  { id: 1, code: "GIAM10", name: "Giảm 10% tối đa 200.000đ", discount_type: "percent", discount_value: 10, min_order_amount: 500000, max_discount: 200000, quantity: 100, used_count: 12, start_date: "2026-12-01T00:00:00", end_date: "2026-12-31T23:59:59", status: "active" },
  { id: 2, code: "FREESHIP", name: "Giảm phí ship 30.000đ", discount_type: "fixed", discount_value: 30000, min_order_amount: 0, max_discount: null, quantity: 50, used_count: 50, start_date: "2026-11-01T00:00:00", end_date: "2026-11-30T23:59:59", status: "inactive" },
];

export const contacts = [
  { id: 1, full_name: "Ngô Thị Lan", email: "lan.ngo@gmail.com", phone: "0967890123", message: "Mình cần tư vấn build bộ PC tầm 20 triệu phục vụ đồ họa 3D.", status: "new", admin_reply: null, created_at: "2026-12-20T10:00:00" },
  { id: 2, full_name: "Bùi Văn Nam", email: "nam.bui@gmail.com", phone: "0978123456", message: "Hỏi thủ tục bảo hành RAM Corsair.", status: "replied", admin_reply: "Đã gọi điện hướng dẫn gửi bảo hành tại chi nhánh Gò Vấp.", created_at: "2026-12-18T15:30:00" },
];

export const stockLogs = [
  { id: 1, variant_id: 1, product_name: "CPU Intel Core i5-14400F", type: "import", quantity: 30, note: "Nhập lô hàng tháng 12 từ NPP Viễn Sơn", created_by: "Quản trị viên", created_at: "2026-12-05T09:00:00" },
  { id: 2, variant_id: 3, product_name: "VGA ASUS Dual GeForce RTX 4060 OC 8GB", type: "export", quantity: 2, note: "Xuất bán đơn hàng DH2612150001", created_by: "Quản trị viên", created_at: "2026-12-15T14:00:00" },
];

// ---- Hàm tiện ích truy vấn dữ liệu mẫu ----
export function getProductBySlug(slug) {
  return products.find((p) => p.slug === slug && p.status === "active");
}

export function getProductById(id) {
  return products.find((p) => p.id === Number(id));
}

export function getCategoryName(id) {
  return categories.find((c) => c.id === id)?.name ?? "—";
}

export function getBrandName(id) {
  return brands.find((b) => b.id === id)?.name ?? "—";
}

export function getCartLines() {
  return cartItems.map((item) => ({
    ...item,
    product: getProductById(item.product_id),
    subtotal: item.price * item.quantity,
  }));
}

export function getOrderItems(orderId) {
  return orderItems.filter((i) => i.order_id === Number(orderId));
}
