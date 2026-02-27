<?php
	include("classes/autoload.php");

	$error = "";
	$login = new Login;
	$user_data = $login->check_login($_SESSION['mybook_userid']);
	$USER = $user_data;

	if(isset($_GET['id']) && is_numeric($_GET['id']))
	{
		$profile = new Profile;
		$profile_data = $profile->get_profile($_GET['id']);

		if(is_array($profile_data)){
			$user_data = $profile_data[0];
		}
	}

	$msg_class = new Messages;
	
	// new message//check if thread already exists
	if(isset($URL[1]) && $URL[1] == "new"){

		$old_thread = $msg_class->read($URL[2]);
		if(is_array($old_thread)){

			// redirect the user
			header("Location: ".ROOT."messages/read/".$URL[2]);
			die;
		}
	}

	// if message was posted
	if($error == "" && $_SERVER['REQUEST_METHOD'] == "POST")
	{
		$user_class = new User;
		if(is_array($user_class->get_user($URL[2]))){

			$error = $msg_class->send($_POST, $_FILES, $URL[2]);

			header("Location: ".ROOT."messages/read/".$URL[2]);
			die;
		}else{
			$error = "The requested user could not be found!";
		}
	}
?> 

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mybook | Messages</title>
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
		#message_thread{
			padding: 4px;
			font-size: 13px;
			display: flex;
			margin: 8px;
			border-radius: 10px;
		}
		#message_right{
			padding: 4px;
			font-size: 13px;
			display: flex;
			margin: 8px;
			width: 60%;
			float: right;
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
					
					<form method="post" enctype="multipart/form-data">
						<?php 
							if($error != "")
							{
								echo $error;
							}else{
								
								if(isset($URL[1]) && $URL[1] == "read"){
									
									echo "Chatting with:<br>";
									if(isset($URL[2]) && is_numeric($URL[2])){

										$data = $msg_class->read($URL[2]);

										$user = new User;
										$FRIEND_ROW = $user->get_user($URL[2]);

										include("user.php");

										echo '<a href="'.ROOT.'messages">';
										echo '<input type="button" name="" id="post_button" value="All Messages" style="width:auto;cursor:pointer;margin-left:2px">';
										echo '</a>';

										if(isset($data[0]['msgid'])){
											echo '<a href="'.ROOT."delete/thread/".$data[0]['msgid'].'">';
											echo '<input type="button" name="" id="post_button" value="Delete Thread" style="width:auto;cursor:pointer;background-color:red;">';
											echo '</a>';
										}

										echo '
										<div>';

											$User = new User;
											if(is_array($data)){
												foreach ($data as $MESSAGE) {
													$ROW_USER = $User->get_user($MESSAGE['sender']);

													if(i_own_content($MESSAGE)){
														include "message_right.php";
													}else{
														include "message_left.php";
													}
												}
											}

										echo '
										</div>';

										echo '
										<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
												<textarea name="message" placeholder="Write your message here..."></textarea>
												<input type="file" name="file">
												<input type="submit" name="" id="post_button" value="Send"><br>
										</div>';

									}else{
										echo "That user could not be found!<br>";
									}

								}else 
								if(isset($URL[1]) && $URL[1] == "new"){
									echo "Start New Message with:<br>";

									if(isset($URL[2]) && is_numeric($URL[2])){
										$user = new User;
										$FRIEND_ROW = $user->get_user($URL[2]);

										include("user.php");
										echo '
										<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
												<textarea name="message" placeholder="Write your message here..."></textarea>
												<input type="file" name="file">
												<input type="submit" name="" id="post_button" value="Send"><br>
										</div>';

									}else{
										echo "That user could not be found!<br>";
									}
								}else{

									echo "Messages<br><br>";
									$data = $msg_class->read_threads();
									$user = new User;
									$me = esc($_SESSION['mybook_userid']);

									if(is_array($data)){
										foreach ($data as $MESSAGE) {

											$myid = ($MESSAGE['sender'] == $me) ? $MESSAGE['receiver'] : $MESSAGE['sender'];
											$ROW_USER = $user->get_user($myid);
											// print_r($myid);echo "<br>";
											include("thread.php");
										}
									}else{
										echo " ";
									}
 
									echo "<br style='clear:both'>";
								}
							}
						?>
						<br>
					</form>
				</div>

			</div>

		</div>

	</div>

</body>
</html>