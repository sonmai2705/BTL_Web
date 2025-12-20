<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web học tập</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <?php
        session_start();
        if (!isset($_SESSION["username"])) {
            header('location: login.php');
        }
        include "connect.php";
        $userid=$_SESSION['userid'];
    ?>
    <header>
        <div class="header-conten">
            <nav class="danhmuc">
                <ul>
                    <li>Logo</li>
                    <li><a href="index.php?page_layout=Trangchu">Trang chủ</a></li>
                    <li><a href="index.php?page_layout=Khoahoc">Môn học</a></li>
                    <li><a href="index.php?page_layout=Ontap">Ôn tập</a></li>

                </ul>
            </nav>
            <div>
                <a href="index.php?page_layout=Trangcanhan&id=<?php echo $userid?>">Trang cá nhân</a>
                <a href="index.php?page_layout=Dangxuat">Đăng xuất</a>
            </div>
        </div>
    </header>
        <?php
            if (isset($_GET['page_layout'])) {
                switch ($_GET['page_layout']) {
                case 'Trangchu':
                    include "trangchu.php";
                    break;
                case 'Khoahoc':
                    include "khoahoc.php";
                    break;
                case 'Ontap':
                    include "ontap.php";
                    break;
                case 'Trangcanhan':
                    include "trangcanhan.php";
                    break;
                case 'Dangxuat':
                    include "dangxuat.php";
                    break;
                case 'Capnhat':
                    include "capnhatpro.php";
                    break;
                default:
                    include "gioithieu.php";
                    break;
                }
            }else {
                include "gioithieu.php";
            }
        ?>
</body>
</html>