<?php
/*$fname=$_post['fname'];
$lname=$_post['lname'];
$phone=$_post['phone no'];
$email=$_post['email'];
$pswd=$_post['pswd'];

$conn=new mysqli('localhost','root','','restro');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
}else{
$stmt=$conn->prepare("insert into registration(fname,lname,phone no,email,pswd)
value(?, ?, ?, ?, ?)");
$stmt->bind_param("ssiss,$fname,$lname,$phone,$email,$pswd");
$stmt->execute();
echo"registration successfully....";
$stmt->close();
$conn->close();
}

?>*/