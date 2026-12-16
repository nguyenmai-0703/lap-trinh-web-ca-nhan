<?php
$hoTen = "Nguyễn Phương Mai";
$maSinhVien = "225002012";
$lop = "CNTTD2025A";

$gioiThieuDuAn = "Trong quá trình học tập và thực hành, tôi đã tham gia xây dựng và phát triển nhiều dự án thuộc các mảng khác nhau như phát triển ứng dụng web, lập trình ứng dụng desktop kết nối cơ sở dữ liệu, thiết kế giao diện thương mại điện tử, lập trình hệ thống nhúng phần cứng và cài đặt cấu trúc dữ liệu - giải thuật. Dưới đây là tổng hợp các dự án tiêu biểu tôi đã thực hiện:";

$duAn = [
    [
        "ten" => "Chủ đề 6: Hệ Thống Quản Lý Sự Kiện / Câu Lạc Bộ Sinh Viên (Dự án Lập trình Web)",
        "vaiTro" => "Fetch / test / tài liệu",
        "congNghe" => "HTML5, CSS3, JavaScript (Fetch API), PHP (PDO), MySQL",
        "chiTiet" => [
            "Xử lý gọi dữ liệu bất đồng bộ (Fetch API) và tương tác dữ liệu giữa giao diện với Backend.",
            "Kiểm thử chức năng (test) các luồng thêm, sửa, xóa và đăng ký sự kiện/câu lạc bộ.",
            "Kiểm tra dữ liệu đầu vào, xử lý lỗi và kiểm chứng tính ổn định khi chạy thực tế.",
            "Soạn thảo tài liệu dự án, hướng dẫn cài đặt (README.md) và tổng hợp báo cáo thực hiện."
        ]
    ],
    [
        "ten" => "Xây dựng Hệ thống Đăng ký Học phần",
        "vaiTro" => "Phát triển ứng dụng Desktop & Thiết kế CSDL",
        "congNghe" => "Java (Swing GUI, JDBC), Microsoft SQL Server",
        "chiTiet" => [
            "Thiết kế cơ sở dữ liệu quan hệ quản lý sinh viên, giảng viên, học phần, lớp học phần và kết quả đăng ký.",
            "Xây dựng giao diện người dùng (GUI) trực quan bằng Java Swing với các chức năng tra cứu, đăng ký và hủy học phần.",
            "Kết nối và xử lý truy vấn dữ liệu an toàn giữa ứng dụng Java với SQL Server thông qua JDBC."
        ]
    ],
    [
        "ten" => "Thiết kế Web Bán Sách (Book Store Pro)",
        "vaiTro" => "Thiết kế giao diện Frontend",
        "congNghe" => "HTML5, CSS3, JavaScript",
        "chiTiet" => [
            "Xây dựng bố cục giao diện website thương mại điện tử chuẩn CSS Box Model và Responsive.",
            "Thiết kế trang chủ, danh mục sản phẩm, trang chi tiết sách và giao diện giỏ hàng, thanh toán."
        ]
    ],
    [
        "ten" => "Hệ thống Bãi đỗ xe Thông minh",
        "vaiTro" => "Lập trình nhúng & Tích hợp phần cứng",
        "congNghe" => "Arduino, Cảm biến vật cản hồng ngoại (IR), RFID-RC522, Màn hình LCD I2C, Động cơ Servo",
        "chiTiet" => [
            "Thiết kế mạch và lập trình điều khiển đóng/mở thanh chắn (barrier) tự động bằng động cơ Servo.",
            "Tích hợp đầu đọc thẻ từ RFID-RC522 để quẹt thẻ xác thực xe ra/vào bãi.",
            "Sử dụng cảm biến hồng ngoại nhận diện vị trí đỗ trống và hiển thị trạng thái lên màn hình LCD 16x2."
        ]
    ],
    [
        "ten" => "Hệ thống Quản lý Đơn hàng",
        "vaiTro" => "Phát triển thuật toán & Cấu trúc dữ liệu",
        "congNghe" => "C++, Cấu trúc dữ liệu & Giải thuật",
        "chiTiet" => [
            "Ứng dụng danh sách liên kết đơn, hàng đợi (Queue), ngăn xếp (Stack) và cây nhị phân tìm kiếm (BST) để quản lý và xử lý đơn hàng.",
            "Cài đặt các thuật toán sắp xếp (Selection Sort, Quick Sort) và thuật toán đồ thị (Dijkstra, Kruskal) tối ưu lộ trình giao nhận."
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ Cá nhân - Học phần Lập trình Web</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            max-width: 820px;
            margin: 30px auto;
            padding: 0 20px;
            color: #1e293b;
            line-height: 1.6;
            background-color: #ffffff;
        }
        h1 {
            color: #1d4ed8;
            font-size: 26px;
            border-bottom: 2px solid #cbd5e1;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }
        h2 {
            color: #1d4ed8;
            font-size: 20px;
            margin-top: 28px;
            margin-bottom: 14px;
        }
        .intro-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 14px 18px;
            margin-bottom: 18px;
            color: #1e3a8a;
        }
        .card {
            background-color: #f8fafc;
            border-left: 4px solid #1d4ed8;
            border-radius: 6px;
            padding: 16px 20px;
            margin-bottom: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }
        .card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 17px;
            color: #0f172a;
        }
        .card p {
            margin: 4px 0;
        }
        .card ul {
            margin-top: 6px;
            margin-bottom: 4px;
            padding-left: 22px;
        }
        .card li {
            margin-bottom: 4px;
        }
        .env-img {
            max-width: 100%;
            height: auto;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>
    <h1>Hồ sơ Cá nhân - Học phần Lập trình Web</h1>

    <h2>1. Thông tin bản thân</h2>
    <div class="card">
        <p><strong>Họ và tên:</strong> <?= htmlspecialchars($hoTen) ?></p>
        <p><strong>Mã sinh viên:</strong> <?= htmlspecialchars($maSinhVien) ?></p>
        <p><strong>Lớp:</strong> <?= htmlspecialchars($lop) ?></p>
    </div>

    <h2>2. Các dự án đã thực hiện</h2>
    <div class="intro-box">
        <p><strong>Giới thiệu tổng quan:</strong> <?= htmlspecialchars($gioiThieuDuAn) ?></p>
    </div>

    <?php foreach ($duAn as $proj): ?>
        <div class="card">
            <h3><?= htmlspecialchars($proj["ten"]) ?></h3>
            <p><strong>Vai trò đảm nhận:</strong> <?= htmlspecialchars($proj["vaiTro"]) ?></p>
            <p><strong>Công nghệ sử dụng:</strong> <?= htmlspecialchars($proj["congNghe"]) ?></p>
            <p><strong>Chi tiết công việc &amp; chức năng:</strong></p>
            <ul>
                <?php foreach ($proj["chiTiet"] as $cv): ?>
                    <li><?= htmlspecialchars($cv) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>

    <h2>3. Hồ sơ môi trường phát triển (PHP &amp; MySQL)</h2>
    <p>Kết quả kiểm tra phiên bản PHP 8.5.13 và MariaDB/MySQL trên localhost:</p>
    <img src="moi-truong.jpg" alt="Kết quả kiểm tra phiên bản PHP 8.5.13 và MariaDB/MySQL" class="env-img">
</body>
</html>
