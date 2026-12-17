<?php 
include('function_query.php');
$content = '';


if($_GET['section'] == 'Purches Return'){   

    $inventory_info = WORKFLOW::PURCHASE($_GET['section'],$_GET['related_id']);
    $content =  $inventory_info['report'] ;



}else{
    $content = 'processing...';
}

?>



<div id="printableArea"><?php print $content;?></div>


<script type="text/javascript" src="my_sz_script2.js">
