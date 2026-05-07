<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $dept = $_POST['dept'];

    $_SESSION['roll'] = $roll;
    $_SESSION['name'] = $name;
    $_SESSION['dept'] = $dept;

    // check if user exists
    $sql = "SELECT * FROM students WHERE roll='$roll'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        header("Location: confirm.php");
    } else {
        header("Location: subject.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(to right,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:white;
    padding:30px;
    border-radius:12px;
    width:300px;
}

input,button{
    width:100%;
    padding:10px;
    margin:8px 0;
}

button{
    background:#667eea;
    color:white;
    border:none;
}
</style>
</head>

<body>

<div class="box">
<h2>Student Login</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="text" name="roll" placeholder="Roll No" required>
<input type="text" name="dept" placeholder="Branch" required>
<button name="login">Login</button>
</form>

</div>

</body>
</html>