<?php
/**
 * User
 */
class User 
{
	
	public function get_data($id)
	{
		$query = "select * from users where userid = '$id' limit 1";
		$db = new Database;
		$result = $db->read($query);

		if($result)
		{
			$row = $result[0];
			return $row;
		}else{
			return false;
		}
	}

	public function get_user($id)
	{
		$query = "select * from users where userid = '$id' limit 1";
		$db = new Database;
		$result = $db->read($query);

		if($result){
			return $result[0];
		}else{
			return false;
		}
	}

	public function get_friends($id)
	{
		$query = "select * from users where userid != '$id'";
		$db = new Database;
		$result = $db->read($query);

		if($result){
			return $result;
		}else{
			return false;
		}
	}

	public function get_following($id, $type)
	{
		$db = new Database;

		if(is_numeric($id))
		{
			// get following details
			$sql = "select following from likes where type = '$type' && contentid = '$id' limit 1";
			$result = $db->read($sql);

			if(is_array($result))
			{
				$following = json_decode($result[0]['following'],true);
				return $following;
			}
		}

		return false;
	}

	public function follow_user($id,$type,$facebook_userid)
	{	
		$db = new Database;

		// save following details
		$sql = "select following from likes where type = '$type' && contentid = '$facebook_userid' limit 1";
		$result = $db->read($sql);
		
		if(is_array($result) && !empty($result[0]['following']))
		{
			$likes = json_decode($result[0]['following'],true);

			$user_ids = array_column($likes, "userid");

			if(!in_array($id, $user_ids))
			{
				$arr['userid'] = $id;
				$arr['date'] = date("Y-m-d H:i:s");

				$likes[] = $arr;

				$likes_string = json_encode($likes);
				$sql = "update likes set following = '$likes_string' where type = '$type' && contentid = '$facebook_userid' limit 1";
				$db->save($sql);

				$user = new User;
				$single_user = $user->get_user($id);

				// add notification
				add_notification($_SESSION['mybook_userid'], "follow", $single_user);

			}else{
				$key = array_search($id, $user_ids);
				unset($likes[$key]);
				
				$likes = array_values($likes);	 
				
				$likes_string = json_encode($likes);
				$sql = "update likes set following = '$likes_string' where type = '$type' && contentid = '$facebook_userid' limit 1";
				$db->save($sql);
			}

		}else{
			$arr['userid'] = $id;
			$arr['date'] = date("Y-m-d H:i:s");
			$arr2[] = $arr;

			$following = json_encode($arr2);
			$sql = "update likes set following = '$following' where type = '$type' && contentid = '$facebook_userid' limit 1";
			$db->save($sql);

			$user = new User;
			$single_user = $user->get_user($id);

			// add notification
			add_notification($_SESSION['mybook_userid'], "follow", $single_user);
		}
	}
}