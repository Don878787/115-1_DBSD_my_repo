<?php
require("about_me.php");
echo "W13-EX02" . "<br/>";
echo "<HR>";

$link = mysqli_connect("localhost","root","","myschool_C111181137")
or die("無法開啟MySQL資料庫連接!<br/>");

echo"MySQL資料庫連接成功!<br/>";

$sql = "SELECT * FROM students";//SQL查詢字串
echo "SQL查詢字串:".$sql."<br/>";

if ($result = mysqli_query($link, $sql)) {
    echo "Student data from myschool_C111181137:<br/>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"]."-".$row["name"]."<br/>";
    }
    mysqli_free_result($result);
}
mysqli_close( $link );