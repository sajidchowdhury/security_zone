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
<label class="col-md-3 col-xs-12 control-label">Type</label>
<div class="col-md-4 col-xs-12">
<select id="report_type" name="report_type" onchange="ledgerStatemntReport(this.value);"  class="form-control select" >
<option value="Account-Summary">Account Summary</option>
<option value="Account-Statement">Account Statement</option>
</select>
</div></div>
    </td>
    <td>
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label" ><b id="level-name"></b></label>
<div class="col-md-4 col-xs-12"><b id="level-data"></b>
</div></div>
    </td>
</tr>

<tr>
    <td></td>
    <td>
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label" ><b id="level-name2"></b></label>
<div class="col-md-4 col-xs-12"><b id="level-data2"><input type="hidden" id="ac_head_id" value="" ></b>
</div></div>

    </td>
</tr>

<tr>
    <td>
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="text"  class="date form-control" value="<?php print date('d-m-Y');?>" id="date_from" name="date_from" >
</div></div>
    </td>
    <td>
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="text"  class="date form-control" value="<?php print date('d-m-Y');?>" id="date_to" name="date_to" >
</div></div>
    </td>
</tr>

<tr>
    <td colspan="2">
    <div class="form-group">
<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="button" onclick="SearchLedgerData();" class="btn btn-info block" value="SEARCH DATA" id="search_data" name="search_data" >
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