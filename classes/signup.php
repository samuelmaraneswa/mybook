<?php
/**
 * Signup
 */
class Signup 
{
	private $error = "";

	public function evaluate($data)
	{
		foreach ($data as $key => $value) {
			if(empty($value))
			{
				$this->error .= $key . " is empty!</br>";
			}
			if($key == 'email')
			{
				if(!preg_match("/([\w\-]+\@[\w\-]+)/", $value)){
					$this->error .= "Invalid email address!</br>";
				}
			}
			if($key == 'firstname')
			{
				if(is_numeric($value)){
					$this->error .= "Firstname cant be a number!</br>";
				}
				if(strstr($value, " ")){
					$this->error .= "Firstname cant have spaces!</br>";
				}
				
			}
			if($key == 'lastname')
			{
				if(is_numeric($value)){
					$this->error .= "Lastname cant be a number!</br>";
				}
				if(strstr($value, " ")){
					$this->error .= "Lastname cant have spaces!</br>";
				}
			}
			
		}

		$db = new Database;

		// check tag name
		$data['tag_name'] = strtolower($data['firstname'] . $data['lastname']);

		$sql = "select id from users where tag_name = '$data[tag_name]' limit 1";
		$check = $db->read($sql);
		while(is_array($check)){

			$data['tag_name'] = strtolower($data['firstname'] . $data['lastname']) . rand(0,9999);
			$sql = "select id from users where tag_name = '$data[tag_name]' limit 1";
			$check = $db->read($sql);
		}

		$data['userid'] = $this->create_userid();
		// check userid
		$sql = "select id from users where userid = '$data[userid]' limit 1";
		$check = $db->read($sql);
		while(is_array($check)){

			$data['userid'] = $this->create_userid();
			$sql = "select id from users where userid = '$data[userid]' limit 1";
			$check = $db->read($sql);
		}

		// check email
		$sql = "select id from users where email = '$data[email]' limit 1";
		$check = $db->read($sql);
		if(is_array($check)){

			$this->error .= "Another user is already using that email!</br>";
		}

		if($this->error == "")
		{
			// no error
			$this->create_user($data);
		}else{
			return $this->error;
		}
	}

	public function create_user($data)
	{
		$firstname = ucfirst($data['firstname']);
		$lastname = ucfirst($data['lastname']);
		$gender = $data['gender'];
		$email = $data['email'];
		$password = $this->hash_text($data['password']);
		$userid = $data['userid'];
		$tag_name = $data['tag_name'];
		$date = date("Y-m-d H:i:s");

		// create these
		$url_address = strtolower($firstname) . "." . strtolower($lastname);

		$query = "insert into users (userid,firstname,lastname,gender,email,password,url_address,tag_name,date) values ('$userid','$firstname','$lastname','$gender','$email','$password','$url_address','$tag_name','$date')";
		
		$db = new Database;
		$db->save($query);
	}

	private function hash_text($text)
	{
		$text = hash("sha1", $text);
		return $text;
	}

	private function create_userid()
	{
		$length = rand(4,19);
		$number = "";
		for ($i=0; $i < $length; $i++) { 
			$new_rand = rand(0,9);
			$number .= $new_rand;
		}

		return $number;
	}
}