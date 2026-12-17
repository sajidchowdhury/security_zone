<?php 
include('auth.php');
include('layout/head.php');
include('function_query.php');
PERMISSION::logoutcheck();

$templet_content = TEMPLET::TEMPLET_CONTENT($_GET['page_identity'],'');
$topbar = SETUP::TOP_BAR($_GET['page_identity'],'');

    
?>

    <body>
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
            
            <!-- START PAGE SIDEBAR -->
            <?php include('layout/common_side_bar.php'); ?>

            <!-- END PAGE SIDEBAR -->
            
            <!-- PAGE CONTENT -->
            <div class="page-content" >
                asdasd
                
               <div id="load_breadcrumb"><?php print $topbar['top_bar_content'];?></div>

                <div class="page-content-wrap">

                
                <button class="js-push-btn" id= "butnAc" style="display: none;">
       
    </button>

                <div id="load_content"><?php  print  $templet_content['content'];?></div>

                </div>
                                        
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->


        



<?php include('javascripts.php'); ?>

<script type="text/javascript" src="my_sz_script2.js"></script>

    </body>
</html>




