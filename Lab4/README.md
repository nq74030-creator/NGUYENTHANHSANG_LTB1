# Lab 4 – Kết nối và truy vấn CSDL trong PHP (MySQLi)

Quản lý sinh viên: xem danh sách, chi tiết, thêm, sửa, xóa (CRUD) với MySQLi hướng đối tượng + Prepared Statement + Bootstrap 5.

**Chạy thử:** import `database/nguyenthanhsang_mydb1.sql` vào MySQL (tạo CSDL `nguyenthanhsang_mydb1`, collation `utf8mb4_unicode_ci`), đặt thư mục trong `htdocs`, mở `http://localhost/.../Lab4/student_index.php`.

## 1. MySQL và phpMyAdmin
- **MySQL**: hệ quản trị CSDL (server) lưu trữ và xử lý dữ liệu.
- **phpMyAdmin**: ứng dụng web (viết bằng PHP) dùng để quản lý MySQL qua giao diện, không phải là CSDL.

## 2. Database, Table, Record, Field
- **Database**: tập hợp các bảng liên quan (vd. `nguyenthanhsang_mydb1`).
- **Table**: bảng dữ liệu gồm hàng và cột (vd. `students`).
- **Record**: một hàng (một sinh viên).
- **Field**: một cột/thuộc tính (vd. `fullname`).

## 3. PRIMARY KEY, AUTO_INCREMENT, UNIQUE
- **PRIMARY KEY**: khóa chính, định danh duy nhất mỗi record, không NULL, mỗi bảng chỉ có một.
- **AUTO_INCREMENT**: tự tăng giá trị số khi thêm record mới (thường dùng cho `id`).
- **UNIQUE**: không cho trùng giá trị trong cột (vd. `studentcode`), một bảng có thể có nhiều UNIQUE, cho phép NULL.

## 4. MySQLi Procedural và Object-Oriented
- **Procedural**: dùng hàm, truyền kết nối làm tham số: `$conn = mysqli_connect(...); mysqli_query($conn, $sql);`
- **Object-Oriented**: dùng đối tượng và phương thức: `$conn = new mysqli(...); $conn->query($sql);`
- Cùng chức năng; OOP gọn, dễ tổ chức thành lớp (Database, DAO) nên được dùng trong bài này.

## 5. fetch_assoc() và fetch_all()
- `fetch_assoc()`: lấy **một dòng** mỗi lần gọi dưới dạng mảng kết hợp (key = tên cột), thường dùng trong vòng `while`.
- `fetch_all()`: lấy **tất cả dòng** một lần thành mảng (dùng `MYSQLI_ASSOC` để có key tên cột), tốn bộ nhớ hơn với dữ liệu lớn.

## 6. Mục đích của Export và Import
- **Export**: sao lưu CSDL ra file `.sql` để backup, chia sẻ, di chuyển sang máy khác.
- **Import**: nạp file `.sql` vào MySQL để phục hồi hoặc tạo lại CSDL.
