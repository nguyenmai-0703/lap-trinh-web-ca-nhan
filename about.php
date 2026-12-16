<?php
$hoTen = "Nguyễn Phương Mai";
$gioiThieu = "Sinh viên ngành Công nghệ thông tin / Khoa học máy tính tại Trường Đại học Thủ đô Hà Nội.";
$duAn = [
    [
        "ten" => "Book Store Pro",
        "loai" => "Dự án lập trình web",
        "moTa" => "Website bán sách xây dựng bằng HTML5, CSS3 và JavaScript."
    ],
    [
        "ten" => "Hệ Thống Quản Lý Sự Kiện / Câu Lạc Bộ Sinh Viên",
        "loai" => "Dự án nhóm lập trình web",
        "moTa" => "Xây dựng cấu trúc dự án web và các trang chức năng bằng PHP & MySQL."
    ],
    [
        "ten" => "QuanLyDangKyHocPhan & Hệ thống Quản lý Đơn hàng",
        "loai" => "Dự án phần mềm & CSDL",
        "moTa" => "Ứng dụng quản lý có kết nối cơ sở dữ liệu và áp dụng cấu trúc dữ liệu, thuật toán."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>About - <?= htmlspecialchars($hoTen) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; line-height: 1.6; }
        h1, h2 { color: #155e75; }
        .project { border: 1px solid #bae6fd; background: #f0f9ff; padding: 12px 16px; border-radius: 6px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Xin chào, tôi là <?= htmlspecialchars($hoTen) ?></h1>
    <p><?= htmlspecialchars($gioiThieu) ?></p>

    <h2>Các dự án đã làm</h2>
    <?php foreach ($duAn as $item): ?>
        <div class="project">
            <h3><?= htmlspecialchars($item["ten"]) ?> — <small><?= htmlspecialchars($item["loai"]) ?></small></h3>
            <p><?= htmlspecialchars($item["moTa"]) ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
