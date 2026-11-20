<?php
// session
session_start();
$_SESSION['Name'] = "user";
echo "Session Name: " . $_SESSION['Name'];
//cookie
$cookieName = "user";
$cookieValue = "PhoGiaoSu";
setcookie($cookieName, $cookieValue, time() + 86400, "/");
if(isset($_COOKIE[$cookieName])){
    echo "cookie đã tồn tại";
} else{
    echo "cookie chưa được thiết lập";
}
?>