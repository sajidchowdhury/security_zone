<?php 

?>

<ul class="breadcrumb hidden-print" >
    <li><a href="#">Report </a></li>           
    <li class="active"><?php print $_GET['page_identity'];?></li>
</ul>
        


<div class="row hidden-print">
<div class="col-md-12 form-horizontal">
<form id="myform">

<div class="form-group">

<label class="col-md-3 col-xs-12 control-label">Type</label>
<div class="col-md-4 col-xs-12">
<select id="report_type" name="report_type" onchange="Change_Type('report_type','level-name','level-data');"  class="form-control select" >
<option value="All">Summery</option>
<option value="Customer-Wise">Customer Wise</option>
</select>
</div></div>


<div class="form-group">

<label class="col-md-3 col-xs-12 control-label" ><b id="level-name"></b></label>
<div class="col-md-4 col-xs-12"><b id="level-data"></b>
</div></div>



<div class="form-group">

<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="text"  class="date form-control" value="<?php print date('d-m-Y');?>" id="date_from" name="date_from" >
</div></div>

<div class="form-group">

<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="text"  class="date form-control" value="<?php print date('d-m-Y');?>" id="date_to" name="date_to" >
</div></div>



<div class="form-group">

<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="button" onclick="generateReport('Customer Due Report','customer_id');" class="btn btn-info block" value="SEARCH DATA" id="search_data" name="search_data" >
</div></div>





</div>
</div>


<div class="row">
    <div class="col-12 form-horizontal" id="laod_report">

 </div>
   
</div>