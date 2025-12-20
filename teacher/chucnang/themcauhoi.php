<main>
    <h1>Thêm câu hỏi</h1>
    <form action="indexog.php?page_layout=Themcauhoi" method="post">
        <div>
            <input type="text" name="quest" placeholder="Câu hỏi">
        </div>
        <div>
            <input type="text" name="answer1" placeholder="Đáp án A">
        </div>
        <div>
            <input type="text" name="answer2" placeholder="Đáp án B">
        </div>
        <div>
            <input type="text" name="answer3" placeholder="Đáp án C">
        </div>
        <div>
            <input type="text" name="answer4" placeholder="CĐáp án D">
        </div>
        <div>
            <input type="text" name="trueanswer" placeholder="Đáp án đúng">
        </div>
        <input type="submit" value="Thêm">
    </form>
    <?php
        if (!empty($_POST['quest']) &&
            !empty($_POST['answer1']) &&
            !empty($_POST['answer2']) &&
            !empty($_POST['answer3']) &&
            !empty($_POST['answer4']) &&
            !empty($_POST['trueanswer'])) {

            $quest=$_POST['quest'];
            $answer1=$_POST['answer1'];
            $answer2=$_POST['answer2'];
            $answer3=$_POST['answer3'];
            $answer4=$_POST['answer4'];
            $true_answer=$_POST['trueanswer'];

            $sql="INSERT INTO `cauhoitracnghiem`(`noi_dung_cau_hoi`, `dap_an_1`, `dap_an_2`, `dap_an_3`, `dap_an_4`,`dap_an_dung`) 
            VALUES ('$quest','$answer1','$answer2','$answer3','$answer4','$true_answer')";
            $result=mysqli_query($conn,$sql);
            header('location: indexog.php?page_layout=Quanlych');
        }
    ?>
</main>