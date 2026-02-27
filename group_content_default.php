<div style="display: flex;">

	<!-- friends area -->
	<div style="min-height: 400px;flex: 1;">

		<div id="friends_bar">
			Members <br>

			<?php if(group_access($_SESSION['mybook_userid'],$group_data,'member')):?>
				<?php
					$image_class = new Image;
					$user_class = new User;

					$members = $group->get_members($group_data['userid'], 4);

					if(is_array($members)){

						foreach ($members as $member) {
							
							$FRIEND_ROW = $user_class->get_user($member['userid']);
							include("user_group_member.inc.php");	
						}
					}else{

						echo "This group has no members!";
					}
				?>
			<?php endif;?>

		</div>

	</div>

	<!-- posts area -->
	<div style="min-height: 400px;flex: 2.5;padding: 20px;padding-right: 0px;">
		
		<?php if(!($group_data['group_type'] == 'public' && !group_access($_SESSION['mybook_userid'],$group_data,'member'))):?>
			<div style="border: solid thin #aaa;padding: 10px;background-color: white;">	
				<form method="post" enctype="multipart/form-data">
					<textarea name="post" placeholder="Whats in your mind"></textarea>
					<input type="file" name="file">
					<input type="submit" name="" id="post_button" value="Post"><br>
				</form>
			</div>
		<?php endif;?>

		<!-- posts -->
		<div id="post_bar">

			<?php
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