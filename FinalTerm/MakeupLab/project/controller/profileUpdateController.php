<?php
require_once("../model/UserModel.php");

$name = $_POST['name'];
$email = $_POST['email'];
$website = $_POST['website'];

$userModelObj = new UserModel();
$errors = $userModelObj->updateProfile($name, $email, $website);

if (empty($errors)) {
	// form validation successful
	header("Location: ../view/profile.php?success=Your profile was updated"); // with success message
} else {
	$nameErr = $errors['nameErr'];
	$emailErr = $errors['emailErr'];
	$websiteErr = $errors['websiteErr'];
	header("Location: ../view/profile.php?nameErr=$nameErr&emailErr=$emailErr&websiteErr=$websiteErr&namePrevValue=$name&emailPrevValue=$email&websitePrevValue=$website"); // with error messages
}
