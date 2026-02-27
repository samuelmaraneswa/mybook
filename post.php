<style type="text/css">
	a{
		text-decoration: none;
	}
</style>

<div id="post">
	<div>
		<?php
			$image = "";
			$image_class = new Image;
			
			if(isset($ROW_USER['profile_image']) && file_exists($ROW_USER['profile_image'])){
				$image = $image_class->get_thumb_profile($ROW_USER['profile_image']);

			}else if($ROW_USER['type'] == 'group' && file_exists($ROW_USER['cover_image'])){
				$image = $image_class->get_thumb_profile($ROW_USER['cover_image']);

			}else{

				if($ROW_USER['gender'] == "Female")
				{
					$image = "images/user_female.jpg";
				}else if($ROW_USER['type'] == "group")
				{
					$image = $image_class->get_thumb_profile("images/mountain.jpg");
				}else{
					$image = "images/user_male.jpg";
				}
			}

		?>

		<img src="<?=ROOT.$image?>" style="width: 75px;margin-right: 4px;border-radius: 50%;">
 
	</div>

	<div style="width: 100%;">
		<div style="font-weight: bold;color: #405d9b;width: 100%;">
			<?php
				echo "<a href='".ROOT."profile/$ROW[userid]'>". htmlspecialchars($ROW_USER['firstname']). " ".htmlspecialchars($ROW_USER['lastname'])."</a>";

				if($ROW['is_profile_image'])
				{
					$pronoun = "his";

					if($ROW_USER['gender'] == "Female"){
						$pronoun = "her";
					}

					echo "<span style='font-weight:normal;color:#aaa;'> Updated $pronoun profile image</span>";
				}

				if($ROW['is_cover_image'])
				{
					$pronoun = "his";
					if($ROW_USER['gender'] == "Female")
					{
						$pronoun = "her";

					}else if($ROW_USER['type'] == "group"){
						
						$pronoun = "group";
					}

					echo "<span style='font-weight:normal;color:#aaa;'> Updated $pronoun cover image</span>";
				}
			?>
		</div>
		
		<?=check_tags($ROW['post']);?>
		<br><br>
		
		<?php
			if(file_exists($ROW['image']))
			{
				$ext = pathinfo($ROW['image'], PATHINFO_EXTENSION);
				$ext = strtolower($ext);

				if($ext == "jpeg" || $ext == "jpg"){

					$post_image = $image_class->get_thumb_post($ROW['image']);

					echo '<a href="'.ROOT.'single_post/' . $ROW['postid'] .'">';
					echo "<img src='".ROOT."$post_image' style='width:100%';>";
					echo "</a>";
				}else if($ext == "mp4"){

					echo "<video controls style='width:80%'>

						<source src='".ROOT."$ROW[image]'>
					</video>";
				}
			}

		?>
		
		<br><br>

		<?php
			$likes = "";
			$likes = ($ROW['likes'] > 0) ? "(" . $ROW['likes'] .")" : "";
		?>
		<a onclick="like_post(event)" href="<?=ROOT?>like/post/<?=$ROW['postid']?>">Like<?=$likes?></a> . 

		<?php
			$comments = "";
			if($ROW['comments'] > 0){

				$comments = "(".$ROW['comments'].")";
			} 
		?>

		<a href="<?=ROOT?>single_post/<?=$ROW['postid']?>">Comment<?=$comments?></a> . 

		<span style="color: #999;">
			<?php $time = new Time;?>
			<?=$time->get_time($ROW['date'])?>
		</span>

		<?php

			$ext = pathinfo($ROW['image'], PATHINFO_EXTENSION);
			$ext = strtolower($ext);
			
			if($ROW['has_image'] && ($ext == "jpeg" || $ext == "jpg")){

				echo "<a href='".ROOT."image_view/$ROW[postid]' style=text-decoration:none>";
				echo ". View Full Image .";
				echo "</a>";
			}
		?>

		<span style="color: #999;float: right;">
			<?php
				$post = new Post;
				if(i_own_content($ROW)){
					echo "
					<a href='".ROOT."edit/$ROW[postid]'>Edit</a> . 
					<a href='".ROOT."delete/$ROW[postid]'>Delete</a>";
				}
			?>
		</span>

		<?php
			$i_liked = false;

			if(isset($_SESSION['mybook_userid']))
			{
				$db = new Database;

				$sql = "select likes from likes where type = 'post' && contentid = '$ROW[postid]' limit 1";
				$result = $db->read($sql);

				if(is_array($result))
				{
					$likes = json_decode($result[0]['likes'],true);

					$user_ids = array_column($likes, "userid");

					if(in_array($_SESSION['mybook_userid'], $user_ids))
					{
						$i_liked = true;
					}
				} 
			}
			
			echo "<a id='info_$ROW[postid]' href='".ROOT."likes/post/$ROW[postid]'>";

			if($ROW['likes'] > 0)
			{

				if($ROW['likes'] == 1)
				{
					if($i_liked)
					{
						echo "<br>" . "<div style='text-align:left'>You like this post</div>";
					}else{
						echo "<br>" . "<div style='text-align:left'>One person like this post</div>";
					}
				}else{
					$text = "others";
					if($i_liked)
					{
						if(($ROW['likes'] - 1) == 1)
						{
							$text = "other";
							echo "<br>" . "<div style='text-align:left'>You and " . ($ROW['likes'] - 1) . " $text people liked this post</div>";
						}else{
							$text = "other";
							echo "<br>" . "<div style='text-align:left'>You and " . ($ROW['likes'] - 1) . " $text people liked this post</div>";
						}
					}else{
						echo "<br>" . "<div style='text-align:left'>" . $ROW['likes'] . " other people liked this post</div>";
					}
				}
			}
			
			echo "</a>";
		?>
	</div>
	
</div>

<script type="text/javascript">
	function ajax_send(data,element){

		var ajax = new XMLHttpRequest();

		ajax.addEventListener('readystatechange', function (){
			if(ajax.readyState == 4 && ajax.status == 200){
				response(ajax.responseText,element);
			}
		});

		data = JSON.stringify(data);

		ajax.open("post","<?=ROOT?>ajax.php",true);
		ajax.send(data);
	}

	function response(result,element){

		if(result != ""){
 
			var obj = JSON.parse(result);

			if(typeof obj.action != 'undefined'){

				if(obj.action == 'like_post'){
					var likes = "";

					if(typeof obj.likes != 'undefined'){
						likes = (parseInt(obj.likes) > 0) ? "Like(" + obj.likes + ")" : "Like";
						element.innerHTML = likes;
					}

					if(typeof obj.info != 'undefined'){
						var info_element = document.getElementById(obj.id);
						info_element.innerHTML = obj.info;
					}
				}
			}
		}
	}

	function like_post(e){

		e.preventDefault();
		var link = e.target.href;

		var data = {};
		data.link = link;
		data.action = "like_post";
		ajax_send(data,e.target);
	}

</script>