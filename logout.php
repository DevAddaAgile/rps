<?php include('config/config.php');


unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

 // setcookie("user_id","", time()-3600);

session_destroy();
print ('<script>window.location.href="index.php"</script>');

?>