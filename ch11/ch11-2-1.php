<?php
require("about_me.php");
echo "W13-EX01" . "<br/>";
echo "<HR>";

$link = mysqli_connect("localhost","root","","myschool")
or die("無法開啟MySQL資料庫連接!<br/>");

echo"MySQL資料庫myschool連接成功!";

$sql = "SELECT * FROM students";//SQL查詢字串
echo "SQL查詢字串:".$sql."<br/>";

if ($result = mysqli_query($link, $sql)) {
    echo "Student data:<br/>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["sno"]."-".$row["name"]."<br/>";
    }
    mysql_free_result($result);
    echo "</table>";
}
mysql_close( $link );