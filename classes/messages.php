<?php
/**
 * Messages
 */
class Messages 
{
	private $error = "";

	public function send($data, $files, $receiver)
	{

		if(!empty($data['message']) || !empty($files['file']['name']))
		{
			$myimage = "";
			$has_image = 0;

			if(!empty($files['file']['name']))
			{
				$userid = $_SESSION['mybook_userid'];
				$folder = "uploads/" . $userid . "/";

				// create folder
				if(!file_exists($folder))
				{
					mkdir($folder,0777,true);
					file_put_contents($folder . "index.php", "");
				}

				$allowed[] = "image/jpeg";
				$allowed[] = "application/pdf";
			
				if(in_array($files['file']['type'], $allowed)){

					$image_class = new Image;

					$myimage = $folder . $image_class->generate_filename(15) . ".jpg";
					move_uploaded_file($files['file']['tmp_name'], $myimage);

					$image_class->resize_image($myimage,$myimage,1500,1500);

					$has_image = 1;
				}else{
					$this->error .= "The selected image is not the valid type. Only jpeg allowed!<br>";
				}
			}

			$message = "";
			if(isset($data['message'])){
				$message = esc($data['message']);
			}

			// add tagged users
			$tags = array();
			$tags = get_tags($message);
			$tags = json_encode($tags);

			if(trim($message) == "" && $has_image == 0){
				$this->error .= "Please type something to send!<br>";
			}

			if($this->error == ""){
				
				$msgid = $this->create_msgid(60);
				$sender = esc($_SESSION['mybook_userid']);
				$receiver = esc($receiver);

				// check if thread exists
				$db = new Database;
				$query = "select * from messages where (sender = '$sender' && receiver = '$receiver') || (receiver = '$sender' && sender = '$receiver') limit 1";
				$data = $db->read($query);

				if(is_array($data)){
					$msgid = $data[0]['msgid'];
				}
				
				$file = esc($myimage);

				$query = "insert into messages (sender,msgid,receiver,message,file,tags) values ('$sender','$msgid','$receiver','$message','$file','$tags')";
				$db->save($query);

				// notify those that were tagged
				// tag($msgid);
			}
		}else{

			$this->error .= "Please type something to send!<br>";
		}
	
		return $this->error;
	}

	public function read($userid){

		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);
		$userid = esc($userid);

		$query = "select * from messages where ((sender = '$me' && receiver = '$userid') && deleted_sender = 0) || ((receiver = '$me' && sender = '$userid') && deleted_receiver = 0) order by id desc limit 20";
		$data = $db->read($query);

		if(is_array($data)){

			// set seen to 1
			$msgid = $data[0]['msgid'];
			$query = "update messages set seen = 1 where receiver = '$me' && msgid = '$msgid'";	
			$db->save($query);

			sort($data);
		}

		return $data;
	}

	public function read_threads(){

		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);

		// $query = "select * from messages where (sender = '$me' || receiver = '$me') group by msgid order by id desc limit 20";
		$query = "SELECT t1.* FROM messages t1 JOIN (SELECT id,msgid,MAX(date) mydate FROM `messages` where ((sender = '$me' && deleted_sender = 0) || (receiver = '$me' && deleted_receiver = 0)) GROUP by msgid) t2 on t1.msgid = t2.msgid and t2.mydate = t1.date GROUP by id;";
		$data = $db->read($query);

		if(is_array($data)){
			sort($data);
		}

		return $data;
	}

	public function read_one_thread($msgid){

		$msgid = esc($msgid);
		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);

		$query = "SELECT t1.* FROM messages t1 JOIN (SELECT id,msgid,MAX(date) mydate FROM `messages` where (((sender = '$me' || receiver = '$me') && (deleted_sender = 0 && deleted_receiver = 0)) && msgid = '$msgid') GROUP by msgid) t2 on t1.msgid = t2.msgid and t2.mydate = t1.date GROUP by id;";
		$data = $db->read($query);

		if(is_array($data)){
			return $data[0];
		}

		return false;
	}
	
	public function read_one($id){

		$id = (int)$id;
		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);

		$query = "select * from messages where (sender = '$me' || receiver = '$me') && id = '$id' limit 1";
		$data = $db->read($query);

		if(is_array($data)){
			return $data[0];
		}

		return false;
	}

	public function delete_one($id){

		$id = (int)$id;
		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);

		$query = "select * from messages where (sender = '$me' || receiver = '$me') && id = '$id' limit 1";
		$data = $db->read($query);

		if(is_array($data)){
			
			$data = $data[0];
			if($data['sender'] == $me){
				$query = "update messages set deleted_sender = 1 where id = '$id' limit 1";
			}else{
				$query = "update messages set deleted_receiver = 1 where id = '$id' limit 1";
			}

			$db->save($query);
		}

		return false;
	}

	public function delete_one_thread($msgid){

		$id = esc($msgid);
		$db = new Database;
		$me = esc($_SESSION['mybook_userid']);

		$query = "select * from messages where (sender = '$me' || receiver = '$me') && msgid = '$id'";
		$data = $db->read($query);

		if(is_array($data)){
			
			foreach ($data as $row) {

				$myid = $row['id'];
				if($row['sender'] == $me){
					$query = "update messages set deleted_sender = 1 where id = '$myid' limit 1";
				}else{
					$query = "update messages set deleted_receiver = 1 where id = '$myid' limit 1";
				}

				$db->save($query);
			}
		}

		return false;
	}

	private function create_msgid($length){

		$array = array(0,1,2,3,4,5,6,7,8,9,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','p','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','P','W','X','Y','Z','-','_');
		$text = "";

		$length = rand(4, $length);
		for ($i=0; $i < $length; $i++) { 
			$rand = rand(0,63);
			$text .= $array[$rand];
		}

		return $text; 
	}
}