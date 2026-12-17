<?php 

$xml_product_list = simplexml_load_file("xml_productList.xml");


if($_GET['related_id'] == 'New'){

    $related_id = 'new_id';
    $supplier_id = '';
    $supplier_bill_no = '';
   
    $button_text = 'Add++';
    $invoice_no = '';
    $invoice_date = date('d-m-Y');
    $note = '';
    $code = '';
    $transport_cost =0.00;
    $total_vat_cost = 0.00;
    $invoice_price = 0 ; 
    $pay_now = 0.00 ; 

}else{
 
    $info = SETUP::LOCAL_PURCHES($_GET['related_id']);
    $invoice_details = FIND::TOTAL_PURCHASE_INVOICE_PRICE($_GET['related_id']);


    $related_id = $info['id'];
    $supplier_id = $info['supplier_id'];
    $supplier_bill_no = $info['supplier_bill_no'];
    $button_text = 'Update';
    $invoice_no =$info['invoice_no'];
    $invoice_date = date("d-m-Y", strtotime($info['invoiceDate']));

    $note = $info['note'];
    $code = $info['code'];
    $transport_cost = $info['transport_cost'];
    $total_vat_cost = $info['vat_cost'];
    $invoice_price = $invoice_details['invoice_price'];

if(!empty($info['transection_id'])){
$tr_info = SETUP::ACCOUNT_TRANSECTION($info['transection_id']);
$pay_now = $tr_info['in_amount'] ; 
}else{
$pay_now = 0.00 ; 
}



}




?>
<!-- PAGE TITLE -->

<style>
  .salestable>thead>tr>th, .salestable>tbody>tr>th, .salestable>tfoot>tr>th, .salestable>thead>tr>td, .salestable>tbody>tr>td, .salestable>tfoot>tr>td {
    padding: 5px;
    line-height: 1.42857143;
    vertical-align: top;
    border-top: 1px solid #ddd;
}

.salestable2>thead>tr>th, .salestable2>tbody>tr>th, .salestable2>tfoot>tr>th, .salestable2>thead>tr>td, .salestable2>tbody>tr>td, .salestable2>tfoot>tr>td {
    padding: 1px;
    line-height: 1.42857143;
    vertical-align: top;
    border-top: 1px solid #ddd;
}

</style>


<ul class="breadcrumb">
    <li><a href="#">Inventory Management </a></li>           
    <li><a href="#">Add Stock </a></li>                             
    <li class="active"><?php print $_GET['page_identity'];?></li>
</ul>
           

                <!-- END PAGE TITLE -->                
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap">
                    
                    <div class="row">
                        <div class="col-md-8">
                            
                            <!-- START DEFAULT DATATABLE -->
                            <div class="panel panel-default">
                       
                                <div class="panel-body">
                            <table class="table table-hover table-condensed table-striped table-bordered">
                            <input type="hidden" id="related_id" value="<?php print $related_id;?>">
                            <input type="hidden" id="code" value="<?php print $code;?>">
                            <input type="hidden" id="related_product_id" value="new_id">

                            

                            <tr>

   <td class="form-group required control-label">Product List</td>
   <td colspan="2">
   <select id="product_id" name="product_id" onchange="getLastPurchaseData(this.value)"  class="form-control select" data-live-search="true">
<option value="">Select One</option>
<?php 
    foreach ( $xml_product_list->ROW as  $value ) { ?>
    <option  value="<?php print $value['id'];?>">
    <?php print '['.$value['product_name'].'] ['.$value['category_name'].'] ['.$value['model'].']';?></option>
<?php } ?>

</select>
    </td>



  </tr>

  <tr>

  
<td class="form-group required control-label">Quantity</td>
<td colspan="2">
<input type="number"   name="quantity" id="quantity" value="1" class="form-control">

 </td>



</tr>

<tr>

  
<td class="form-group required control-label">Purchase Price</td>
<td colspan="2">
<input type="number"  name="purches_price" id="purches_price" value="0.00" class="form-control">

 </td>



</tr>

<tr>

  
<td class="form-group required control-label">Sales Price</td>
<td colspan="2">
<input type="number"  name="sales_price" id="sales_price" value="0.00" class="form-control">

 </td>

</tr>

<tr>

  
<td class="form-group required control-label">Warranty</td>
<td colspan="2">
<select id="warranty" name="warranty"   class="form-control select" >
<option value="None">None</option>
<option value="3_Month">3_Month</option>
<option value="6_Month">6_Month</option>
<option value="1_Year">1_Year</option>
<option value="2_Year">2_Year</option>
<option value="3_Year">3_Year</option>
<option value="4_Year">4_Year</option>

</select> 
 </td>

