<?php
class UserModel
{
	// Returns the user's role if the login is correct, otherwise false
	function loginCheck($email, $password)
	{
		$usersList = [
			["email" => "abc@aiub.edu", "password" => "123", "role" => "student"],
			["email" => "xyz@aiub.edu", "password" => "1234", "role" => "employee"],
			["email" => "admin@aiub.edu", "password" => "admin123", "role" => "admin"]
		];

		for ($i = 0; $i < count($usersList); $i++) {
			if ($usersList[$i]['email'] === $email && $usersList[$i]['password'] === $password) {
				return $usersList[$i]['role'];
			}
		}
		return false;
	}
}
