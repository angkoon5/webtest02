<?php
session_start(); 
ob_start();
echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';

if($_POST['email'] == "") {                   
echo "<script>alert('กรุณาใส่ชื่อผู้ใช้');window.location ='login.php';</script>";
} else if($_POST['password'] == "") {        
echo "<script>alert('กรุณาใส่รหัสผ่าน'); window.location ='login.php';</script>";
} else {                                             
include("connect.php");     
$email = $_POST['email'];
$password = $_POST['password'];

	$meSQL = "SELECT id_member,email,status,active,firstname,surname FROM tb_member WHERE email='{$email}' AND password='{$password}'";
    $result = $conn->query($meSQL);
    if ($result->num_rows > 0) {
	$row = $result->fetch_assoc();
	if ($row['active'] != 1) {echo "<script>alert('อยู่ระหว่างตรวจสอบข้อมูลการสมัคร'); window.location ='index.php';</script>";}
        $_SESSION['id'] = $row['id_member'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['status'] = $row['status'];
        $_SESSION['firstname'] = $row['firstname'];
        $_SESSION['surname'] = $row['surname'];
        // เผื่อทำการแบ่งตำแหน่งและหน้าที่จะเข้า
		// if($_SESSION["status"]=="admin"){
		// 	Header("Location: admin/index.php");

		// }
		// if ($_SESSION["status"]=="member"){ 
		//   Header("Location: member/index.php");
		// }

        if(!empty($_POST["remember"])) {
				setcookie ("emaillogin",$_POST["emaillogin"],time()+ 60 * 60 * 24 * 365, "/");
				setcookie ("passwordform",$_POST["password"],time()+ 60 * 60 * 24 * 365, "/");
				setcookie("firstname", $row["firstname"], time()+ 60*60*24*365, "/");
				setcookie("surname", $row["surname"], time()+ 60*60*24*365, "/");

			} else {
				if(isset($_COOKIE["emaillogin"])) {
					setcookie ("emaillogin","");
				}
				if(isset($_COOKIE["passwordform"])) {
					setcookie ("passwordform","");
				}
			}
			$ldate = date('Y-m-d H:i:s');
			$meSQL2 = "UPDATE tb_member ";
			$meSQL2 .="SET login_date='{$ldate}',"
			. "login_times=login_times+1 ";
			$meSQL2 .= "WHERE id_member='{$row['id_member']}' ";
			$meQuery2 = $conn->query($meSQL2);
			
		echo "<script>window.location ='index.php';</script>";
    } else {
		echo "<script>alert('ไม่สามารถเข้าสู่ระบบได้เนื่องจากรหัสผิดพลาด'); window.location ='login.php';</script>";
    }
}
ob_end_flush();
$conn->close();
?>