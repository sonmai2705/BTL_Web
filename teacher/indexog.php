<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include "../connect.php";
    ?>
    <header>
        <div>
            <nav>
                <ul>
                    <li><a href="indexog.php?page_layout=Quanlysv">Quản lý sinh viên</a></li>
                    <li><a href="indexog.php?page_layout=Quanlymh">Quản lý môn học</a></li>
                    <li><a href="indexog.php?page_layout=Quanlych">Quẩn lý câu hỏi</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <?php
            if (isset($_GET['page_layout'])) {
                switch ($_GET['page_layout']) {
                    case 'Quanlysv':
                        include "quanlysv.php";
                        break;
                    case 'Quanlymh':
                        include "quanlymh.php";
                        break;
                    case 'Quanlych':
                        include "quanlych.php";
                        break;
                    case 'Themcauhoi':
                        include "chucnang/themcauhoi.php";
                        break;
                    default:
                        
                        break;
                }
            }
        ?>
    </main>
</body>
</html>