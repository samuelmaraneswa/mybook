<div id="friends" style="display: inline-block; width: 200px;background-color: #eee;margin: 2px;">
	<?php
		$image_class = new Image;
		$image = $image_class->get_thumb_profile("images/mountain.jpg");

		if(file_exists($FRIEND_ROW['cover_image']))
		{
			$image = $image_class->get_thumb_profile($FRIEND_ROW['cover_image']);
		}
	?>

	<a href="<?=ROOT?>group/<?=$FRIEND_ROW['userid']?>">
		<img id="friends_img" src="<?=ROOT.$image?>"><br>
		<?=$FRIEND_ROW['firstname']?>
		<br><br>		
		<?=$FRIEND_ROW['group_type']?>
	</a>
</div>