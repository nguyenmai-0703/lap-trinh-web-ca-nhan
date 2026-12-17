<?php
function tinhTongKet($a11, $a12, $a2)
{
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}

function phanLoai($diem)
{
    if ($diem >= 8) return 'Giỏi';
    if ($diem >= 6.5) return 'Khá';
    if ($diem >= 5) return 'Trung bình';
    return 'Yếu';
}

$students = [
    ['name' => 'Nguyễn Phương Mai', 'class' => 'CNTTD2025A', 'a11' => 9.0, 'a12' => 8.5, 'a2' => 9.0],
    ['name' => 'Trần Minh Quân',  'class' => 'CNTTD2025A', 'a11' => 7.5, 'a12' => 7.0, 'a2' => 7.5],
    ['name' => 'Lê Thu Hà',       'class' => 'CNTTD2025B', 'a11' => 6.0, 'a12' => 5.5, 'a2' => 6.0],
    ['name' => 'Phạm Đức Anh',    'class' => 'CNTTD2025A', 'a11' => 4.5, 'a12' => 4.0, 'a2' => 5.0],
    ['name' => 'Hoàng Lan Anh',   'class' => 'CNTTD2025B', 'a11' => 8.0, 'a12' => 7.5, 'a2' => 8.0],
];

$name = trim($_POST['name'] ?? '');
$class = trim($_POST['class'] ?? '');
$a11 = trim($_POST['a11'] ?? '');
$a12 = trim($_POST['a12'] ?? '');
$a2 = trim($_POST['a2'] ?? '');

$errors = [];
$ketQua = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '') $errors[] = 'Chưa nhập tên sinh viên.';
    if ($class === '') $errors[] = 'Chưa nhập lớp học.';

    foreach (['A11' => $a11, 'A12' => $a12, 'A2' => $a2] as $tenDiem => $giaTri) {
        if ($giaTri === '') {
            $errors[] = "Chưa nhập điểm $tenDiem.";
        } elseif (!is_numeric($giaTri) || $giaTri < 0 || $giaTri > 10) {
            $errors[] = "Điểm $tenDiem phải là số từ 0 đến 10.";
        }
    }

    if (empty($errors)) {
        $diemTK = tinhTongKet((float)$a11, (float)$a12, (float)$a2);
        $ketQua = [
            'name' => $name,
            'class' => $class,
            'tong_ket' => $diemTK,
            'phan_loai' => phanLoai($diemTK),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập PHP Sinh viên</title>
</head>
<body>

<h3>Yêu cầu 1: Danh sách 5 sinh viên</h3>
<table border="1" cellpadding="6" cellspacing="0">
    <tr>
        <th>STT</th>
        <th>Tên</th>
        <th>Lớp</th>
        <th>A11 (30%)</th>
        <th>A12 (30%)</th>
        <th>A2 (40%)</th>
        <th>Tổng kết</th>
        <th>Phân loại</th>
    </tr>
    <?php foreach ($students as $i => $sv): ?>
        <?php $tk = tinhTongKet($sv['a11'], $sv['a12'], $sv['a2']); ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($sv['name']) ?></td>
            <td><?= htmlspecialchars($sv['class']) ?></td>
            <td><?= $sv['a11'] ?></td>
            <td><?= $sv['a12'] ?></td>
            <td><?= $sv['a2'] ?></td>
            <td><?= $tk ?></td>
            <td><?= phanLoai($tk) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Yêu cầu 2: Nhập thông tin sinh viên</h3>

<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <p>
        <label>Tên sinh viên:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    </p>
    <p>
        <label>Lớp học:</label>
        <input type="text" name="class" value="<?= htmlspecialchars($class) ?>">
    </p>
    <p>
        <label>Điểm A11:</label>
        <input type="text" name="a11" value="<?= htmlspecialchars($a11) ?>">
    </p>
    <p>
        <label>Điểm A12:</label>
        <input type="text" name="a12" value="<?= htmlspecialchars($a12) ?>">
    </p>
    <p>
        <label>Điểm A2:</label>
        <input type="text" name="a2" value="<?= htmlspecialchars($a2) ?>">
    </p>
    <button type="submit">Tính điểm</button>
</form>

<?php if ($ketQua): ?>
    <p><b>Tên:</b> <?= htmlspecialchars($ketQua['name']) ?></p>
    <p><b>Lớp học:</b> <?= htmlspecialchars($ketQua['class']) ?></p>
    <p><b>Điểm tổng kết:</b> <?= $ketQua['tong_ket'] ?></p>
    <p><b>Phân loại:</b> <?= $ketQua['phan_loai'] ?></p>
<?php endif; ?>

</body>
</html>
