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

    $info_customer_due = FIND::CUSTOMERDUE($invoice_info['customer_id'],date("Y-m-d"));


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
<th class="right">Price</th>
  <th class="center">Total</th>
</tr>
</thead>
<tbody>
    <?php 

$total_price =0;
$sl =1;
$qry2 = DB::conn()->prepare("
    SELECT
        sii.product_id,
        sii.warrenty,
        sii.sales_price,
        SUM(sii.quantity) AS QTY,
        GROUP_CONCAT(sii.serial_no ORDER BY sii.id SEPARATOR ',') AS SERIALNO,
        MIN(sii.id) AS first_id,
        sp.product_name
    FROM sales_invoice_item AS sii
    LEFT JOIN setup_product AS sp ON sp.id = sii.product_id
    WHERE sii.sales_invoice_id = ?
    GROUP BY sii.product_id, sii.warrenty, sii.sales_price, sp.product_name
    ORDER BY first_id ASC
");
$qry2->execute([(int)$_GET['id']]);
$count =   $qry2->rowCount();
$fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
foreach($fetch_list2 AS $fetch2) { 

    $product_name = !empty($fetch2['product_name'])
        ? $fetch2['product_name']
        : 'Unknown product (ID: ' . $fetch2['product_id'] . ')';

$serial_no = '';
$value = explode(",", $fetch2['SERIALNO']);
for ($i = 0; $i < count($value); $i++) {
    $serial_no .= $value[$i];
    
    // Add comma or line break
    if (($i + 1) % 3 == 0) {
        $serial_no .= '<br>'; // Insert a line break after every 5th serial
    } else {
        $serial_no .= ', ';
    }
}
$serial_no = rtrim($serial_no, ", <br>"); // Clean trailing comma or <br>
$serial_no = trim("$serial_no",",");


    ?>


<tr>
<td class="center"><?php print $sl++;?></td>
   
<td class="left strong"><?php print htmlspecialchars($product_name, ENT_QUOTES, 'UTF-8') . " <br><b style='font-size:12px;color:red'>$serial_no</b>";?></td>
<td class="left"><?php print $fetch2['warrenty'];?></td>

<td class="left"><?php print $fetch2['QTY'];?></td>
<td class="left"><?php print $fetch2['sales_price'];?></td>
  <td class="center"><?php print $fetch2['sales_price']*$fetch2['QTY'];?></td>
</tr>
<?php 
$total_price += $fetch2['sales_price']*$fetch2['QTY'];

} $challan_cost =number_format((float)( $total_price+$invoice_info['transport_cost']+$invoice_info['vat_cost']), 2, '.', ''); ?>


<tr>
    <td colspan="4"></td>
    <td class="right"><strong>Sub Total</strong></strong></td>
    <td ><strong><?php print   number_format((float)( ( $total_price  ) ), 2, '.', '');?><strong></td>
</tr>
<tr>
<td colspan="4"></td>
    <td class="right"><strong>Discount</strong></td>
    <td ><strong><?php print  number_format((float)( ( $invoice_info['discount']  ) ), 2, '.', '');?><strong></td>
</tr>

<tr>
<td colspan="4"></td>
    <td class="right"><strong>Total</strong></td>
    <td ><strong><?php print  number_format((float)( ( $invoice_info['invoice_price']  ) ), 2, '.', '') ;?><strong></td>
</tr>



<tr>
<td colspan="4"></td>
    <td class="right"><strong>Paid</strong></td>
    <td class="center"><strong><?php print $pay_now;?><strong></td>
</tr>

<tr>
<td colspan="4"></td>
    <td class="right"><strong>Due</strong></td>
    <td class="center"><strong><?php print  number_format((float)( ( $info_customer_due['customer_due']  ) ), 2, '.', '') ;?><strong></td>
</tr>


<tr>
    <td colspan="4"><strong></strong></td>
    <td colspan="4"></td>
</tr>



</tbody>
</table>
</div>

</div>

</div>

</div>

</div>


<script type="text/javascript" >
    var printContents = document.getElementById('printableArea2').innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    </script>