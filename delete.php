<?php
	include("classes/autoload.php");

	$login = new Login;
	$user_data = $login->check_login($_SESSION['mybook_userid']);
	$USER = $user_data;
	
	$Post = new Post;
	$msg_class = new Messages;

	if(isset($_SERVER['HTTP_REFERER']) && !strstr($_SERVER['HTTP_REFERER'], "/delete/"))
	{
		$_SESSION['return_to'] = $_SERVER['HTTP_REFERER'];
	}

	$error = "";
	if(isset($URL[1])){

		if($URL[1] == 'msg'){

			$MESSAGE = $msg_class->read_one($URL[2]);

			if(!$MESSAGE)
			{
				$error = "Access denied! You cant't delete this message";
			}
		}else if($URL[1] == 'thread'){

			$MESSAGE = false;
			
			if(isset($URL[2])){
				$MESSAGE = $msg_class->read_one_thread($URL[2]);
			}

			if(!$MESSAGE)
			{
				$error = "Access denied! You cant't delete this thread";
			}
		}else{

			$ROW = $Post->get_one_post($URL[1]);

			if(!$ROW)
			{
				$error = "No such post was found!";
			}else{
				if(!i_own_content($ROW)){
					$error = "Access denied!";
				}
			}
		}
	}else{
		$error = "No such post was found!";
	}

	// if something was posted
	if($error == "" && $_SERVER['REQUEST_METHOD'] == "POST")
	{
		if($URL[1] == 'msg'){
			
			$msg_class->delete_one($_POST['id']);
		}else if($URL[1] == 'thread'){
			
			$msg_class->delete_one_thread($_POST['id']);
		}else{

			$Post->delete_post($_POST['postid']);
		}

		header("Location: ".$_SESSION['return_to']);
		die;
	}
?> 

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mybook | Profile</title>
	<style type="text/css">
		#blue_bar{
			height: 50px;
			background-color: #405d9b;
			color: #d9dfeb;
		}
		#search_box{
			width: 400px;
			height: 20px;
			border-radius: 4px;
			border: none;
			padding: 4px;
			font-size: 14px;
			background-image: url(images/search.png);
			background-repeat: no-repeat;
			background-position: right;
		}
		#profile_pic{
			width: 150px;
			border-radius: 50%;
			border: solid 2px white;
		}
		#menu_buttons{
			width: 100px;
			display: inline-block;
			margin: 2px;
		}
		#friends_img{
			width: 75px;
			float: left;
			margin: 8px;
		}
		#friends_bar{
			min-height: 400px;
			margin-top: 20px;
			color: #405d9b;
			padding: 8px;
			text-align: center;
			font-size: 20px;
		}
		#friends{
			clear: both;
			font-size: 12px;
			font-weight: bold;
			color: #405d9b;
		}
		textarea{
			width: 100%;
			border: none;
			font-family: tahoma;
			font-size: 14px;
			height: 60px;
		}
		#post_button{
			float: right;
			background-color: #405d9b;
			border: none;
			color: white;
			padding: 4px;
			font-size: 14px;
			border-radius: 2px;
			width: 50px;
		}
		#post_bar{
			margin-top: 20px;
			background-color: white;
			padding: 10px;
		}
		#post{
			padding: 4px;
			font-size: 13px;
			display: flex;
			margin-bottom: 20px;
		}
		#message_left{
			padding: 4px;
			font-size: 13px;
			display: flex;
			margin: 8px;
			width: 60%;
			float: left;
			border-radius: 10px;
		}

	</style>
</head>
<body style="font-family:tahoma;background-color: #d0d8e4;">

	<br>
	<!-- top bar -->
	<?php include('header.php')?>

	<!-- cover area -->
	<div id="" style="width: 800px;margin: auto;min-height: 400px;">
		
		<!-- below cover area -->
		<div style="display: flex;">

			<!-- posts area -->
			<div style="min-height: 400px;flex: 2.5;padding: 20px;padding-right: 0px;">
				
				<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
					
					<form method="post">
						<?php 
							if($error != "")
							{
								echo $error;
							}else{

								if(isset($URL[1]) && $URL[1] == 'msg'){

									echo "Are you sure to delete this message?<br><br>";
									$user = new User;
									$ROW_USER = $user->get_user($MESSAGE['sender']);

									include("message_left.php");
									
									echo "<input type='hidden' name='id' value='$MESSAGE[id]'>";
									echo "<input type='submit' id='post_button' value='Delete'>";

								}else if(isset($URL[1]) && $URL[1] == 'thread'){

									echo "Are you sure to delete this thread?<br><br>";
									$user = new User;
									$ROW_USER = $user->get_user($MESSAGE['sender']);

									include("message_left.php");
									
									echo "<input type='hidden' name='id' value='$MESSAGE[msgid]'>";
									echo "<input type='submit' id='post_button' value='Delete'>";
								}else{

									echo "Are you sure to delete this post?<br><br>";
									$user = new User;
									$ROW_USER = $user->get_user($ROW['userid']);

									include("post_delete.php");
									
									echo "<input type='hidden' name='postid' value='$ROW[postid]'>";
									echo "<input type='submit' id='post_button' value='Delete'>";
								}
							}
						?>
						<br style="clear: both">
					</form>
				</div>

			</div>

		</div>

	</div>

</body>
</html>