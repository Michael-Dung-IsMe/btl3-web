# 🛒 BTL 3 Môn Lập trình Web — Web Management System (Pure PHP MVC)

Dự án xây dựng hệ thống quản trị Web (Admin Panel) bằng **PHP thuần (Pure PHP)** kết hợp với mô hình **MVC**, không sử dụng Framework có sẵn. Giao diện được tích hợp đẹp mắt với thư viện **SB Admin 2**.

## 🏗 Tổng quan kiến trúc

Dự án được tổ chức theo mô hình MVC (Model-View-Controller) cực kỳ nhẹ và dễ mở rộng:

```text
btl3-ltw/
├── .htaccess           Rewrite Rules cho Clean URL
├── config/
│   ├── app.php         Hằng số app + url() helper
│   ├── database.php    Kết nối MySQL
│   └── routes.php      Bảng định tuyến Clean URL
├── src/
│   ├── Controllers/    Xử lý logic nghiệp vụ
│   ├── Models/         Giao tiếp với Database (PDO)
│   └── Kernel/         Các lớp Core: Router, Database Manager, Validator
├── views/
│   ├── layouts/        Master Layout (SB Admin 2)
│   ├── partials/       Sidebar, Topbar, Footer, Flash Messages, Pagination
│   ├── auth/           Trang đăng nhập
│   ├── home/           Dashboard
│   └── ...             Thư mục View cho (users, categories, products, orders)
├── public/             CSS, JS, Vendor Assets
├── vendor/             Composer Autoloader
├── index.php           Front Controller
```

## ✨ Tính năng nổi bật (Features)

Dự án đã đạt trạng thái Production-Ready với đầy đủ các nghiệp vụ quản lý:

- **🔐 Hệ thống Auth hoàn chỉnh**: Đăng nhập, đăng xuất, phân quyền Admin/User bảo vệ chặt chẽ qua BaseController.
- **🛡️ Bảo vệ an ninh**: Validate Form chuyên sâu, Hash Password (Bcrypt), tự động Sanitize chống XSS, dùng PDO Prepare statement chống SQL Injection.
- **🔗 Router Framework-like**: Hỗ trợ Clean URL định tuyến dễ dàng (`/users`, `/users/create`), đồng thời tương thích ngược với Query String (`?controller=...`).
- **📦 E-commerce Modules (CRUD Thật)**:
  - Quản lý tài khoản (Users)
  - Quản lý danh mục (Categories)
  - Quản lý sản phẩm (Products)
  - Quản lý đơn hàng & chi tiết (Orders)
- **📊 Bảng điều khiển (Dashboard)**: Tích hợp Dashboard API Controller truy xuất cơ sở dữ liệu thật để vẽ biểu đồ Chart.js tự động.
- **🔍 UI/UX**: Tích hợp phân trang, sắp xếp, tìm kiếm linh hoạt trên nhiều trường dữ liệu, hiển thị thông báo thao tác.

## 🚀 Hướng dẫn cài đặt (Setup)

**1. Clone dự án và cấu hình thư mục**
Tải dự án về và đặt vào thư mục htdocs (nếu dùng XAMPP), www (nếu dùng WAMP), hoặc thư mục root của máy chủ bạn dùng.

**2. Cấu hình CSDL**

- Mở thư mục `config`, tìm file **`database.php.example`**.
- Copy file đó và đổi tên thành **`database.php`**.
- Mở file `database.php` lên và chỉnh lại các thông số kết nối (`username`, `password`, `dbname`) cho khớp với SQL Server ở máy bạn.

**3. Khởi tạo Database & Dữ liệu mẫu (Seeding)**
Đảm bảo bạn đã bật MySQL để kết nối. Mở Terminal/Command Prompt trong thư mục dự án và chạy:

```bash
php database/seeder.php
```

_Lệnh này sẽ tự động tạo Schema database và nhúng dữ liệu giả để sử dụng._
**Tài khoản đăng nhập có sẵn để test:**

- **Admin**: `admin@example.com` / Password: `admin123`
- **User**: `user@example.com` / Password: `user123`

**4. Khởi chạy**
Mở trình duyệt và gõ `http://localhost/btl3-ltw` (hoặc domain ảo tương ứng của bạn) để bắt đầu.

## 🔄 Vòng đời ứng dụng (Request Workflow)

1. Client gửi yêu cầu lên Server -> `.htaccess` tóm mọi đường dẫn và chuyển về cho `index.php`.
2. `index.php` (Front Controller) khởi tạo lớp `Router`.
3. `Router` tiến hành đối chiếu đường dẫn của người dùng với bảng quy tắc đã cài trong `config/routes.php` để quyết định `Controller` và `Action` sẽ xử lý.
4. `Controller` chịu trách nhiệm tiếp nhận, gọi `Validator` để kiểm duyệt dữ liệu nếu đó là Form Submit, hoặc kiểm tra quyền qua Auth Guard.
5. `Controller` giao tiếp với `Model` để Query lấy dữ liệu qua công nghệ PDO.
6. `Controller` kết thúc vòng đời bằng việc thực thi `render()`, đóng gói dữ liệu lấy được nhúng vào file View và Master Layout rồi trả về cho trình duyệt.

---

**Bài tập chỉ phục vụ cho mục đích học tập, không được sử dụng cho mục đích thương mại!**
