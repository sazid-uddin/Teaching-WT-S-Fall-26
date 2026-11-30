<?php
$currentTheme = $_COOKIE['theme']; // dark || light
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="./assets/css/<?php echo $currentTheme ?>.css">
</head>
<body>
	<h1>Welcome, $email</h1>	
	<a href="profile.php">Visit and edit your profile</a>
	<a href="../controller/themeController.php?currentPage=dashboard">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
</body>
</html>