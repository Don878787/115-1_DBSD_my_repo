<?php
require("about_me.php");
echo "W13-EX04" . "<br/>";
echo "<HR>";

session_start();  // 啟用交談期
    $username = "";
    $password = "";
    // 取得表單欄位值
    if (isset($_POST["Username"]))
        $username = $_POST["Username"];
    if (isset($_POST["Password"]))
        $password = $_POST["Password"];
    if ($username != ""&& $password != "") {

        $sql = "SELECT * FROM students WHERE password='";
        $sql .= $password . "' AND username='" . $username . "'";
    }
?>


<form action="login.php" method="post">
    <table align="center" bgcolor="#FFCC99">
        <tr>
            <td>
                <font size="2">使用者名稱:</font>
            </td>
            <td><input type="text" name="Username" size="15" maxlength="10" />
            </td>
        </tr>
        <tr>
            <td>
                <font size="2">使用者密碼:</font>
            </td>
            <td><input type="password" name="Password" size="15" maxlength="10" />
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="登入網站" />
            </td>
        </tr>
    </table>
</form>