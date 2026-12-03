<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['role'] === 'student') {

} else {
	header("Location: ./login.php");
	$_SESSION['login_error'] = "You must be logged in to access this page.";
	exit();
}
$currentTheme = $_COOKIE['theme']; // dark || light
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="./assets/css/<?php echo $currentTheme ?>.css">
</head>
<body>
	<h1>Welcome student, <?php echo $_SESSION['email'] ?></h1>	
	<p>You last logged in on: <?php echo $_SESSION['last_login']?></p>
	<a href="profile.php">Visit and edit your profile</a>
	<a href="../controller/themeController.php?currentPage=dashboard">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
	<br>
	<br>
	<a href="../../controller/logoutController.php">Logout</a>
</body>
</html>