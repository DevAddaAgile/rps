<?php include 'config/config.php'; 


$valid_formats = array("jpg", "png", "gif", "bmp","jpeg");
$maxsize=2097152;

		$name = $_FILES['profileUpload']['name'];
		$size = $_FILES['profileUpload']['size'];

		$exp=end(explode('.', $name));
        $getSize=getimagesize($_FILES['profileUpload']['tmp_name']);

       	if(!in_array($exp, $valid_formats) || $getSize==false){
            echo 'Upload a valid image';
        }
        elseif($size>$maxsize){
            echo 'Image size is too large';
        }
        else{
        	$newname=uniqid().'.'.$exp;
            $path='upload/user/'.$newname;
            move_uploaded_file($_FILES['profileUpload']['tmp_name'], $path);
            
            $update = $conn->prepare("UPDATE users SET image=? WHERE user_id=?");
            $update->execute(array($newname,$_SESSION['user_id']));
            echo $path;
        }


?>