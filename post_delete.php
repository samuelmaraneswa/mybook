<div id="post">

	<div>
		<?php
			$image_class = new Image;
			// $image = "images/user_male.jpg";
			if(isset($ROW_USER['profile_image']) && file_exists($ROW_USER['profile_image'])){
				$image =$image_class->get_thumb_profile($ROW_USER['profile_image']);
			}else{
				
				if($ROW_USER['gender'] == "Female")
				{
					$image = "images/user_female.jpg";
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
				echo htmlspecialchars($ROW_USER['firstname']). " ".htmlspecialchars($ROW_USER['lastname']);

				if($ROW['is_profile_image'])
				{
					$pronoun = "his";
					if($ROW_USER['gender'] == "Female")
					{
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
					}
					echo "<span style='font-weight:normal;color:#aaa;'> Updated $pronoun cover image</span>";
				}
			?>
		</div>
		
		<?php echo htmlspecialchars($ROW['post']);?><br><br>
		
		<?php
			if(file_exists($ROW['image']))
			{
				$ext = pathinfo($ROW['image'], PATHINFO_EXTENSION);
				$ext = strtolower($ext);

				if($ext == "jpeg" || $ext == "jpg"){

					$post_image = $image_class->get_thumb_post($ROW['image']);

					echo "<img src='".ROOT."$post_image' style='width:100%';>";
				}else if($ext == "mp4"){

					echo "<video controls style='width:80%'>

						<source src='".ROOT."$ROW[image]'>
					</video>";
				}
			}
		?>

	</div>
	
</div>