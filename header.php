<?php

	$login = new Login;
	$_SESSION['mybook_userid'] = isset($_SESSION['mybook_userid']) ? $_SESSION['mybook_userid'] : 0;
	$user_data = $login->check_login($_SESSION['mybook_userid'],false);

	$USER = $user_data;

	if(isset($URL[1]) && is_numeric($URL[1]))
	{
		$profile = new Profile;
		$profile_data = $profile->get_profile($URL[1]);

		if(is_array($profile_data)){
			$user_data = $profile_data[0];
		}
	} 

	$corner_image = "images/user_male.jpg";
	if(isset($USER)){

		if(file_exists($USER['profile_image']))
		{
			$image_class = new Image;
			$corner_image = $image_class->get_thumb_profile($USER['profile_image']);
		}else{
			if($USER['gender'] == 'Female')
			{
				$corner_image = "images/user_female.jpg";
			}
		}
	}
?>

<div id="blue_bar">
	<form method="get" action="<?=ROOT?>search">
		<div style="width: 800px;margin: auto;font-size: 30px;">

			<a href="<?=ROOT?>home" style="color: white;text-decoration: none;">Mybook</a>

			&nbsp &nbsp <input type="text" id="search_box" name="find" placeholder="Search for people">

			<?php if(isset($USER)):?>
				<a href="<?=ROOT?>profile">
					<img src="<?=ROOT.$corner_image?>" style="width: 50px;float: right;">
				</a>

				<a href="<?=ROOT?>logout"> 
					<span style="font-size: 11px;float: right;margin: 10px;color: white;">Logout</span>
				</a>

				<a href="<?=ROOT?>notifications"> 
					<span style="display: inline-block;position: relative;">
						<img src="<?=ROOT?>images/notif.svg" style="width: 20px;float: right;margin-top: 10px;">

						<?php
							$notif = check_notifications();
						?>

						<?php if($notif > 0):?>
							<div style="background-color: red;color: white;position: absolute; right: -7px;margin-top: 2.5px; width: 8px;height: 8px;border-radius: 50%;padding: 4px;text-align: center; font-size: 10px;"><?=$notif?></div>
						<?php endif?>
						
					</span>
				</a>

				<a href="<?=ROOT?>messages"> 
					<span style="display: inline-block;position: relative;margin-left: 8px;">
						<svg fill="yellow" style="width: 20px;float: right;margin-top: 6px;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 12.713l-11.985-9.713h23.971l-11.986 9.713zm-5.425-1.822l-6.575-5.329v12.501l6.575-7.172zm10.85 0l6.575 7.172v-12.501l-6.575 5.329zm-1.557 1.261l-3.868 3.135-3.868-3.135-8.11 8.848h23.956l-8.11-8.848z"/></svg>

						<?php
							$notif = check_messages();
						?>

						<?php if($notif > 0):?>
							<div style="background-color: red;color: white;position: absolute; right: -7px;margin-top: 2.5px; width: 8px;height: 8px;border-radius: 50%;padding: 4px;text-align: center; font-size: 10px;"><?=$notif?></div>
						<?php endif?>
						
					</span>
				</a>

			<?php else:?>
				<a href="<?=ROOT?>login"> 
					<span style="font-size: 13px;float: right;margin: 10px;color: white;">Login</span>
				</a>
			<?php endif?>
			
		</div>
	</form> 
</div>