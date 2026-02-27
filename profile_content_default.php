<div style="display: flex;">

	<!-- friends area -->
	<div style="min-height: 400px;flex: 1;">

		<div id="friends_bar">
			Following <br>

			<?php
			if ($friends) {
				foreach ($friends as $friend) {

					$FRIEND_ROW = $user->get_user($friend['userid']);
					include("user.php");
				}
			}
			?>

		</div>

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