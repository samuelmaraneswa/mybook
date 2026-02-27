<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">

<div style="padding: 20px;max-width: 350px;margin: auto;">

	<form method="post" enctype="multipart/form-data">
		<?php

			$setting_class = new Settings;
			$settings = $setting_class->get_settings($_SESSION['mybook_userid']);

			if(is_array($settings)){
				echo "<input type='text' id='textbox' value='".htmlspecialchars($settings['firstname'])."' name='firstname'>";
				echo "<input type='text' id='textbox' value='".htmlspecialchars($settings['lastname'])."' name='lastname'>";

				echo "<select type='email' id='textbox' value='' name='gender' style='height:30px;width:360px'>
						<option>$settings[gender]</option>
						<option>Male</option>
						<option>Female</option>
					  </select>";

				echo "<input type='email' id='textbox' value='".htmlspecialchars($settings['email'])."' name='email'>";
				echo "<input type='text' id='textbox' value='".htmlspecialchars($settings['password'])."' name='password' placeholder='Enter new password'>";
				echo "<input type='text' id='textbox' value='".htmlspecialchars($settings['password'])."' name='password2' placeholder='Retype new password'>";

				echo "About me:<br>
						<textarea id='textbox' name='about' style='height:200px'>".htmlspecialchars($settings['about'])."</textarea>
					 ";

				echo "<input type='submit' name='' id='post_button' value='Save'><br>";
			}
		?>
	</form>

</div>

</div>