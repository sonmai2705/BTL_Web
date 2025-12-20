<main>
    <?php
        $sql="SELECT * FROM `nguoi_dung` WHERE Id=$userid";
        $result=mysqli_query($conn,$sql);
        $user=mysqli_fetch_assoc($result);
    ?>
    <div class="">
        <div>
            <img src="<?php echo $user['avatar']?>" alt="">
        </div>
        <div class="">
            <p>Họ tên: <?php echo $user['ten_dang_nhap']?></p>
            <p>Email: <?php echo $user['email']?></p>
        </div>
        <div>
            <a href="index.php?page_layout=Capnhat&id=<?php echo $user['Id']?>">Cập nhật profile</a>
        </div>
    </div>
</main>