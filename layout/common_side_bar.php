<?php
include_once('function_query.php');
$com_profile = SETUP::SETUP_COMPANY('Active');
$get_employeeid = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);
$set_top_bar =  SETUP::TOP_BAR() ;
       
 $set_top_bar['top_bar_content'];
?>

<div class="page-sidebar hidden-print">
    <input type="hidden" name="title_tag_text" id="title_tag_text" value="<?php print $com_profile['company_short_name'] ;?>">
    <!-- START X-NAVIGATION -->
    <ul class="x-navigation">
        <li class="xn-logo">
            <a href="home/Welcome"><?php print $com_profile['company_short_name'];?></a>
            <a href="#" class="x-navigation-control"></a>
        </li>
        <li class="xn-profile">
            <a href="#" class="profile-mini">
                <img src="upload/employee_photo/<?php print $get_employeeid['photo'];?>" alt="John Doe"/>
            </a>
            <div class="profile">
                <div class="profile-image">
                    <img src="upload/employee_photo/<?php print $get_employeeid['photo'];?>" alt="John Doe"/>
                </div>
                <div class="profile-data">
                    <div class="profile-data-name"><b style="color:red;"><?php print  $get_employeeid['hr_name'];?></b></div>
                    <div class="profile-data-title"></div>
                    <div class="profile-data-title"></div>

                </div>
                <div class="profile-controls">
                <a href="setup/Employee-Personal-Profile/<?php print  $_SESSION['SECURITYZONE_SESS_MEMBER_ID'];?>" class="profile-control-left"><span class="fa fa-info"></span></a>
                    <a  class="profile-control-right"><span class="fa fa-envelope"></span></a>
                </div>
            </div>                                                                        
        </li>

        <?php 
$arr =[];
$query1 = DB::conn()->prepare("SELECT * FROM `menu_list` ORDER BY `sort`  ");
$query1->execute();
$fetch_list1 = $query1->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list1 AS $fetch1){

    $access_check = SETUP::MENU_PERMISSION($fetch1['id'],$get_employeeid['employee_id']);
    
    if($access_check['view_check'] == 'Checked'){

            $arr[$fetch1['id']]['menu'] = $fetch1['menu'];
    

        
        if($fetch1['status'] == 'Done'){
            $color = 'green';
        }else{

            $color = 'white';

        }


    $arr[$fetch1['id']]['parent_id'] = $fetch1['parent_id'];
    $arr[$fetch1['id']]['menu_link'] = $fetch1['menu_link'];
    $arr[$fetch1['id']]['color'] = $color;

     }
   

    
}


$html = '';
function buildTreeView($arr,$parent,$level = 0,$prelevel = -1){

    global $html ;

    foreach($arr as $id=>$data){

        if($parent == $data['parent_id']){

            if($level > $prelevel){
                if($html == '' ){
                    $html .='<ul><li tabindex="-1">';
                }else{
                    $html .='<ul><li tabindex="-1">';
                }
                
              }
            
              if($level == $prelevel){
                $html .='</li>';
            }

            if( $parent > $prelevel){


                    if($_SERVER['REQUEST_URI'] == "/$data[menu_link]"){
                     $class="xn-openable active";
                    }else {
                      $class="";
                    }
                    $html .='<li tabindex="-1" style="padding-left:15px;" class="'.$class.'"><a style="color:'.$data['color'].'" href="' . $data['menu_link'].'"><span class="fa fa-flash"></span>' . $data['menu'].'</a>';

              

              

            }else{ 

                
              if($_SERVER['REQUEST_URI'] == "/$data[menu_link]"){
                     $class="xn-openable active";
                    }else {
                      $class="";
                }

                 $html .='<li tabindex="-1" class="xn-openable '. $class.'"><a href="' . $data['menu_link'].'">' . $data['menu'].'</a>';
               

            }


       
               
            

 if($level > $prelevel){
     $prelevel = $level;
  }
  $level++;
  buildTreeView($arr,$id,$level,$prelevel);
  $level--;
        }
    }
    if($level == $prelevel){
        $html .='</li></ul>';
     }

return  $html;

}

?>

<?php echo buildTreeView($arr,0);?>
</ul>
<!-- END X-NAVIGATION -->
</div>