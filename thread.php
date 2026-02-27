<style type="text/css">
	a{
		text-decoration: none;
	}
</style>

<?php

	$color = "#eee";
	if(check_seen_thread($MESSAGE['msgid']) > 0){
		$color = "#FFCCCB";
	}
?>

<div id="message_thread" style="background-color: <?=$color?>;position: relative;">
	<div>
		<?php
			// $image = "images/user_male.jpg";
			if(isset($ROW_USER['profile_image']) && file_exists($ROW_USER['profile_image'])){
				$image = $image_class->get_thumb_profile($ROW_USER['profile_image']);
			}else{

				if($ROW_USER['gender'] == "Female")
				{
					$image = "images/user_female.jpg";
				}else{
					$image = "images/user_male.jpg";
				}

			}

			
		?>
		<a href="<?=ROOT?>profile"><img src="<?=ROOT.$image?>" style="width: 75px;margin-right: 4px;border-radius: 50%;"></a>
	</div>

	<div style="width: 100%;">
		<div style="font-weight: bold;color: #405d9b;width: 100%;">
			<?php
				echo "<a href='".ROOT."profile/$MESSAGE[msgid]'>". htmlspecialchars($ROW_USER['firstname']). " ".htmlspecialchars($ROW_USER['lastname'])."</a>";

				
			?>
		</div>
		
		<?php echo check_tags($MESSAGE['message']);?><br><br>
		
		<?php
			if(file_exists($MESSAGE['file']))
			{
				$post_image = $image_class->get_thumb_post($MESSAGE['file']);
				echo "<img src='".ROOT."$post_image' style='width:50px;'>";
			}
		?>
		<br>
		<span style="color: #999;">
		<?php
			$time = new Time;
			echo $time->get_time($MESSAGE['date']);
		?>
		</span>

	</div>

	<a href="<?=ROOT?>messages/read/<?=$myid?>">
		<div style="cursor: pointer; background-color: #78d9d0;height: 90%;width: 50px;position: absolute;right: 10px;top: 4px;border-top-right-radius: 50%;border-bottom-right-radius: 50%;">
			<svg fill="white" style="position: absolute;left: 50%;top: 50%;transform: translate(-50%,-50%);width: 40px;" clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="m10.211 7.155c-.141-.108-.3-.157-.456-.157-.389 0-.755.306-.755.749v8.501c0 .445.367.75.755.75.157 0 .316-.05.457-.159 1.554-1.203 4.199-3.252 5.498-4.258.184-.142.29-.36.29-.592 0-.23-.107-.449-.291-.591-1.299-1.002-3.945-3.044-5.498-4.243z"/></svg>
		</div>
	</a>
	
</div>