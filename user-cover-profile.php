<?php


	$sqlFolC=$conn->prepare("select * from users where username=? ");
	$sqlFolC->execute(array($_GET['username']));
	$rowC=$sqlFolC->fetch();




 	

?>
<style >
	.page-area{background: url('<?php if(empty($rowC['cover_img'])){ ?> img/cover.png <?php } else{ ?> upload/cover/<?= $rowC['cover_img'];?> <?php } ?>') no-repeat top center; background-size:cover;}
	.detailsul{ padding: 0; margin:0; list-style: none; }
	.detailsul li{ border-bottom:1px solid #fff; padding: 10px 0; color:#fff; }
	.pull-right{float: right}
	.wrapper{margin-top: 70px;margin-bottom: 70px;}
	.coverphoto{ height: 400px }
</style>

<!-- Start Bottom Header -->
        <div class="page-area coverphoto">
            <!--<div class="breadcumb-overlay"></div> -->
            
        </div>
        <!-- END Header -->

<!--Team Start-->
