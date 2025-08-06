<?php include 'config/config.php'; 


$valid_formats = array("jpg", "png", "gif", "bmp","jpeg");
$maxsize=5242880;

		$name = $_FILES['uploadCover']['name'];
		$size = $_FILES['uploadCover']['size'];

		$exp=end(explode('.', $name));
        $getSize=getimagesize($_FILES['uploadCover']['tmp_name']);

       	if(!in_array($exp, $valid_formats) || $getSize==false){
            echo 'Upload a valid image';
        }
        elseif($size>$maxsize){
            echo 'Image size is too large';
        }
        else{
        	$newname=uniqid().'.'.$exp;
            $path='upload/cover/'.$newname;
            move_uploaded_file($_FILES['uploadCover']['tmp_name'], $path);
            
            $update = $conn->prepare("UPDATE users SET cover_img=? WHERE user_id=?");
            $update->execute(array($newname,$_SESSION['user_id']));
            
        }


?>