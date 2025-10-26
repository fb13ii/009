<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$isAdmin = ($_SESSION['role'] == 'admin');
?>
<html>
<head>

<link href="web/css/style.css" type="text/css" rel="stylesheet" />
</head>
<body>
    <h2>   How to Create PHP Crud using OOPS an MySQLi</h2>
    <div>
        <ul class="menu-list">
            <?php if ($isAdmin): ?>
                <li><a href="index.php">Student</a></li>
                <li><a href="index.php?action=attendance">Attendance</a></li>
                
            <?php else: ?>
                <li><a href="index.php?action=attendance">Attendance</a></li>
            <?php endif; ?>
            <li style="float: right;"><a href="logout.php"> logout </a></li>
        </ul>
    </div>
</body>
</html>