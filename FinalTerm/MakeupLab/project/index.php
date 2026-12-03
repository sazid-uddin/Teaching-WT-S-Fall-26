<?php
// ROUTER
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
	if ($_SESSION['role'] === 'student'){
		header("Location: ./view/student/dashboard.php");
		// include("./view/student/dashboard.php");
	}
	else if ($_SESSION['role'] === 'employee') {
		header("Location: ./view/employee/dashboard.php");
		// include("./view/employee/dashboard.php");
	}
	else {
		header("Location: ./view/dashboard.php");
		// include("./view/dashboard.php");
	}
} else {
	header("Location: ./view/login.php");
	// include("./view/login.php");
}

// include if you don't want to redirect to login page, but show the login page in index.php
// this will prevent the URL from changing to /view/login.php and exposing the structure of your project to the user.
?>

