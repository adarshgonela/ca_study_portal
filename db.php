<?php
$prod = false;
if($prod){
    $sname = "srv831.hstgr.io";
    $uname = "u632400949_staffleaves";
    $password = "Vcti@2026";
    $db_name = "u632400949_vctileaves";
     echo $sname, $uname, $password, $db_name;
}
else{
    $sname = "localhost";
    $uname = "root";
    $password = "root";
    $db_name = "lms";
    // echo $sname, $uname, $password, $db_name;

}


$conn = mysqli_connect($sname, $uname, $password, $db_name);
// echo $conn;
if (!$conn) {
	echo "Connection Failed!";
	exit();
}