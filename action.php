<?php
include 'conn.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
     $email=$_POST['email'];
      $password=$_POST['password'];
$query=mysqli_query($conn, "INSERT INTO student(id,name,email,password) values('','$name','$email','$password')");
header("location:index.php");
exit;
}

if(isset($_POST['submit'])){
    $id=$_POST['id'];
    
$query=mysqli_query($conn, "SELECT * FROM student WHERE  id=$id");
header("location:index.php");
exit;

}





if(isset($_POST['submit'])){
    $id=$_GET['id'];
$query=mysqli_query($conn, "UPDATE student SET name='$name' , email='$email' ,password='$password'");
header("location:index.php");
exit;

}



?>