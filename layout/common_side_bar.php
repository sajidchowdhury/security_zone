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
                <img src="upload/employee_photo/<?php print $get_employeeid['photo'];?>" alt="profile" onerror="this.onerror=null;this.src='img/no-image.svg'"/>
            </a>
            <div class="profile">
                <div class="profile-image">
                    <img src="upload/employee_photo/<?php print $get_employeeid['photo'];?>" alt="profile" onerror="this.onerror=null;this.src='img/no-image.svg'"/>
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


/* ------------------------------------------------------------------
   "Add New" group (presentation only): collect the setup screens under
   one collapsible parent and relabel them. The menu rows, permissions
   and links in the database are untouched - grouping happens after the
   permission filter, so users only ever see items they may see.
   ------------------------------------------------------------------ */
$szGroupPatterns = array(
    'Supplier-Setup'   => 'Add Supplier',
    'Customer-Setup'   => 'Add Customer',
    'Bank-Setup'       => 'Add Bank',
    'Product-Setup'    => 'Add Product',
    'User-Management'  => 'Add User',
    'Employee-Profile' => 'Add Employee',
    'Mobile-Banking'   => 'Mobile Banking',
);
$szGroupId = 'addnew';
$szHasGroup = false;
foreach ($arr as $id => $d) {
    if ($d['parent_id'] != 0) continue;
    foreach ($szGroupPatterns as $needle => $label) {
        if (stripos($d['menu_link'], $needle) !== false) {
            $arr[$id]['parent_id'] = $szGroupId;
            $arr[$id]['menu'] = $label;
            $szHasGroup = true;
            break;
        }
    }
}
if ($szHasGroup) {
    $arr[$szGroupId] = array(
        'menu' => 'Add New',
        'parent_id' => 0,
        'menu_link' => '#',
        'color' => 'white'
    );
}


$html = '';

// Pick a fitting Font Awesome icon from the menu's link/name. Purely
// presentational: the menu itself still comes from the menu_list table.
function szMenuIcon($link, $name){
    // order matters: money movements first, then entities, then generic modules
    $l = strtolower($link . " " . $name);
    if (strpos($l, "add new") !== false)               return "fa-plus-circle";
    if (strpos($l, "receive") !== false || strpos($l, "income") !== false) return "fa-arrow-circle-down";
    if (strpos($l, "payment") !== false || strpos($l, "expense") !== false || strpos($l, "pay") !== false) return "fa-arrow-circle-up";
    if (strpos($l, "supplier") !== false)              return "fa-truck";
    if (strpos($l, "customer") !== false)              return "fa-users";
    if (strpos($l, "product") !== false || strpos($l, "item") !== false || strpos($l, "recipe") !== false) return "fa-cubes";
    if (strpos($l, "stock") !== false || strpos($l, "inventory") !== false || strpos($l, "opening") !== false || strpos($l, "writeoff") !== false) return "fa-archive";
    if (strpos($l, "user") !== false || strpos($l, "block") !== false || strpos($l, "permission") !== false || strpos($l, "activity") !== false) return "fa-user-circle";
    if (strpos($l, "employee") !== false || strpos($l, "hrm") !== false || strpos($l, "salary") !== false || strpos($l, "profile") !== false || strpos($l, "attendance") !== false) return "fa-id-badge";
    if (strpos($l, "bank") !== false || strpos($l, "mobile") !== false || strpos($l, "cash") !== false || strpos($l, "account") !== false || strpos($l, "head") !== false) return "fa-university";
    if (strpos($l, "report") !== false || strpos($l, "ledger") !== false || strpos($l, "due") !== false || strpos($l, "profit") !== false || strpos($l, "summery") !== false || strpos($l, "summary") !== false || strpos($l, "record") !== false || strpos($l, "transaction") !== false) return "fa-bar-chart";
    if (strpos($l, "purchase") !== false)              return "fa-shopping-cart";
    if (strpos($l, "sales") !== false || strpos($l, "challan") !== false || strpos($l, "invoice") !== false || strpos($l, "quotation") !== false) return "fa-cart-arrow-down";
    if (strpos($l, "dashboard") !== false || strpos($l, "welcome") !== false || strpos($l, "home") !== false) return "fa-tachometer";
    if (strpos($l, "warranty") !== false || strpos($l, "repair") !== false || strpos($l, "service") !== false) return "fa-wrench";
    if (strpos($l, "notification") !== false || strpos($l, "notice") !== false) return "fa-bell";
    if (strpos($l, "setup") !== false || strpos($l, "company") !== false || strpos($l, "brunch") !== false || strpos($l, "designation") !== false || strpos($l, "department") !== false || strpos($l, "setting") !== false) return "fa-cog";
    return "fa-circle-o";
}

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

            // items with children become collapsible groups; a group whose
            // child page is open starts expanded
            $szHasChildren = false;
            $szChildActive = false;
            foreach ($arr as $cid => $c) {
                if ($c['parent_id'] == $id) {
                    $szHasChildren = true;
                    if ($_SERVER['REQUEST_URI'] == '/' . $c['menu_link']) { $szChildActive = true; }
                }
            }

            if($_SERVER['REQUEST_URI'] == "/$data[menu_link]"){
                $class = 'active';
            } else {
                $class = '';
            }
            if ($szHasChildren) { $class = 'xn-openable' . ($szChildActive ? ' xn-open' : '') . ($class !== '' ? ' ' . $class : ''); }

            if( $parent > $prelevel){

                    $html .='<li tabindex="-1" style="padding-left:15px;" class="'.$class.'"><a style="color:'.$data['color'].'" href="' . $data['menu_link'].'"><span class="fa '.szMenuIcon($data['menu_link'], $data['menu']).'"></span>' . $data['menu'].'</a>';

            }else{

                 $html .='<li tabindex="-1" class="'.$class.'"><a href="' . $data['menu_link'].'"><span class="fa '.szMenuIcon($data['menu_link'], $data['menu']).'"></span>' . $data['menu'].'</a>';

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