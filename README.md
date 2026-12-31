# Website thiệp cưới Ngọc Bích & Trường Thanh

Website PHP MVC thuần + MySQL, tối ưu hiển thị điện thoại và máy tính.

## Cần có
- XAMPP (Apache + MySQL)
- PHP 8.1 trở lên (cần extension `pdo_mysql` và `mbstring`)
- Trình duyệt hiện đại

## Cài đặt trên XAMPP
1. Giải nén thư mục `wedding-bich` vào `C:\xampp\htdocs\`.
2. Mở XAMPP, bật Apache và MySQL.
3. Mở `http://localhost/phpmyadmin`, chọn tab Import và import file `database/wedding.sql`.
4. Kiểm tra cấu hình trong `config/database.php`. Mặc định XAMPP: user `root`, mật khẩu để trống.
5. Mở website: `http://localhost/wedding-bich/public/`.

### Nếu muốn chạy bằng VirtualHost
Trỏ DocumentRoot vào thư mục `public/`, bật `mod_rewrite` và cho phép `.htaccess`.

## Thêm ảnh
- Ảnh bìa: `public/assets/images/cover/cover.jpg`
- Album: thêm JPG/JPEG/PNG/WEBP vào `public/assets/images/gallery/`
- Ảnh nền countdown (không bắt buộc): `public/assets/images/details/countdown-bg.jpg`
- Nhạc nền (không bắt buộc): `public/assets/music/wedding.mp3`

Tên ảnh album không cần sửa code. Website tự đọc tất cả ảnh trong thư mục gallery. Nên tối ưu ảnh khoảng 300–700 KB/ảnh, chiều ngang 1200–1800 px.

## Lưu ý
- Lời chúc được lưu trong MySQL và hiển thị công khai; bản MVP này không có trang quản trị hay chức năng xóa lời chúc.
- Link bản đồ hiện dùng truy vấn tên địa điểm từ thiệp. Cần xác nhận lại ghim Google Maps chính xác trước khi công khai.
- Thiệp chỉ ghi tên nhà thờ và địa chỉ nhà hàng ở mức thôn/xã; không tự suy đoán địa chỉ nhà riêng hoặc số điện thoại.
- Thời điểm đếm ngược đang đặt theo giờ tiệc cưới: 23/01/2027 lúc 11:00 (giờ Việt Nam).