</tr>
<tr>

  
<td class="form-group required control-label">Serial No</td>
<td colspan="2">
<div class="input-group">
<span class="input-group-addon"><a onclick="generateSerial()"  class="fa fa-cogs text-danger"></a></span>
<input type="text" class="form-control" value="" id="serial_no" name="serial_no" >
</div>
 </td>

</tr>

<tr>
   
    <td  colspan="3">
    
    <b id="mess_box"></b> <input type="button" id="add_local_purches" value="Add Cart" class="btn btn-info pull-right">
    </td>
  </tr>








                            </table>
                                </div>
                            </div>
                            <!-- END DEFAULT DATATABLE -->
                            
                            <div class="panel panel-default">
                              
                                <div class="panel-body faq" id="refresh_cart">
                                    
                                <?php include('cart_local_purches.php');?>
                                </div>
                            </div>
                            
                        </div>                        
                        <div class="col-md-4">
                            
                            <div class="panel panel-primary">
                                <div class="panel-body">
                                   
                                    <div class="push-up-10">
                                        <table class="table table-hover table-condensed">
                                 
                                        <tr>
                                            <th>Select Supplier</th>
                                            <td>
                                            <select id="supplier_id" onchange="fatch_supplier_due(this.value);"  name="supplier_id"  class="form-control select" data-live-search="true">
<option value="">Select One</option>
<?php 
$qry = DB::conn()->prepare("SELECT * FROM `setup_supplier`  ");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach ($fetch_list as $fetch) {  ?>

<option <?php if( $supplier_id == $fetch['id'] ){ ?> selected = 'selected' <?php }else{ } ?>
value="<?php print $fetch['id'];?>"><?php print $fetch['mobile'] . '-' . $fetch['supplier_name'];?>
</option>
<?php } ?>

</select>

                                            </td>
                                        </tr>


                                        <tr>
                    <th>Invoice Date</th>
                    <td>
                        <?php if($_GET['related_id'] == 'New'){ ?>
                        <input type="text" name="invoice_date" id="invoice_date" value="<?php print $invoice_date;?>" class="datepicker form-control">

                        <?php }else{ ?>
                            <input type="text" name="invoice_date" id="invoice_date" value="<?php print $invoice_date;?>" class="datepicker form-control">

                        <?php }?>
                    
                    </td>
                </tr>


                <tr>
                    <th>Supplier Bill No</th>
                    <td><input type="text" name="supplier_bill_no" id="supplier_bill_no" value="<?php print $supplier_bill_no;?>" class="form-control"></td>
                </tr>
                                    


                    <tr>
                        <th>Sub Total</th>
                        <td><input type="number" READONLY  name="sub_total" id="sub_total" value="<?php print $cart_sub_total ;?>" class="form-control text-info"></td>
                    </tr>
                
                    <tr>
                        <th>Transport  Cost</th>
                        <td><input type="number"    onkeyup="purchase_calculation()"  name="total_transport_cost"  id="total_transport_cost" value="<?php print $transport_cost;?>" class="form-control"></td>
                    </tr>
                                        <tr>
                                            <th>VAT</th>
                                            <td><input type="number" onkeyup="purchase_calculation()"   name="total_vat_cost"  id="total_vat_cost" value="<?php print $total_vat_cost;?>" class="form-control"></td>
                                        </tr>

                                        <tr>
                                            <th> Invoice Price </th>
                                            <td><input type="number" READONLY  name="invoice_total" id="invoice_total" value="<?php print $invoice_price;?>" class="form-control text-info"></td>
                                        </tr>
                                      

                                        <tr>
                                            <th> Previous Due </th>
                                            <td><input type="number" READONLY  name="amount_due" id="amount_due" value="0.00" class="form-control text-info"></td>
                                        </tr>
                    
                                      
                                        <tr>
                                            <th> Gross Total </th>
                                            <td><input type="number" READONLY   name="gross_total" id="gross_total" value="0.00" class="form-control text-info"></td>
                                        </tr>


                                        <tr>
                                            <th>Pay Now</th>
                                            <td><input type="number"  onkeyup="purchase_calculation()" name="pay_supplier_now"  id="pay_supplier_now" value="<?php print $pay_now ;?>" class="form-control text-info"></td>
                                        </tr>
                                     
                                        <tr>
                                        <td  colspan="2"> </td>

                                        </tr>
                                        <tr>
                                            <td  colspan="2">    <input type="button" id="final_local_purches" value="Complite Purchase" class="btn btn-danger pull-right">
</td>
                                            </tr>
                                    </table>

                                        </div>                                       
                                    </div>                                    
                                </div>
                            </div>
                            
                        
                        </div>
                    </div>
                                                            
                </div>
                <!-- END PAGE CONTENT WRAPPER -->     