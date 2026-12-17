<?php
include_once("auth.php");
include('function_query.php');
include('bangla-convert.php');


$invoice_info = SETUP::LOCAL_PURCHES($_GET['id']);

if(!empty($invoice_info['transection_id'])){
$tr_info = SETUP::ACCOUNT_TRANSECTION($invoice_info['transection_id']);
$pay_now = $tr_info['out_amount'] ; 
}else{
$pay_now = 0.00 ; 
}

$company_info = SETUP::SETUP_COMPANY('Active');
$info_supplier_due = FIND::SUPPLIER_DUE($invoice_info['supplier_id']);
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
Supplier  Name :  <strong> <?php print $invoice_info['supplier_name'];?></strong><br>
Supplier Address : <strong> <?php print $invoice_info['supplier_address'];?></strong><br>
Supplier Mobile : <strong> <?php print $invoice_info['supplier_mobile'];?></strong>

</div>

<div class="col-print-6 text-right">
Purchase By :  <strong> <?php print $invoice_info['purchase_by'];?></strong><br>
Invoice No :  <strong> <?php print $invoice_info['supplier_bill_no'];?></strong><br>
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
<th class="right">Price</th>
  <th class="center">Total</th>
</tr>
</thead>
<tbody>
    <?php 

$total_price =0;

$sl =1;
$purchase_id = (int)($_GET['id'] ?? 0);

$qry2 = DB::conn()->prepare("
    SELECT
        product_id,
        SUM(quantity) AS QTY,
        GROUP_CONCAT(serial_no ORDER BY id SEPARATOR ',') AS SERIALNO,
        MAX(warranty) AS warranty,
        MAX(purches_price) AS purches_price
    FROM purchase_item
    WHERE purchase_id = :purchase_id
    GROUP BY product_id
    ORDER BY product_id
");

$qry2->execute(['purchase_id' => $purchase_id]);
$count = $qry2->rowCount();
$fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list2 AS $fetch2) { 

$product_data = SETUP::SETUP_PRODUCT($fetch2['product_id']);
$serial_no= '';
$value = explode(",",$fetch2['SERIALNO']);
for ($i=0; $i < count($value) ; $i++) { 
  $serial_no .= $value[$i] . ',';
}
$serial_no = trim("$serial_no",",");
    ?>


<tr>
<td class="center"><?php print $sl++;?></td>
<td class="left strong"><?php print "$product_data[product_name] $product_data[model] <br><b style='font-size:12px;color:red'>$serial_no</b>";?></td>
<td class="left"><?php print $fetch2['warranty'];?></td>
<td class="left"><?php print $fetch2['QTY'];?></td>
<td class="left"><?php print $fetch2['purches_price'];?></td>
  <td class="center"><?php print $fetch2['purches_price']*$fetch2['QTY'];?></td>
</tr>
<?php 
$total_price += $fetch2['purches_price']*$fetch2['QTY'];

} $challan_cost =number_format((float)( $total_price+$invoice_info['transport_cost']+$invoice_info['vat_cost']), 2, '.', ''); ?>


<tr>
    <td colspan="4"></td>
    <td class="right"><strong>Total</strong></td>
    <td class="center"><strong><?php print $total_price;?><strong></td>
</tr>
<tr>
<td colspan="4"></td>
    <td class="right"><strong>Transport Cost</strong></td>
    <td class="center"><strong><?php print $invoice_info['transport_cost'];?><strong></td>
</tr>

<tr>
<td colspan="4"></td>
    <td class="right"><strong>VAT </strong></td>
    <td class="center"><strong><?php print $invoice_info['vat_cost'];?><strong></td>
</tr>

<tr>
<td colspan="4"></td>
    <td class="right"><strong>Total Invoice Price</strong></td>
    <td class="center"><strong><?php print $challan_cost;?><strong></td>
</tr>

<tr>
<td colspan="4"></td>
    <td class="right"><strong>Pay Now</strong></td>
    <td class="center"><strong><?php print $pay_now;?><strong></td>
</tr>


<tr>
<td colspan="4"></td>
    <td class="right"><strong>Due</strong></td>
    <td class="center"><strong><?php print $info_supplier_due['supplier_due'];?><strong></td>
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