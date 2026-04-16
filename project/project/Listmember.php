<?php
include 'config.php';

// Fix lỗi warning $user_id
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

include 'header.php';

// Danh sách thành viên nhóm - chỉnh sửa thông tin của nhóm bạn vào đây
$members = [
    [
        "stt"  => 1,
        "name" => "Lai Ba Trung",
        "mssv" => "24678681",
        "role" => "Code"
    ],
    [
        "stt"  => 2,
        "name" => "Thành viên 2",
        "mssv" => "XXXXXXXX",
        "role" => "Code"
    ],
    [
        "stt"  => 3,
        "name" => "Thành viên 3",
        "mssv" => "XXXXXXXX",
        "role" => "Thành viên"
    ],
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thành viên nhóm</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .member-table {
            width: 60%;
            margin: 40px auto;
            border-collapse: collapse;
        }
        .member-table th {
            background-color: #333;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .member-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
        }
        .member-table tr:hover {
            background-color: #f5f5f5;
        }
        h2 {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>

<h2>Danh sách thành viên nhóm</h2>

<table class="member-table">
    <tr>
        <th>STT</th>
        <th>Họ và tên</th>
        <th>MSSV</th>
        <th>Vai trò</th>
    </tr>
    <?php foreach($members as $m): ?>
    <tr>
        <td><?= $m['stt'] ?></td>
        <td><?= $m['name'] ?></td>
        <td><?= $m['mssv'] ?></td>
        <td><?= $m['role'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include 'footer.php'; ?>
</body>
</html>