<?php
// ==========================================
// 1. CÁC HÀM XỬ LÝ LOGIC
// ==========================================

/**
 * Tính điểm tổng kết học phần: A11 (30%), A12 (30%), A2 (40%)
 */
function tinhDiemTongKet(float $a11, float $a12, float $a2): float
{
    $tongKet = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($tongKet, 2);
}

/**
 * Phân loại kết quả theo điểm tổng kết
 */
function phanLoaiKetQua(float $diem): string
{
    if ($diem >= 8) {
        return 'Giỏi';
    } elseif ($diem >= 6.5) {
        return 'Khá';
    } elseif ($diem >= 5) {
        return 'Trung bình';
    } else {
        return 'Yếu';
    }
}

/**
 * Validate dữ liệu nhập từ form
 * Trả về mảng các thông báo lỗi (rỗng nếu hợp lệ)
 */
function validateSinhVien(array $data): array
{
    $errors = [];

    $name = trim($data['name'] ?? '');
    if ($name === '') {
        $errors[] = 'Vui lòng nhập tên sinh viên.';
    } elseif (mb_strlen($name, 'UTF-8') > 100) {
        $errors[] = 'Tên sinh viên không được vượt quá 100 ký tự.';
    }

    $fields = [
        'a11' => 'Điểm A11',
        'a12' => 'Điểm A12',
        'a2'  => 'Điểm A2',
    ];

    foreach ($fields as $key => $label) {
        $val = trim($data[$key] ?? '');
        if ($val === '') {
            $errors[] = "Vui lòng nhập {$label}.";
        } elseif (!is_numeric($val)) {
            $errors[] = "{$label} phải là một giá trị số hợp lệ.";
        } else {
            $num = (float)$val;
            if ($num < 0 || $num > 10) {
                $errors[] = "{$label} phải nằm trong khoảng từ 0 đến 10.";
            }
        }
    }

    return $errors;
}

// ==========================================
// 2. DỮ LIỆU 5 SINH VIÊN (YÊU CẦU 1)
// ==========================================
$students = [
    [
        'name'  => 'Nguyễn Phương Mai',
        'class' => 'CNTTD2025A',
        'a11'   => 9.0,
        'a12'   => 8.5,
        'a2'    => 9.0,
    ],
    [
        'name'  => 'Trần Minh Quân',
        'class' => 'CNTTD2025A',
        'a11'   => 7.5,
        'a12'   => 7.0,
        'a2'    => 7.5,
    ],
    [
        'name'  => 'Lê Thu Hà',
        'class' => 'CNTTD2025B',
        'a11'   => 6.0,
        'a12'   => 5.5,
        'a2'    => 6.0,
    ],
    [
        'name'  => 'Phạm Đức Anh',
        'class' => 'CNTTD2025A',
        'a11'   => 4.5,
        'a12'   => 4.0,
        'a2'    => 5.0,
    ],
    [
        'name'  => 'Hoàng Lan Anh',
        'class' => 'CNTTD2025B',
        'a11'   => 8.0,
        'a12'   => 7.5,
        'a2'    => 8.0,
    ],
];

