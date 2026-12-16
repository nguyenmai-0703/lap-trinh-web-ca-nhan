<?php
$hoTen = "Nguyễn Phương Mai";
$truong = "Trường Đại học Thủ đô Hà Nội";
$gioiThieu = "Sinh viên ngành Công nghệ thông tin / Khoa học máy tính tại $truong, quan tâm đến lập trình web, cơ sở dữ liệu và hệ thống nhúng.";

$duAn = [
    [
        "ten" => "Book Store Pro",
        "loai" => "Dự án lập trình web",
        "congNghe" => "HTML5, CSS3, JavaScript",
        "moTa" => "Thiết kế giao diện website bán sách trực tuyến và báo cáo môn thiết kế web."
    ],
    [
        "ten" => "Hệ Thống Quản Lý Sự Kiện / Câu Lạc Bộ Sinh Viên",
        "loai" => "Dự án nhóm lập trình web",
        "congNghe" => "PHP, MySQL, HTML/CSS, Git & GitHub",
        "moTa" => "Xây dựng cấu trúc dự án web quản lý sự kiện và câu lạc bộ sinh viên."
    ],
    [
        "ten" => "QuanLyDangKyHocPhan & Hệ thống Quản lý Đơn hàng",
        "loai" => "Dự án phần mềm & CSDL",
        "congNghe" => "Java Swing, SQL Server / C++",
        "moTa" => "Phát triển ứng dụng quản lý kết nối cơ sở dữ liệu, cấu trúc dữ liệu và thuật toán."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - <?= htmlspecialchars($hoTen) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 860px; margin: 36px auto; padding: 0 16px; line-height: 1.6; color: #0f172a; }
        h1, h2 { color: #0369a1; }
        .box { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px; padding: 16px 20px; margin-bottom: 24px; }
        .item { border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px 18px; margin-bottom: 14px; }
        .meta { color: #475569; font-size: 14px; margin-bottom: 6px; }
    </style>
</head>
<body>
    <h1>Xin chào, tôi là <?= htmlspecialchars($hoTen) ?></h1>
    <div class="box">
        <p><strong>Trường:</strong> <?= htmlspecialchars($truong) ?></p>
        <p><?= htmlspecialchars($gioiThieu) ?></p>
    </div>

    <h2>Các dự án đã làm</h2>
    <?php foreach ($duAn as $proj): ?>
        <div class="item">
            <h3><?= htmlspecialchars($proj["ten"]) ?></h3>
            <div class="meta"><strong>Loại:</strong> <?= htmlspecialchars($proj["loai"]) ?> | <strong>Công nghệ:</strong> <?= htmlspecialchars($proj["congNghe"]) ?></div>
            <p><?= htmlspecialchars($proj["moTa"]) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
