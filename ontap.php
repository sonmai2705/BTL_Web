<?php
    $sql="SELECT * FROM `cauhoitracnghiem`";
    $result=mysqli_query($conn,$sql);
?>
<main>
    <h1>Ôn tập trắc nghiệm</h1>
    <form action="index.php?page_layout=Ontap" method="post">
        <?php
            $cau=0;
            while($q = mysqli_fetch_array($result)){
                $cau=$cau+1;
                $abc=1;
        ?>
            <div>
                <p>Câu <?php echo $cau?>: <?php echo $q['noi_dung_cau_hoi']?></p>
                <?php
                    // while ($abc<5) {
                    foreach(['A','B','C','D'] as $opt):
                ?>
                <input type="radio" name="q<?php echo $cau?>" value="<?php echo $abc?>" required>
                <?php echo $opt . ". " . $q["dap_an_$abc"];?><br>
                <?php
                    $abc=$abc+1;
                    endforeach;
                ?>
            </div>
            <?php
                // echo $q['dap_an_dung'];
                }
            ?>
            <button type="submit">Nộp bài</button>
    </form>
    <?php
        $diem=0;
        $soCau=$cau;
        $cau=0;
        echo $soCau;
        $sql="SELECT dap_an_dung FROM cauhoitracnghiem";
        $result=mysqli_query($conn,$sql);
        while($dad=mysqli_fetch_array($result)){
            $cau=$cau+1;
            if($_POST["q$cau"]==$dad['dap_an_dung']) {
                $diem=$diem+1;
            }
        }
        // echo $_POST["q$cau"];
        $Kq="Điểm: $diem/$soCau!!";
        echo $Kq;
    ?>
</main>