// ==========================================
// 3. XỬ LÝ FORM NHẬP LIỆU (YÊU CẦU 2)
// ==========================================
$formInput = [
    'name' => '',
    'a11'  => '',
    'a12'  => '',
    'a2'   => '',
];
$formErrors = [];
$submittedResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formInput['name'] = trim($_POST['name'] ?? '');
    $formInput['a11']  = trim($_POST['a11'] ?? '');
    $formInput['a12']  = trim($_POST['a12'] ?? '');
    $formInput['a2']   = trim($_POST['a2'] ?? '');

    $formErrors = validateSinhVien($formInput);

    if (empty($formErrors)) {
        $diemTongKet = tinhDiemTongKet(
            (float)$formInput['a11'],
            (float)$formInput['a12'],
            (float)$formInput['a2']
        );
        $xepLoai = phanLoaiKetQua($diemTongKet);

        $submittedResult = [
            'name'      => $formInput['name'],
            'tong_ket'  => $diemTongKet,
            'phan_loai' => $xepLoai,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Điểm Học Phần Sinh Viên</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 32px 16px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eef6fc;
            color: #16324f;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #c9e1f5;
            border-radius: 10px;
            padding: 24px;
            margin-bottom: 28px;
            box-shadow: 0 4px 14px rgba(24, 90, 148, 0.06);
        }
        h2 {
            margin-top: 0;
            margin-bottom: 16px;
            color: #155e9c;
            font-size: 20px;
            border-bottom: 2px solid #d6eaf8;
            padding-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            padding: 11px 12px;
            border: 1px solid #cfe4f7;
            text-align: center;
        }
        th {
            background-color: #2b7bba;
            color: #ffffff;
            font-weight: 600;
        }
        td.text-left {
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f4f9fd;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            background-color: #dceefa;
            color: #155e9c;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        label {
            margin-bottom: 6px;
            font-weight: 600;
            color: #1c4973;
            font-size: 14px;
        }
        input[type="text"] {
            padding: 10px 12px;
            border: 1px solid #9ec5e5;
            border-radius: 6px;
            font-size: 15px;
            color: #16324f;
            background-color: #fafdff;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #2b7bba;
            box-shadow: 0 0 0 3px rgba(43, 123, 186, 0.16);
        }
        .btn-submit {
            margin-top: 18px;
            padding: 11px 22px;
            background-color: #2573b3;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #1b5c92;
        }
        .alert-error {
            background-color: #fdf2f2;
            border: 1px solid #e6b8b8;
            color: #9b2c2c;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .alert-error ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }
        .result-box {
            margin-top: 20px;
            padding: 16px 20px;
            border-radius: 8px;
            background-color: #eaf5fc;
            border-left: 5px solid #2573b3;
        }
        .result-box p {
            margin: 6px 0;
            font-size: 15px;
        }
        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <!-- YÊU CẦU 1: DANH SÁCH 5 SINH VIÊN -->
    <div class="card">
        <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sinh viên</th>
                    <th>Lớp</th>
                    <th>Điểm A11 (30%)</th>
                    <th>Điểm A12 (30%)</th>
                    <th>Điểm A2 (40%)</th>
                    <th>Điểm tổng kết</th>
                    <th>Phân loại</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $index => $sv): ?>
                    <?php
                        $tongKet = tinhDiemTongKet((float)$sv['a11'], (float)$sv['a12'], (float)$sv['a2']);
                        $phanLoai = phanLoaiKetQua($tongKet);
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="text-left"><?= htmlspecialchars($sv['name']) ?></td>
                        <td><?= htmlspecialchars($sv['class']) ?></td>
                        <td><?= number_format((float)$sv['a11'], 2) ?></td>
                        <td><?= number_format((float)$sv['a12'], 2) ?></td>
                        <td><?= number_format((float)$sv['a2'], 2) ?></td>
                        <td><strong><?= number_format($tongKet, 2) ?></strong></td>
                        <td><span class="badge"><?= htmlspecialchars($phanLoai) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- YÊU CẦU 2: FORM NHẬP LIỆU CÓ VALIDATE -->
    <div class="card">
        <h2>Yêu cầu 2: Nhập thông tin sinh viên &amp; tính điểm</h2>

        <?php if (!empty($formErrors)): ?>
            <div class="alert-error">
                <strong>Dữ liệu chưa hợp lệ, vui lòng kiểm tra lại:</strong>
                <ul>
                    <?php foreach ($formErrors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="name">Tên sinh viên</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Ví dụ: Nguyễn Phương Mai"
                        value="<?= htmlspecialchars($formInput['name']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="a11">Điểm A11 (30%, thang 0 - 10)</label>
                    <input
                        type="text"
                        id="a11"
                        name="a11"
                        placeholder="Ví dụ: 8.5"
                        value="<?= htmlspecialchars($formInput['a11']) ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="a12">Điểm A12 (30%, thang 0 - 10)</label>
                    <input
                        type="text"
                        id="a12"
                        name="a12"
                        placeholder="Ví dụ: 8.0"
                        value="<?= htmlspecialchars($formInput['a12']) ?>"
                    >
                </div>

                <div class="form-group full-width">
                    <label for="a2">Điểm A2 (40%, thang 0 - 10)</label>
                    <input
                        type="text"
                        id="a2"
                        name="a2"
                        placeholder="Ví dụ: 9.0"
                        value="<?= htmlspecialchars($formInput['a2']) ?>"
                    >
                </div>
            </div>

            <button type="submit" class="btn-submit">Tính điểm &amp; phân loại</button>
        </form>

        <?php if ($submittedResult !== null): ?>
            <div class="result-box">
                <p><strong>Tên sinh viên:</strong> <?= htmlspecialchars($submittedResult['name']) ?></p>
                <p><strong>Điểm tổng kết:</strong> <?= number_format($submittedResult['tong_ket'], 2) ?></p>
                <p><strong>Phân loại:</strong> <span class="badge"><?= htmlspecialchars($submittedResult['phan_loai']) ?></span></p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
