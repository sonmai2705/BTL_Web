<main>
    <h1>Câu hỏi</h1>
    <a href="indexog.php?page_layout=Themcauhoi">Thêm câu hỏi</a>
    <div>
        <table border=1 style="width: 100%;">
            <tr>
                <th>Nội dung câu hỏi</th>
                <th>Đáp án A</th>
                <th>Đáp án B</th>
                <th>Đáp án C</th>
                <th>Đáp án D</th>
                <th>Đáp án đúng</th>
            </tr>
            <?php
                $sql="SELECT * FROM `cauhoitracnghiem`";
                $result=mysqli_query($conn,$sql);
                while ($row=mysqli_fetch_array($result)) {
            ?>
            <tr>
                <td><?php echo $row['noi_dung_cau_hoi']?></td>
                <td><?php echo $row['dap_an_1']?></td>
                <td><?php echo $row['dap_an_2']?></td>
                <td><?php echo $row['dap_an_3']?></td>
                <td><?php echo $row['dap_an_4']?></td>
                <td><?php echo $row['dap_an_dung']?></td>
            </tr>
            <?php
                }
            ?>
        </table>
    </div>
</main>