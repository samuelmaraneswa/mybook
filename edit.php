<?php
	include("classes/autoload.php");

	$login = new Login;
	$user_data = $login->check_login($_SESSION['mybook_userid']);
	$USER = $user_data;
	
	$Post = new Post;

	$error = "";
	if(isset($URL[1]))
	{
		$ROW = $Post->get_one_post($URL[1]);

		if(!$ROW)
		{
			$error = "No such post was found!";
		}else{
			if($ROW['userid'] != $_SESSION['mybook_userid'])
			{
				$error = "Access denied!";
			}
		}
	}else{
		$error = "No such post was found!";
	}
	
	if(isset($_SERVER['HTTP_REFERER']) && !strstr($_SERVER['HTTP_REFERER'], "/edit/"))
	{
		$_SESSION['return_to'] = $_SERVER['HTTP_REFERER'];
	}

	// if something was posted
	if($_SERVER['REQUEST_METHOD'] == "POST")
	{
		$Post->edit_post($_POST,$_FILES);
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

								echo "Edit post?<br><br>";

								echo '<textarea name="post" placeholder="Whats in your mind?">'.$ROW['post'].'</textarea>
									  <input type="file" name="file">';
								
								echo "<input type='hidden' name='postid' value='$ROW[postid]'>";
								echo "<input type='submit' name='' id='post_button' value='Save'>";

								if(file_exists($ROW['image']))
								{
									$image_class = new Image;

									$ext = pathinfo($ROW['image'], PATHINFO_EXTENSION);
									$ext = strtolower($ext);

									if($ext == "jpeg" || $ext == "jpg"){

										$post_image = $image_class->get_thumb_post($ROW['image']);

										echo "<br><div style='text-align:center'><img src='$post_image' style='width:50%';></div>";
									}else if($ext == "mp4"){

										echo "<video controls style='width:80%'>

											<source src='".ROOT."$ROW[image]'>
										</video>";
									}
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