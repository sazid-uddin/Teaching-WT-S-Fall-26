<?php
// first create a session
session_start();
require_once("../model/UserModel.php");
// echo "Login controller called <br>";
// php superglobal variable $_GET
// var_dump($_GET);
// echo "<br>";
// echo $_GET['email'];
// echo "<br>";
// echo $_GET['password'];
// var_dump($_POST);
// echo "<br>";
// echo $_POST['email'];
// echo "<br>";
// echo $_POST['password'];

// login check in mock DB
$email = $_POST['email'];
$password = $_POST['pass'];

$userModelObj = new UserModel();
$role = $userModelObj->loginCheck($email, $password);
if(!empty($role)) {
	// store logged in state in session
	$_SESSION['logged_in'] = true;
	$_SESSION['email'] = $email;
	$_SESSION['last_login'] = date("D-M-Y HH:mm:ss", time());
	$_SESSION['role'] = $role;

	if ($role === 'student') {
		header("Location: ../view/student/dashboard.php");
	} else if ($role ==='employee') {
		header("Location: ../view/employee/dashboard.php");
	} else {
		header("Location: ../view/dashboard.php");
	}
	
} else {
	header("Location: ../view/login.php"); // with error message (next class)
}