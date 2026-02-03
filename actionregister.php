<?php
include("connect.php");
$username = $_POST['txtUsername'];
$password= $_POST['txtPassword'];
$pc = $_POST['txtConPassword'];
$title = $_POST['title'];
$firstname = $_POST['txtfirstname'];
$surname = $_POST['txtsurname'];
$phone = $_POST['phone'];
$email = $_POST['txtemail'];
$message = 'Unknown error';
if (!isset($username)) {
    $message = "Please enter a username.";
} else if (!isset($password)) {
    $message = "Please enter a password.";
} else if (!isset($pc)) {
    $message = "Please enter a confrim password.";
} else if ($password != $pc) {
    $message = "Password and Confirm Password do not match.";
} else if (!isset($title)) {
    $message = "Please select a title.";
} else if (!isset($firstname)) {
    $message = "Please enter a first name.";
} else if (!isset($surname)) {
    $message = "Please enter a surname.";
} else if (!isset($phone)) {
    $message = "Please enter a phone number.";
} else if (!isset($email)) {
    $message = "Please enter an email address.";
} else {
    //Check if user already exists
    $sql = "SELECT * FROM tb_member WHERE username = '$u'";
    $result = $conn->query($sql);
var_dump($result);
    if (mysqli_num_rows($result) > 0) {
        echo "Username already exists.";
    } else {
        $sql = "INSERT INTO tb_member (id_member,username,password,ntitle,firstname,surname,email,status,position,phone,active,login_date,login_times,create_date) 
          VALUES (NULL, '$username', '$password', '$title', '$firstname', '$surname', '$email', 'member', 'สมาชิก', '$phone', '1', CURRENT_TIMESTAMP, '0', CURRENT_TIMESTAMP);";
        $result = $conn->query($sql);
        if ($result) {
            $message = "Register Successful.";
        } else {
            $message = "There was an error registering.";
        }
    }
}
echo "<script>alert('$message');</script>";
echo "<script> window.location ='login.php';</script>";
?>