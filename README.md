HỆ THỐNG QUẢN LÝ SÂN BÓNG
Giới thiệu

Website quản lý sân bóng mini, hỗ trợ quản lý đặt sân, khách hàng, dịch vụ và hóa đơn.
Hệ thống gồm hai vai trò:

Admin (quản trị viên)

User (khách hàng)

Tính năng
Admin

Quản lý sân bóng: thêm, sửa, xóa, cập nhật tình trạng

Quản lý phiên thuê và khung giờ

Quản lý đặt sân: duyệt, hủy, cập nhật tiền cọc

Quản lý dịch vụ và tồn kho

Quản lý dịch vụ khách đã mua

Lập và xem hóa đơn, báo cáo doanh thu

Quản lý người dùng: thêm, sửa, xóa tài khoản

User

Đăng ký, đăng nhập

Xem sân còn trống

Đặt sân

Xem lịch sử đặt

Xem hóa đơn

Cập nhật thông tin cá nhân

Đăng xuất

Công nghệ sử dụng

PHP thuần

MySQL

HTML, CSS, JavaScript, Bootstrap

XAMPP hoặc Laragon/WAMP

Cấu trúc thư mục
/database              Chứa file SQL
/image                 Chứa ảnh sân bóng và dịch vụ

config.php             Kết nối cơ sở dữ liệu
login.php              Đăng nhập
register.php           Đăng ký
index.php              Trang chủ
logout.php             Đăng xuất

dashboard.php          Trang admin

admin_sanbong.php      Quản lý sân bóng
admin_phienthue.php    Quản lý phiên thuê
admin_datsan.php       Quản lý đặt sân
admin_dichvu.php       Quản lý dịch vụ
admin_dichvu_sudung.php Quản lý dịch vụ đã mua
admin_hoadon.php       Quản lý hóa đơn
admin_nguoidung.php    Quản lý người dùng

user_home.php          Trang người dùng
user_datsan.php        Đặt sân
user_dichvu.php        Dịch vụ
user_hoadon.php        Hóa đơn
user_lichsu.php        Lịch sử đặt
user_thongtin.php      Thông tin cá nhân

Hướng dẫn cài đặt

Copy project vào thư mục htdocs (XAMPP) hoặc www (Laragon)

Tạo database trong phpMyAdmin

Import file SQL trong thư mục database

Chỉnh config.php cho đúng thông tin kết nối MySQL
