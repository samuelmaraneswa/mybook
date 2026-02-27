<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">

	<div style="padding: 15px;">
		<?php if(group_access($_SESSION['mybook_userid'],$group_data,'member')):?>
			<?php

				$image_class = new Image;
				$user_class = new User;

				$followers = $group->get_invites($group_data['userid'],$USER['userid'], "user");

				if(is_array($followers)){

					foreach ($followers as $follower) {
						
						$FRIEND_ROW = $user_class->get_user($follower['userid']);
						include("user_group_invite.inc.php");	
					}
				}else{

					echo "No friends to inviting!";
				} 
			?>
		<?php else:?>
			<div style="background-color: grey;color: white;padding: 1em;text-align: center;margin: 1em;">
				You must be a member to invite others!
			</div>
		<?php endif;?>
	</div>

</div>