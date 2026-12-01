<?php
require_once("../db/DBConn.php");
class UserModel
{
	function registerUser($name, $email, $role, $password, $confirm_password) {
		// validation -> homework

		// insert intro DB
		$sql = "INSERT INTO users (`name`, `email`, `role`, `password`) values ('$name', '$email', '$role', '$password')";
		// echo $sql;

		$db = new DBConn();
		$connection = $db->connect();
		$insert_success = $connection->query($sql);
		if ($insert_success) {
			// return $connection->insert_id; // if newly created row's id is needed
			return true;
		} else {
			return false;
		}
	}

	function updateProfile($name, $email, $website) {
		// check required fields
		$error = false;
		$nameErr = $emailErr = $websiteErr = "";
		if ($name === "") {
			$nameErr = "Name is required";
			$error = true;
		}
		
		if ($email === "") {
			$emailErr = "Email is required";
			$error = true;
		} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$emailErr = "Email is invalid";
			$error = true;
		}

		// website format 
		if ($website !== "" && !filter_var($website, FILTER_VALIDATE_URL)) {
			$websiteErr = "Website is not a valid URL";
			$error = true;
		}

		if ($error) {
			return ["nameErr" => $nameErr, "emailErr" => $emailErr, "websiteErr" => $websiteErr];
		} else {
			return [];
			// update DB -> in a future class
		}
		
	}

	function loginCheck($email, $password)
	{
		$usersList = [
			["email" => "abc@aiub.edu", "password" => "123", "role" => "student"],
			["email" => "xyz@aiub.edu", "password" => "1234", "role" => "employee"]
		];

		for ($i = 0; $i < count($usersList); $i++) {
			if ($usersList[$i]['email'] === $email) {
				// account found -> password check
				// echo "email found";
				if ($usersList[$i]['password'] === $password) {
					// echo "Password matched";
					// login successful
					// header("Location: ../view/dashboard.php");
					return $usersList[$i]['role'];
					// exit();
				} else {
					// echo "password incorrect";
					// password incorrect -> 
					// load login view ( with error message: "Incorrect password" )
					// header("Location: ../view/login.php");
					return "";
				}
			}
		}
		// echo "email incorrect";
		// email incorrect -> 
		// load login view ( with error message: "Incorrect email" )
		// header("Location: ../view/login.php");
		return "";
	}
}
