<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">
	<div style="padding: 15px;">

		<?php if(group_access($_SESSION['mybook_userid'],$group_data,'moderator')):?>
			<?php
				$image_class = new Image;
				$user_class = new User;

				$requests = $group->get_requests($group_data['userid']);

				if(is_array($requests)){

					foreach ($requests as $request) {
						
						$FRIEND_ROW = $user_class->get_user($request['userid']);
						include("user_group_requests.inc.php");	
					}
				}else{

					echo "No requests were found!";
				}
			?>
		<?php else:?>
			<div style="background-color: grey;color: white;padding: 1em;text-align: center;margin: 1em;">
				You do not have access to this section!
			</div>
		<?php endif;?>
	</div>

</div>