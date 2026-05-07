<?php
session_start();
include "db.php";

if(!isset($_SESSION['roll'])){
    die("⛔ Access Denied");
}

$roll = $_SESSION['roll'];

$sql = "SELECT * FROM students WHERE roll='$roll'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Confirmation</title>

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
    width:350px;
}

table{
    width:100%;
    border-collapse:collapse;
}

td,th{
    border:1px solid #ddd;
    padding:10px;
}

th{
    background:#667eea;
    color:white;
}

button{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:none;
    cursor:pointer;
}

.edit{
    background:#ff4b5c;
    color:white;
}

.logout{
    background:#333;
    color:white;
}
</style>
</head>

<body>

<div class="box">

<h2>🎓 My Details</h2>

<?php if($row){ ?>

<table>
<tr><th>Name</th><td><?php echo $row['name']; ?></td></tr>
<tr><th>Roll</th><td><?php echo $row['roll']; ?></td></tr>
<tr><th>Dept</th><td><?php echo $row['dept']; ?></td></tr>
<tr><th>Subject</th><td><?php echo $row['subject']; ?></td></tr>
</table>

<a href="subject.php">
<button class="edit">✏ Edit Subject</button>
</a>



<?php } ?>

</div>

</body>
</html>