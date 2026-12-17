<?php
include_once("auth.php");
include('function_query.php');
include('bangla-convert.php');


$invoice_info = SETUP::SALES_INVOICE($_GET['id']);


if(!empty($invoice_info['transection_id'])){
$tr_info = SETUP::ACCOUNT_TRANSECTION($invoice_info['transection_id']);
$pay_now = $tr_info['in_amount'] ; 
}else{
$pay_now = 0.00 ; 
}



$company_info = SETUP::SETUP_COMPANY('Active');
$info_customer_due = FIND::customer_DUE($invoice_info['customer_id']);
$obj = new BanglaNumberToWord();



?>
 <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>


 <style>
.col-print-1 {width:8%;  float:left;}
.col-print-2 {width:16%; float:left;}
.col-print-3 {width:25%; float:left;}
.col-print-4 {width:33%; float:left;}
.col-print-5 {width:42%; float:left;}
.col-print-6 {width:50%; float:left;}
.col-print-7 {width:58%; float:left;}
.col-print-8 {width:66%; float:left;}
.col-print-9 {width:75%; float:left;}
.col-print-10{width:83%; float:left;}
.col-print-11{width:92%; float:left;}
.col-print-12{width:100%; float:left;}



.watermark{
  background:url("img/logo.png") center center no-repeat !important;
  opacity: 0.1 !important;
  position: absolute !important;
  width: 100% !important;
  height: 100% !important;
}

@media only print {
    .watermark{
  background:url("img/logo.png") center center no-repeat;opacity:0.1 !important;
  opacity: 0.1 !important;
  position: absolute !important;
  width: 100% !important;
  height: 100% !important;
}
}



 </style>

 <div id="printableArea2">

 <?php print $company_info['header_content'];?>

 <div class="container">




<div class="row">

<div class="col-print-6">
Customer  Name :  <strong> <?php print $invoice_info['customer_name'];?></strong><br>
Customer Address : <strong> <?php print $invoice_info['address'];?></strong><br>
Customer Mobile : <strong> <?php print $invoice_info['mobile'];?></strong>

</div>

<div class="col-print-6 text-right">
Sales By :  <strong> <?php print $invoice_info['purchase_by'];?></strong><br>
Invoice No :  <strong> <?php print $invoice_info['invoice_no'];?></strong><br>
Date : <strong> <?php print $invoice_info['invoice_date'];?></strong><br>

</div>



</div>


<br>




<div class="row">
<div class="col-print-12">


<div class="table-responsive-sm">
<table class="table table-striped">
<thead>
<tr>
<th class="center">Sl</th>
<th>Details</th>
<th>Warrenty</th>
<th>Qty</th>
<th class="right">S.Price</th>
<th class="right">P.Price</th>

  <th class="center">Total S.Price</th>
  <th class="center">Total P.Price</th>
  <th class="center">Profit/Loss</th>

</tr>
</thead>
<tbody>
    <?php 

$total_price =0;
$sl =1;
$qry2 = DB::conn()->prepare("SELECT *,sum(`quantity`) AS `QTY`,group_concat(`serial_no`) AS `SERIALNO` FROM `sales_invoice_item` where `sales_invoice_id` = '".$_GET['id']."'  GROUP BY `product_id` ORDER BY `id` ASC ");
$qry2->execute();
$count =   $qry2->rowCount();
$fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list2 AS $fetch2) { 

    $product_data=SETUP::SETUP_PRODUCT($fetch2['product_id']);
    $SPrice = $fetch2['sales_price']*$fetch2['QTY'] ;
    $serial_no= '';
$value = explode(",",$fetch2['SERIALNO']);
for ($i=0; $i < count($value) ; $i++) { 
  $serial_no .= $value[$i] . ',';
}
$serial_no = trim("$serial_no",",");
 
$purchasePrice = SETUP::SETUP_PURCHASE_ITEM($fetch2['serial_no'] );
$PPrice = $purchasePrice['purches_price']*$fetch2['QTY'] ;
$profitLoss = $SPrice - $PPrice ; 

    ?>


<tr>
<td class="center"><?php print $sl++;?></td>
   
<td class="left strong"><?php print "$product_data[product_name] $product_data[model] <br><b style='font-size:12px;color:red'>$serial_no</b>";?></td>
<td class="left"><?php print $fetch2['warrenty'];?></td>

<td class="left"><?php print $fetch2['QTY'];?></td>
<td class="left"><?php print $fetch2['sales_price'];?></td>
<td class="left"><?php print $purchasePrice['purches_price'];?></td>

  <td class="center"><?php print $SPrice;?></td>
  <td class="center"><?php print $PPrice;?></td>
  <td class="center"><?php print $profitLoss;?></td>

</tr>
<?php 
$total_price += $profitLoss;

}
  ?>


<tr>
    <td colspan="7"></td>
    <td class="right"><strong>Total Profit</strong></strong></td>
    <td ><strong><?php print   number_format((float)( ( $total_price  ) ), 2, '.', '');?><strong></td>
</tr>

<tr>
<td colspan="7"></td>
    <td class="right"><strong>Discount</strong></td>
    <td ><strong><?php print  number_format((float)( ( $invoice_info['discount']  ) ), 2, '.', '');?><strong></td>
</tr>

<tr>
<td colspan="7"></td>
    <td class="right"><strong>Actual Profit</strong></td>
    <td ><strong><?php print  number_format((float)( ( $total_price - $invoice_info['discount']  ) ), 2, '.', '') ;?><strong></td>
</tr>

<tr>
    <td colspan="7"><strong></strong></td>
    <td colspan="7"></td>
</tr>



</tbody>
</table>
</div>

</div>

</div>

</div>

</div>


<script type="text/javascript" >
    var printContents = document.getElementById('printableArea').innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    </script>