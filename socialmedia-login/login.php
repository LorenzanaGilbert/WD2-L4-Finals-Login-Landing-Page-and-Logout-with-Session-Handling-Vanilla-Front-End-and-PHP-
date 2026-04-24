<?php
session_start();

/* Local Array Users */
$users = [
    "gilbert" => "12345",
    "student" => "password",
    "admin" => "admin123"
];

$username = $_POST['username'];
$password = $_POST['password'];

if(isset($users[$username]) && $users[$username] == $password){
    $_SESSION['username'] = $username;
    header("Location: landing.php");
    exit();
} else {
    echo "<script>
            alert('Invalid Username or Password');
            window.location='index.php';
          </script>";
}
?>
