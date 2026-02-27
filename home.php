<?php

	include("classes/autoload.php");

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
 
	//posting starts here
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		if(isset($_POST['firstname'])){

			$settings_class = new Settings;
			$settings_class->save_settings($_POST, $_SESSION['mybook_userid']);
		}else{

			$post = new Post;
			$id = $_SESSION['mybook_userid'];
			$result = $post->create_post($id, $_POST,$_FILES);

			if($result == "")
			{
				header("Location:" . ROOT . "home");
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
	$friends = $user->get_friends($id);

	$image_class = new Image;
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mybook | Timeline</title>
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
			color: #aaa;
			padding: 8px;
			text-align: center;
			font-size: 20px;
			color: #405d9b;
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

	<!-- cover area -->
	<div id="" style="width: 800px;margin: auto;min-height: 400px;">

		<!-- below cover area -->
		<div style="display: flex;">

			<div id="friends_bar">
				
				<?php
					$image = "images/user_male.jpg";
					if($user_data['gender'] == 'Female')
					{
						$image = "images/user_female.jpg";
					}	

					if(file_exists($user_data['profile_image']))
					{
						$image = $image_class->get_thumb_profile($user_data['profile_image']);
					}
				?>

				<a href="<?=ROOT?>profile" style="text-decoration: none;"><img id="profile_pic" src="<?=ROOT . $image?>"><br>

					<?=$user_data['firstname']." ".$user_data['lastname']?>
				</a>

			</div>

			<!-- posts area -->
			<div style="min-height: 400px;flex: 2.5;padding: 20px;padding-right: 0px;">
				
				<div style="border: solid thin #aaa;padding: 10px;background-color: white;">
					
					<form method="post" enctype="multipart/form-data">
						<textarea name="post" placeholder="Whats in your mind"></textarea>
						<input type="file" name="file">
						<input type="submit" name="" id="post_button" value="Post"><br>
					</form>

				</div>

				<!-- posts -->
				<div id="post_bar">

				<?php

					$page_number = isset($_GET['page']) ? (int)$_GET['page'] : 1;
					$page_number = ($page_number < 1) ? 1 : $page_number;

					$limit = 10;
					$offset = ($page_number - 1) * $limit;

					$db = new Database;
					$user_class = new User;
					$followers = $user_class->get_following($_SESSION['mybook_userid'], "user");

					$follower_ids = false;
					if(is_array($followers)){
						$follower_ids = array_column($followers, "userid");
						$follower_ids = implode("','", $follower_ids);
					}

					$myuserid = $_SESSION['mybook_userid'];
					$sql = "select * from posts where parent = 0 && owner = 0 && (userid = '$myuserid' || userid in('".$follower_ids."')) order by id desc limit $limit offset $offset	";
					$posts = $db->read($sql);

					if ($posts) {
						foreach ($posts as $ROW) {
							$user = new User;
							$ROW_USER = $user->get_user($ROW['userid']);

							include("post.php");
						}
					}

					// get current link
					$pg = pagination_link();
				?>

				<a href="<?=$pg['next_page'];?>">
					<input type="button" name="" id="post_button" value="Next" style="float: right;">
				</a>

				<a href="<?=$pg['prev_page'];?>">
					<input type="button" name="" id="post_button" value="Previous" style="float: left;width: auto;">
				</a>

				</div>

			</div>

		</div>

	</div>

</body>
</html>