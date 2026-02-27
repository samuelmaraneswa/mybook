<?php

	include("classes/autoload.php");

	$login = new Login;
	$_SESSION['mybook_userid'] = isset($_SESSION['mybook_userid']) ? $_SESSION['mybook_userid'] : 0;
	$user_data = $login->check_login($_SESSION['mybook_userid'],false);

	$USER = $user_data;

	if(isset($URL[1]) && is_numeric($URL[1]))
	{
		$profile = new Profile;
		$profile_data = $profile->get_profile($URL[1]);

		if(is_array($profile_data)){
			$user_data = $profile_data[0];
		}
	} 

	//posting starts here
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		include("change_image.php");
		
		if(isset($_POST['firstname'])){

			$settings_class = new Settings;
			$settings_class->save_settings($_POST, $_SESSION['mybook_userid']);
			
		}else if(isset($_POST['post'])){

			$post = new Post;
			$id = $_SESSION['mybook_userid'];
			$result = $post->create_post($id, $_POST,$_FILES);

			if($result == "")
			{
				header("Location: ".ROOT."profile");
				die;
			}else{
				echo "<div style='text-align:center;font-size:12px;color:white;background-color:grey'>";
				echo "The following errors occured:<br>";
				echo $result;
				echo "</div>";
			}
		}	
	}

	$id = $user_data['userid'];
	// collect posts
	$post = new Post;
	$posts = $post->get_posts($id);

	// collect friends
	$user = new User;
	$friends = $user->get_following($user_data['userid'], "user");

	$image_class = new Image;

	// check if this is from a notification
	if(isset($URL[2])){
		notification_seen($URL[2]);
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
		#textbox{
			width: 100%;
			height: 20px;
			border-radius: 4px;
			border: solid thin grey;
			padding: 4px;
			font-size: 14px;
			margin: 10px;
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
			margin-top: -200px;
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
			background-color: white;
			min-height: 400px;
			margin-top: 20px;
			color: #aaa;
			padding: 8px;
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
			min-width: 50px;
			cursor: pointer;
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

	</style>
</head>
<body style="font-family:tahoma;background-color: #d0d8e4;">

	<br>
	<!-- top bar -->
	<?php include('header.php')?>

	<!-- change profile image area -->
	<div id="change_profile_image" style="display: none; position: absolute;width: 100%;height: 100%;background-color: #000000aa;">
		<div style="max-width: 600px;margin: auto; min-height: 400px;flex: 2.5;padding: 20px;padding-right: 0px;">
			
			<form method="post" action="<?=ROOT?>profile/profile" enctype="multipart/form-data">
				<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
					
					<input type="file" name="file">
					<input type="submit" name="" id="post_button" value="Change" style="width:auto">
					<br>
					
					<div style="text-align: center;"><br><br>
						<?php
							// check for mode
							if(isset($_GET['change']) && $change = $_GET['change'] == "cover")
							{
								$change = "cover";
								echo "<img src='" . ROOT . "$user_data[cover_image]' style='max-width:500px;'>";
							}else{
								echo "<img src='".ROOT."$user_data[profile_image]' style='max-width:500px;'>";
							}
						?>
					</div>

				</div>
			</form>

		</div>
	</div>

	<!-- change cover image area -->
	<div id="change_cover_image" style="display: none; position: absolute;width: 100%;height: 100%;background-color: #000000aa;">
		<div style="max-width: 600px;margin: auto; min-height: 400px;flex: 2.5;padding: 20px;padding-right: 0px;">
			
			<form method="post" action="<?=ROOT?>profile/cover" enctype="multipart/form-data">
				<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
					
					<input type="file" name="file">
					<input type="submit" name="" id="post_button" value="Change" style="width:auto">
					<br>
					
					<div style="text-align: center;"><br><br>
						<?php
							
							echo "<img src='".ROOT."$user_data[cover_image]' style='max-width:500px;'>";
						?>
					</div>

				</div>
			</form>

		</div>
	</div>
	
	<!-- cover area -->
	<div id="" style="width: 800px;margin: auto;min-height: 400px;">
		
		<div style="background-color: white;text-align: center;color: #405d9b;">

			<?php
				$image = "images/mountain.jpg";	
				if(file_exists($user_data['cover_image']))
				{
					$image = $image_class->get_thumb_cover($user_data['cover_image']);

					$image_cover = $user_data['cover_image'];
					$db = new Database;
					$sql = "SELECT postid FROM `posts` WHERE image = '$image_cover'";
					$image_cover = $db->read($sql);
				}
			?>

			<?php
				$link_cover = "";
				if($user_data['gender'] == 'Female' && !file_exists($user_data['cover_image'])){
					$link_cover = "images/mountain.jpg";
				}else{
					$link_cover = ROOT."single_post/".$image_cover[0]['postid'];
				}
			?>

			<a href="<?=$link_cover?>">
				<img src="<?=ROOT.$image?>" style="width:100%">
			</a>

			<span style="font-size:12px;">

				<?php
					$image = "images/user_male.jpg";
					if($user_data['gender'] == 'Female')
					{
						$image = "images/user_female.jpg";
					}	

					if(file_exists($user_data['profile_image']))
					{
						$image = $image_class->get_thumb_profile($user_data['profile_image']);
						
						$image_profile = $user_data['profile_image'];
						$db = new Database;
						$sql = "SELECT postid FROM `posts` WHERE image = '$image_profile'";
						$image_profile = $db->read($sql);
					}
				?>

				<?php
					$link = "images/user_male";
					if($user_data['gender'] == 'Female' && !file_exists($user_data['profile_image'])){
						$link = "images/user_female.jpg";
					}else{
						$link = ROOT."single_post/".$image_profile[0]['postid'];
					}
				?>
				<a href="<?=$link?>">
					<img id="profile_pic" src="<?=ROOT . $image?>">
				</a>

				<br>

				<?php if(i_own_content($user_data)):?>
					<a onclick="show_change_profile_image(event)" style="text-decoration: none;color: #f0f;" href="<?=ROOT?>change_profile_image.php/profile">Change Profile Image</a> |
					<a onclick="show_change_cover_image(event)" style="text-decoration: none;color: #f0f;" href="<?=ROOT?>change_profile_image.php/cover">Change Cover</a>
				<?php endif;?>

			</span>
			<br>
			
			<div style="font-size:20px">
				<a href="<?=ROOT?>profile/<?=$user_data['userid']?>" style="text-decoration: none;color: black;">
					<?=$user_data['firstname'] . " " . $user_data['lastname']?>
					<br>
					<span style="font-size: 12px;">
						@<?=$user_data['tag_name'];?>
					</span>
				</a>

				<?php
					$mylikes = "";
					if($user_data['likes'] > 0)
					{
						$mylikes = "(" . $user_data['likes'] . " Followers)";
					}
				?>
				<br>
			
				<a href="<?=ROOT?>like/user/<?=$user_data['userid']?>">
					<input id="post_button" type="submit" value="Follow <?=$mylikes?>" style="width: auto;margin-right: 10px;">
				</a>

				<?php if($user_data['userid'] == $_SESSION['mybook_userid']):?>
					<a href="<?=ROOT?>messages">
						<input id="post_button" type="submit" value="Messages" style="width: auto;margin-right: 10px;background-color: #1b9186;">
					</a>
				<?php else:?>
					<a href="<?=ROOT?>messages/new/<?=$user_data['userid']?>">
						<input id="post_button" type="submit" value="Message" style="width: auto;margin-right: 10px;background-color: #1b9186;">
					</a>
				<?php endif;?>

			</div>
			<br>
			<br>

			<a href="<?=ROOT?>home"><div id="menu_buttons">Timeline</div></a>
			<a href="<?=ROOT?>profile/<?=$user_data['userid']?>/about"><div id="menu_buttons">About</div></a>
			<a href="<?=ROOT?>profile/<?=$user_data['userid']?>/followers"><div id="menu_buttons">Followers</div></a>
			<a href="<?=ROOT?>profile/<?=$user_data['userid']?>/following"><div id="menu_buttons">Following</div></a>
			<a href="<?=ROOT?>profile/<?=$user_data['userid']?>/photos"><div id="menu_buttons">Photos</div></a>
			
			<?php
				if($user_data['userid'] == $_SESSION['mybook_userid']){
					echo '<a href="'.ROOT.'profile/'.$user_data['userid'].'/groups"><div id="menu_buttons">Groups</div></a>';
					echo '<a href="'.ROOT.'profile/'.$user_data['userid'].'/settings"><div id="menu_buttons">Settings</div> </a>';
				}
			?>

		</div>

		<!-- below cover area -->
		<?php
			$section = "default";

			if(isset($URL[2]))
			{
				$section = $URL[2];
			}

			if($section == "default"){
				include("profile_content_default.php");
			}else if($section == "photos"){
				include("profile_content_photos.php");
			}else if($section == "followers"){
				include("profile_content_followers.php");
			}else if($section == "following"){
				include("profile_content_following.php");
			}else if($section == "about"){
				include("profile_content_about.php");
			}else if($section == "groups"){
				include("profile_content_groups.php");
			}else if($section == "settings"){
				include("profile_content_settings.php");
			}
		?>

	</div>

</body>
</html>

<script type="text/javascript">

	function show_change_profile_image(event){

		event.preventDefault();
		var profile_image = document.getElementById("change_profile_image");
		profile_image.style.display = "block";
	}

	function hide_change_profile_image(){

		var profile_image = document.getElementById("change_profile_image");
		profile_image.style.display = "none";
	}

	function show_change_cover_image(event){

		event.preventDefault();
		var cover_image = document.getElementById("change_cover_image");
		cover_image.style.display = "block";
	}

	function hide_change_cover_image(){

		var cover_image = document.getElementById("change_cover_image");
		cover_image.style.display = "none";
	}

	window.onkeydown = function(key){

		if(key.keyCode == 27){

			hide_change_profile_image();
			hide_change_cover_image();
		}
	}
	
</script>