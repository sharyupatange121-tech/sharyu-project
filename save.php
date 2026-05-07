<?php
session_start();
include "db.php";

$roll = $_SESSION['roll'];
$name = $_SESSION['name'];
$dept = $_SESSION['dept'];
$subject = $_POST['subject'];

// check
$sql = "SELECT * FROM students WHERE roll='$roll'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    $update = "UPDATE students SET subject='$subject' WHERE roll='$roll'";
    mysqli_query($conn,$update);

} else {

    $insert = "INSERT INTO students(name,roll,dept,subject)
               VALUES('$name','$roll','$dept','$subject')";
    mysqli_query($conn,$insert);
}

// go to confirmation
header("Location: confirm.php");
?>