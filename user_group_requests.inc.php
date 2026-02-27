<div id="friends" style="display: inline-block; width: 200px;background-color: #eee;margin: 2px;">
	<?php
		$image_class = new Image;
		$image = "images/user_male.jpg";
		if($FRIEND_ROW['gender'] == "Female")
		{
			$image = "images/user_female.jpg";
		}

		if(file_exists($FRIEND_ROW['profile_image']))
		{
			$image = $image_class->get_thumb_profile($FRIEND_ROW['profile_image']);
		}
	?>

	<a href="<?=ROOT?>profile/<?=$FRIEND_ROW['userid']?>">
		<img id="friends_img" src="<?=ROOT.$image?>"><br>
		<?=$FRIEND_ROW['firstname']." ".$FRIEND_ROW['lastname']?>
		<br>
		<?php
			$time = new Time;
			$online = "Last seen:<br> Unknown";
			if($FRIEND_ROW['online'] > 0){
				$online = $FRIEND_ROW['online'];

				$current_time = time();
				$threshold = 20; //2 minutes

				if(($current_time - $online) < $threshold){
					$online = "<span style='color:green'>Online</span>";
				}else{
					$online = "Last seen:<br> " . $time->get_time(date("Y-m-d H:i:s",$online));
				}
			}

			$invited = isset($URL[2]) && $URL[2] == 'invited' ? true : false;
		?>
		<span style="color: grey;font-size: 11px;font-weight: normal;"><?=$online;?></span>
		<br style="clear:both;">

		<?php
			if($invited && isset($INVITER_ROW)){

				echo "You were invited by " . $INVITER_ROW['firstname'] . " " . $INVITER_ROW['lastname'] . "<br><br>";
			}
		?>

		<a href="<?=ROOT?>group_request_accept/<?=$group_data['userid']?>/<?=$FRIEND_ROW['userid']?>/decline">
			<input id="post_button" type="submit" value="Decline" style="width: auto;margin-right: 10px;background-color: red;">
		</a>

		<a href="<?=ROOT?>group_request_accept/<?=$group_data['userid']?>/<?=$FRIEND_ROW['userid']?>/accept">
			<input id="post_button" type="submit" value="Accept" style="width: auto;margin-right: 10px;background-color: #1b9186;">
		</a>

	</a>
</div>