# web
# LENLUN – Cà phê & Trà (Website Bán Hàng WordPress)

Đồ án môn học **Phần mềm Mã nguồn mở**.

- **Website:** https://lenlun.id.vn
- **GitHub:** https://github.com/namnamh234/web

---

## 1. Thành viên nhóm & Phân công nhiệm vụ

| STT | Họ và tên | Vai trò / Phần phụ trách |
|---|---|---|
| 1 | **Nguyễn Thanh Nam** *(Nhóm trưởng)* | Tên miền `lenlun.id.vn` + HTTPS, cài đặt WordPress, tích hợp Plugin **Trợ lí LUN (Gemini AI)**, kết nối Google Analytics & Google Search Console |
| 2 | **Lê Hoàng Tỷ Phúc** | Giao diện & Đáp ứng (UI/UX Mobile/PC), thực đơn 14 món, giỏ hàng, mã giảm giá, tối ưu tốc độ PageSpeed |
| 3 | **Nguyễn Hoàng Long** | Plugin tiện ích: **Nút liên hệ Zalo/Facebook** (`lenlun-contact-buttons.php`) & **Thanh toán VietQR động** (`lenlun-vietqr-payment.php`), kiểm thử 2 cách thanh toán & Form liên hệ |
| 4 | **Nguyễn Duy Minh** | Nội dung & SEO: kiểm duyệt và đăng **20 bài viết chuẩn SEO**, quản lý `robots.txt`, `wp-sitemap.xml` và theo dõi index Google |
| 5 | **Phạm Khánh Hưng** | Bảo mật & Sao lưu (**Limit Login Attempts Reloaded**, **UpdraftPlus**), tổng hợp giấy phép (`README.md`, `LICENSE`, `.gitignore`) & slide báo cáo |

---

## 2. Tính năng nổi bật

- **Bán hàng trực tuyến:** 14 món (Trà, Cà phê, Đá xay Freeze, Bánh), giỏ hàng, 4 mã giảm giá (`LENLUN10`, `GIAM5K`, `FREESHIP`, `GAUBONG`).
- **2 phương thức thanh toán:** Tiền mặt khi nhận hàng (COD) và **Chuyển khoản VietQR động** (tự động tạo mã QR MB Bank theo đúng tổng tiền đơn hàng).
- **Trợ lí ảo AI (Trợ lí LUN):** Plugin tự viết kết nối **Gemini API** qua WordPress AJAX (bảo mật API key phía server), gắn trực tiếp vào mascot cốc trà sữa, tư vấn thực đơn & khuyến mãi 24/7.
- **Liên hệ nhanh:** Form liên hệ + Plugin nút nổi Zalo/Facebook.
- **SEO & Phân tích:** 20 bài viết chuẩn SEO, `robots.txt`, `wp-sitemap.xml`, Google Analytics & Google Search Console.
- **Bảo mật & Sao lưu:** Chống dò mật khẩu (Brute-force) và sao lưu/khôi phục toàn bộ website.

---

## 3. Cấu trúc mã nguồn trong Repo

- `index.html` — Giao diện chính website LENLUN – Cà phê & Trà.
- `lenlun-ai-assistant.php` — Plugin WordPress **Trợ lí LUN (Gemini AI)**.
- `lenlun-contact-buttons.php` — Plugin WordPress **nút liên hệ nổi Zalo & Facebook**.
- `lenlun-vietqr-payment.php` — Plugin WordPress **thanh toán VietQR động**.
- `.gitignore` — Loại trừ `wp-config.php`, file mật khẩu, API key và file tạm.
- `LICENSE` — Giấy phép mã nguồn mở của dự án.

> **Lưu ý bảo mật:** Không lưu mật khẩu, `wp-config.php` hay Gemini API Key trong mã nguồn. API Key được cấu hình trực tiếp trong **WP Admin → Cài đặt → Trợ lí LUN**.

---

## 4. Giấy phép & Ghi nguồn (Open Source Licenses)

Tất cả thành phần sử dụng đều là **bản chính thức miễn phí**, không sử dụng bản bẻ khóa (nulled):

| Thành phần | Loại | Giấy phép / Nguồn |
|---|---|---|
| **WordPress** | CMS nền tảng | GPLv2 or later |
| **Hello Elementor** | Theme | GPLv3 or later |
| **Elementor** | Page Builder Plugin | GPLv3 or later |
| **Limit Login Attempts Reloaded** | Plugin Bảo mật | GPLv2 or later |
| **UpdraftPlus** | Plugin Sao lưu | GPLv3 or later |
| **LENLUN AI Assistant** | Plugin tự viết (nhóm) | GPLv2 or later |
| **LENLUN Contact Buttons** | Plugin tự viết (nhóm) | GPLv2 or later |
| **LENLUN VietQR Payment** | Plugin tự viết (nhóm) | GPLv2 or later |
| **VietQR API (`img.vietqr.io`)** | Dịch vụ tạo mã QR | Miễn phí công khai |
| **Google Gemini API** | API Trí tuệ nhân tạo | Google AI Studio (Free Tier) |
| **Hình ảnh sản phẩm & giao diện** | Hình ảnh | Ảnh minh họa tự chuẩn bị / nguồn miễn phí bản quyền |
