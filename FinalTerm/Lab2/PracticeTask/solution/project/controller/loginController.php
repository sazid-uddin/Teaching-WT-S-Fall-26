<?php
require_once("../model/UserModel.php");

$email = $_POST['email'];
$password = $_POST['pass'];

// Requirement 1: empty check, the model is not called
if ($email === "" || $password === "") {
	header("Location: ../view/login.php?error=empty");
	exit();
}

$userModelObj = new UserModel();
$role = $userModelObj->loginCheck($email, $password);

if ($role === false) {
	// Requirement 4: wrong login
	header("Location: ../view/login.php?error=invalid");
} else if ($role === "admin") {
	// Requirement 3: role based redirect
	header("Location: ../view/adminDashboard.php?email=" . $email);
} else {
	header("Location: ../view/dashboard.php?email=" . $email);
}
exit();
