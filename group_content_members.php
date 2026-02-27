<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">
	<div style="padding: 15px;">

		<?php if(group_access($_SESSION['mybook_userid'],$group_data,'member')):?>
			<?php
				$image_class = new Image;
				$user_class = new User;

				if(isset($_GET['remove_confirmed']) && (group_access($_SESSION['mybook_userid'],$group_data,'admin'))){

					$group->remove_member($group_data['userid'],$_GET['remove_confirmed']);

					echo "This user was successfully remove from the group!<br><br>";
					$FRIEND_ROW = $user_class->get_user($_GET['remove_confirmed']);
					include("user.php");

					echo '<br><br>
					<a href="'.ROOT.'group/'.$group_data['userid'].'/members">
						<input id="post_button" type="submit" value="Back" style="font-size: 11px; width: auto;margin-right: 10px;background-color: #1b9186;">
					</a>
					';

				}else if(isset($_GET['edit_access']) && (group_access($_SESSION['mybook_userid'],$group_data,'admin'))){

					if(isset($_POST['role']) && isset($_POST['userid'])){

						$group->edit_member_access($group_data['userid'],$_GET['edit_access'],$_POST['role']);
					}

					echo "<form method='post'>
						Change user access<br><br>
						<div style='background-color:red;color:white;padding:1em;text-align'>Warning! Giving users admin access</div>	
					";
					$FRIEND_ROW = $user_class->get_user($_GET['edit_access']);
					include("user.php");	

					$role = "Unknown";
					$role = $group->get_member_role($group_data['userid'],$_GET['edit_access']);

					echo '<br><br>
						<select name="role" style="padding:6px;width:120px">
							<option>'.$role.'</option>
							<option>member</option>
							<option>moderator</option>
							<option>admin</option>
						</select><br><br>
						<input type="hidden" name="userid" value="'.htmlspecialchars($_GET['edit_access']).'">

						<div style="width:150px;text-align:center;margin:auto">
							<input id="post_button" type="submit" value="Save" style="font-size: 11px; width: auto;margin-right: 10px;background-color: red;">
							
							<a href="'.ROOT.'group/'.$group_data['userid'].'/members">
								<input id="post_button" type="button" value="Cancel" style="font-size: 11px; width: auto;margin-right: 10px;background-color: #1b9186;">
							</a></div>

						</form>
					';
				}else if(isset($_GET['remove']) && (group_access($_SESSION['mybook_userid'],$group_data,'admin'))){

					echo "Are you sure you want to remove this user from the group?<br><br>";

					$FRIEND_ROW = $user_class->get_user($_GET['remove']);
					include("user.php");	

					echo '<div style="width:150px;text-align:center;margin:auto">
						<a href="'.ROOT.'group/'.$group_data['userid'].'/members?remove_confirmed='.$FRIEND_ROW['userid'].'">
							<input id="post_button" type="submit" value="Remove" style="font-size: 11px; width: auto;margin-right: 10px;background-color: red;">
						</a>

						<a href="'.ROOT.'group/'.$group_data['userid'].'/members">
							<input id="post_button" type="submit" value="Cancel" style="font-size: 11px; width: auto;margin-right: 10px;background-color: #1b9186;">
						</a></div>
					';


				}else{

					$members = $group->get_members($group_data['userid']);

					if(is_array($members)){

						foreach ($members as $member) {
							
							$FRIEND_ROW = $user_class->get_user($member['userid']);
							include("user_group_member.inc.php");	
						}
					}else{

						echo "This group has no members!";
					}
				}
			?>
		<?php else:?>
			<div style="background-color: grey;color: white;padding: 1em;text-align: center;margin: 1em;">
				You do not have access to this section!
			</div>
		<?php endif;?>
	</div>

</div>