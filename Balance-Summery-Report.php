<?php 

?>

<ul class="breadcrumb">
    <li><a href="#">Report </a></li>           
    <li class="active"><?php print $_GET['page_identity'];?></li>
</ul>
        
<input type="hidden" id="empty_filed" value="">
<div class="row">
<div class="col-md-12 form-horizontal">
<form id="myform">
<table class="table table-hover table-condensed table-striped table-bordered">



<tr>
    <td>
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="text"  class="date form-control" value="<?php print date('d-m-Y');?>" id="date_from" name="date_from" >
</div></div>
    </td>
</tr>
<input type="hidden"  class="date form-control" value="" id="date_to" name="date_to" >
<tr>
    <td colspan="2">
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="button" onclick="generateReport('Balance-Summary','','');" class="btn btn-info block" value="SEARCH DATA" id="search_data" name="search_data" >
</div></div>
    </td>
</tr>
</table>


</div>
</div>


<div class="row">
    <div class="col-12 form-horizontal" id="laod_report">

 </div>
   
</div>