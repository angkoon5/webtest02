<meta charset="utf-8">
<?php
  $conn=mysqli_connect('localhost','root','','webtest');
  mysqli_set_charset($conn, 'utf8');
  if (!$conn) {
    echo "Error: Unable to connect to MySQL." . PHP_EOL;
    echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
    echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
    exit;
}
  #function hd($name){
    #header("location:$name");
  #}
?>

 