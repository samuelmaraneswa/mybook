<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">

<div style="padding: 20px;">
	<?php if(group_access($_SESSION['mybook_userid'],$group_data,'member')):?>
		<?php

			$db = new Database;
			$query = "select image,postid from posts where has_image = 1 && userid = $group_data[userid] order by id desc limit 30";
			$images = $db->read($query);

			$image_class = new Image;
			if(is_array($images)){

				foreach ($images as $image_row) {
					
					echo "<a href='".ROOT."single_post/$image_row[postid]'>";
					echo "<img src='" . ROOT . $image_class->get_thumb_post($image_row['image']) ."' style='width:150px;margin:10px;'>";
					echo "</a>";
				}
			}else{

				echo "No images were found!";
			}
		?>
	<?php else:?>
		<div style="background-color: grey;color: white;padding: 1em;text-align: center;margin: 1em;">
			You do not have access to this section!
		</div>
	<?php endif;?>
</div>

</div>