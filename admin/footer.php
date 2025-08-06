<footer class="main-footer">
        
        <strong>Copyright &copy;<?php echo date('Y');?></a>.</strong> All rights reserved.
      </footer>

      <!-- Control Sidebar -->
      <!-- /.control-sidebar -->
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->

    <!-- jQuery 2.1.4 -->
    
    <!-- FastClick -->
        
   <!-- <script src="plugins/fastclick/fastclick.min.js"></script> -->
    <!-- AdminLTE App -->

    <script src="dist/js/app.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="dist/js/demo.js"></script>


<!--<script>

function checkform()
{


$('.sucmsg').html('');
var fname=$('#fname').val();
var lname=$('#lname').val();
var email=$('#email').val();
var phone=$('#phone').val();
var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;



if(fname.trim()=='')
{
	$('.errmsg').html("* Please enter first name");
	return false;
}
else if(lname.trim()==''){
$('.errmsg').html("* Please enter last name");
return false;
}
else if(email==''){
$('.errmsg').html("* Please enter email");
return false;
}
else if((!filter.test(email) ){

$('.errmsg').html("* Please enter valid email");
return false;

}
else if(phone==''){
$('.errmsg').html("* Please enter phone number");
return false;
}
else if(phone.length<10){
$('.errmsg').html("* Please enter valid phone number");
return false;
}




else{

$('.errmsg').html("");
return true;

}

}

function lettersOnly(evt) {
       evt = (evt) ? evt : event;
       var charCode = (evt.charCode) ? evt.charCode : ((evt.keyCode) ? evt.keyCode :
          ((evt.which) ? evt.which : 0));
       if (charCode > 31 && (charCode < 65 || charCode > 90) &&
          (charCode < 97 || charCode > 122)) {
          //alert("Enter letters only.");
          return false;
       }
       return true;
     }


/*function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if ((charCode >64 && charCode < 91) || (charCode >96 && charCode < 123))
	{
        //alert("Albhabets are not supported ");
		 return false;
		}
		{
    return true;
	}
}*/


function isNumberKey(e) {
    var regex = new RegExp("^[0-9-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}

function checkimg1()
{

var pimg=$('.imgfile').val();
	 	
		var ext = $('.imgfile').val().split(".").pop().toLowerCase();
		
		
		if($.inArray(ext, ["jpg","jpeg","png","bmp"]) == -1){
       
	   
	    
		  $('.errmsg').html("* Please upload valid image");
	
	
	$(".mybtn").prop('disabled',true);
		   }
                           
                     
						else
						{
						   $('.errmsg').html("");
	
	
	$(".mybtn").prop('disabled',false);
						
						}
						
						


}

</script>-->
<style>
.errmsg{ font-size:16px; font-weight:bold;  color:red; height:15px; margin-bottom:15px}
.sucmsg{ font-size:16px; font-weight:bold;  color:#64BA4B; padding:5px;}
.dt-button{ background: #02AAD7; color: #fff; padding:7px 20px; border: none; }
.dt-button:hover{ background: #34394D; color: #fff; padding:7px 20px; border: none; }
</style>
  </body>
</html>