<?php
session_start();

	include("classes/connect.php");
	include("classes/login.php");
	
	$email = "";
	$password = "";
	
	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		$login = new Login;
		$result = $login->evaluate($_POST);

		if($result != "")
		{
			echo "<div style='text-align:center;font-size:12px;color:white;background-color:grey'>";
			echo "The following errors occured:<br>";
			echo $result;
			echo "</div>";
		}else{
			header("Location: ".ROOT."home");
			die;
		}

		$email = $_POST['email'];
		$password = $_POST['password'];
	}
	
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mybook | Login</title>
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
		<a href="<?=ROOT?>signup"><div id="signup_button">Signup</div></a> 
	</div>
		
	<div  id="login_bar">

		<form method="post">
			Login to mybook<br><br>

			<input value="<?=$email?>" id="text" type="text" name="email" placeholder="Email"><br><br>
			<input value="<?=$password?>" id="text" type="password" name="password" placeholder="Password"><br><br>
			<input id="button" type="submit" value="Login"><br><br><br>
		</form>
	
	</div>
</body>
</html>