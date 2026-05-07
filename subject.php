<?php
session_start();
if(!isset($_SESSION['roll'])){
    die("Access Denied");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Subject Selection</title>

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

button{
    width:100%;
    padding:10px;
    background:#667eea;
    color:white;
    border:none;
}
</style>
</head>

<body>

<div class="box">
<h2>Select Subject</h2>

<form action="save.php" method="POST">

<label><input type="radio" name="subject" value="BDA" required> BDA</label><br><br>
<label><input type="radio" name="subject" value="CNS"> CNS</label><br><br>

<button>Submit</button>

</form>
</div>

</body>
</html>