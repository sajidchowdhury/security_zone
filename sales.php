<?php 
include('auth.php');

include('layout/head.php');
include('function_query.php');
$topbar = SETUP::TOP_BAR($_GET['page_identity'],'');


?>

    <body> 
        <!-- START PAGE CONTAINER -->
        <div class="page-container">
            
            <!-- START PAGE SIDEBAR -->
            <?php include('layout/common_side_bar.php'); ?>

            <!-- END PAGE SIDEBAR -->
            
            <!-- PAGE CONTENT -->
            <div class="page-content">
            <div id="load_breadcrumb"><?php print $topbar['top_bar_content'];?>   </div>

                         

             

                <div class="page-content-wrap sz-sales-module">

              
             
             
                

                <div id="load_content">

<?php include("$_GET[page_identity].php");?>



                
                </div>
                </div>
                                        
            </div>            
            <!-- END PAGE CONTENT -->
        </div>
        <!-- END PAGE CONTAINER -->


        

<?php include('javascripts.php'); ?>

<script type="text/javascript" src="my_sz_script2.js"></script>

    </body>
</html>






