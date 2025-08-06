<?php 


if(isset($_GET['id']))
{
	$sqlFolC=$conn->prepare("select * from users where user_id=? ");
	$sqlFolC->execute(array($_GET['id']));
	$rowC=$sqlFolC->fetch();
}

if(isset($_SESSION['user_id'])){
	$sqlFolC=$conn->prepare("select * from users where user_id=? ");
	$sqlFolC->execute(array($_SESSION['user_id']));
	$rowC=$sqlFolC->fetch();
	
 }

 	

?>
<style >
	.page-area{background: url('<?php if(empty($rowC['cover_img'])){ ?> img/cover.png <?php } else{ ?> upload/cover/<?= $rowC['cover_img'];?> <?php } ?>') no-repeat top center; background-size:cover;}
	.detailsul{ padding: 0; margin:0; list-style: none; }
	.detailsul li{ border-bottom:1px solid #fff; padding: 10px 0; color:#fff; }
	.pull-right{float: right}
	.wrapper{margin-top: 70px;margin-bottom: 70px;}
	.coverphoto{ height: 400px }
	.coverUpload input{position: absolute; top: 354px;left: 30px; opacity: 0; z-index: 1;cursor: pointer;}
	.coverUpload p{position: absolute;top: 350px;left: 22px; background: transparent; border: 1px solid ; padding: 7px 30px; border-radius: 20px;}
	@media(max-width: 767px){
		.mb-cover{display: none;}
		.coverUpload p{background: none; position: relative; top: 325px;left: 17px; display: inline;}
		.coverUpload input{position: relative;top: 350px;left: -32px;display: inline;width: 154px;}
	}

</style>

<!-- Start Bottom Header -->
        <div class="page-area coverphoto">
            <!--<div class="breadcumb-overlay"></div> -->
            <div class="coverUpload">
            	<form id="coverForm" method="post" enctype="multipart/form-data">
            		<input type="file" name="uploadCover" id="uploadCover"/>
            	</form>
            	<p><i class="fa fa-camera"></i><span class="mb-cover"> Change Cover</span></p>
            </div>
        </div>
        <!-- END Header -->

<!--Team Start-->
