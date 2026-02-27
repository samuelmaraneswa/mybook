<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">

	<div style="padding: 15px;">
		<?php

			$image_class = new Image;
			$post_class = new Post;
			$user_class = new User;

			$invites = $group->get_invited($group_data['userid']);

			if(is_array($invites)){

				foreach ($invites as $invite) {
					
					$INVITER_ROW = $user_class->get_user($invite['inviter']);
					$FRIEND_ROW = $user_class->get_user($invite['userid']);
					include("user_group_requests.inc.php");	
				}
			}else{

				echo "No invitations were found!";
			}
		?>
	</div>

</div>