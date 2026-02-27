<div style="min-height: 400px;width: 100%;background-color: white;text-align: center;">

<div style="padding: 20px;max-width: 350px;margin: auto;">

	<form method="post" enctype="multipart/form-data">
		<?php

			$setting_class = new Settings;
			$settings = $setting_class->get_settings($group_data['userid']);

			if(is_array($settings)){
				echo "<input type='text' id='textbox' value='".htmlspecialchars($settings['firstname'])."' name='firstname'>";

				echo "<select type='email' id='textbox' value='' name='group_type' style='height:30px;width:360px'>
						<option>$settings[group_type]</option>
						<option>Public</option>
						<option>Private</option>
					  </select>";

				echo "About the Group:<br>
						<textarea id='textbox' name='about' style='height:200px'>".htmlspecialchars($settings['about'])."</textarea>
					 ";

				echo "<input type='submit' name='' id='post_button' value='Save'><br>";
			}
		?>
	</form>

</div>

</div>