<?php
require_once("../model/UserModel.php");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	// form validation
	$userModelObj = new UserModel();
	$registrationSucess = $userModelObj->registerUser($_POST['name'], $_POST['email'], $_POST['role'], $_POST['pass'], $_POST['confirm_pass']);
	if ($registrationSucess) {
		header("Location: ../view/login.php?message=Registration successful. Please login.");
	} else {
		header("Location: ../view/register.php?error=Registration failed. Please try again.");
	}
} else {
	header("Location: ../view/register.php?");
}