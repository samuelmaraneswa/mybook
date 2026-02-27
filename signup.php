<?php

	include("classes/connect.php");
	include("classes/signup.php");
	
	$firstname = "";
	$lastname = "";
	$gender = "";
	$email = "";
	
	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		$signup = new Signup;
		$result = $signup->evaluate($_POST);

		if($result != "")
		{
			echo "<div style='text-align:center;font-size:12px;color:white;background-color:grey'>";
			echo "The following errors occured:<br>";
			echo $result;
			echo "</div>";
		}else{
			header("Location: ".ROOT."login");
			die;
		}

		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$gender = $_POST['gender'];
		$email = $_POST['email'];
	}
	
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mybook | Signup</title>
	<style type="text/css">
		#bar{
			 height: 100px;
			 background-color: rgb(59,89,152);
			 color: #d9dfeb;
			 padding: 4px;
		}
		#signup_button{
			background-color: #42b72a;
			width: 70px;
			text-align: center;
			padding: 4px;
			border-radius: 4px;
			float: right;
		}
		#login_bar{
			background-color: white;
			width: 800px;
			margin: auto;
			margin-top: 50px;
			padding: 10px;
			text-align: center;
			padding-top: 50px;
			font-weight: bold;
		}
		#text{
			height: 40px;
			width: 300px;
			border-radius: 4px;
			border: solid 1px #ccc;
			padding: 4px;
			font-size: 14px;
		}
		#button{
			width: 300px;
			height: 40px;
			border-radius: 4px;
			font-weight: bold;
			border: solid 1px #ccc;
			background-color: rgb(59,89,152);
			color: white;
		}

	</style>
</head>
<body style="font-family: tahoma;background-color: #e9ebee;">
	
	<div id="bar">
		<div style="font-size: 40px;">Mybook</div> 
		<div id="signup_button">Log in</div> 
	</div>
		
	<div  id="login_bar">

		Signup to mybook<br><br>

		<form method="post" action="">
			<input value="<?=$firstname;?>" id="text" type="text" name="firstname" placeholder="Firstname"><br><br>
			<input value="<?=$lastname;?>" id="text" type="text" name="lastname" placeholder="Lastname"><br><br>
			
			<span style="font-weight: normal;">Gender:</span><br>
			<select style="width:310px;" id="text" type="text" name="gender">
				<option><?=$gender;?></option>
				<option>Male</option>
				<option>Female</option>
			</select><br><br>
			
			<input value="<?=$email;?>" id="text" type="text" name="email" placeholder="Email"><br><br>
			<input id="text" type="password" name="password" placeholder="Password"><br><br>
			<input id="text" type="password" name="password2" placeholder="Retype Password"><br><br>
			<input id="button" type="submit" value="Signup"><br><br><br>
		</form>

		
	</div>
</body>
</html>