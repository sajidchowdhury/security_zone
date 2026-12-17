<?php 
    include('xml_purchase_item_list.php');
    include('xml_customer_list.php');

    $xml_customer_list = simplexml_load_file("xml_customerList.xml"); 
   $get_employeeid = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);


$get_employeeid = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);

if($_GET['related_id'] == 'New'){

    $related_sales_id = 'New';
    $customer_id = '';
    $button_text = 'Add++';
    $invoice_no = '';
    $invoice_date = date('d/m/Y');
    $transport_cost =0.00;
    $total_vat = 0.00;
    $discount = 0.00;
    $invoice_price = 0.00;
    $pay_now = 0.00 ; 

 


}else{
 
    $info = SETUP::SALES_INVOICE($_GET['related_id']);

     $invoice_details = FIND::TOTAL_SALES_INVOICE_PRICE($_GET['related_id']);



    $related_sales_id = $info['id'];


    $customer_id = $info['customer_id'];
    $button_text = 'Update';
    $invoice_no =$info['invoice_no'];
        $invoice_date = $info['InvoiceDate'];

    $transport_cost = $info['transport_cost'];
    $total_vat = $info['vat_cost'];
    $discount = $info['discount'];
    $invoice_price = $info['invoice_price'];

    if(!empty($info['transection_id'])){
$tr_info = SETUP::ACCOUNT_TRANSECTION($info['transection_id']);
$pay_now = $tr_info['in_amount'] ; 
}else{
$pay_now = 0.00 ; 
}




}
//$permission_management2 = PERMISSION::pageCreatePermission($_SESSION['USER_TYPE'],'Final Data','final_sales','');

?>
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
<!-- PAGE TITLE -->

                <!-- END PAGE TITLE -->                
                
                <!-- PAGE CONTENT WRAPPER -->
                <div class="page-content-wrap"  >
          
                    <div class="row">
                        <div class="col-md-8" style="margin-bottom: 0px!important;">
                            
                            <!-- START DEFAULT DATATABLE -->
                            <div class="panel panel-default" style="margin: 0px;">
                                <div class="panel-heading">                                
                <ul class="breadcrumb">
                    <li><a href="#">Sales Module </a></li>                    
                    <li class="active"><?php print $_GET['page_identity'];?></li>
                </ul> 
                <b id="mess_box"></b>
                                </div>
                                <div class="panel-body" style="padding: 0px;">
                                

                            <table class="table table-hover table-condensed table-striped table-bordered" style="margin-bottom: 0px !important;">
    <input type="hidden" id="related_sales_id" value="<?php print $related_sales_id;?>">
    <input type="hidden" id="related_sales_item_id" value="New">

    <input type="hidden" id="get_purchase_price" value="">
    <input type="hidden" id="product_id" value="">

    
    
    <tr>

  
<td class="form-group required control-label">A Serial No/ Model/ Product Name</td>
<td colspan="2">
<input type="text"  class="form-control text-danger" onkeyup="searchData(this.value)" name="search_serial_no" id="search_serial_no" value="">
<p id="search-listing"></p>


 </td>
</tr>

    <tr>
        <td >Stock</td>
        <td  colspan="2" >
        <input type="number" READONLY name="stock_in_pcs" id="stock_in_pcs" value="" class="form-control text-danger">
        </td>
    </tr>

 

    <tr>
        <td >Purchase Rate</td>
        <td  colspan="2" >
        <div class="form-group">
<div class="col-md-12">
<div class="input-group">
<span class="input-group-addon">
<input type="checkbox" id="checkValue"  onclick="showPurchasePrice();"/>
</span>
<input type="text" readonly class="form-control text-danger" name="show_purchase_price" id="show_purchase_price" value="********">
</div>
</div>
</div>        </td>
    </tr>

    <tr>
        <td >Warranty</td>
        <td  colspan="2" >
        <select id="warrenty" name="warrenty"   class="form-control select" >
<option value="None">None</option>
<option value="3_Month">3_Month</option>
<option value="6_Month">6_Month</option>
<option value="1_Year">1_Year</option>
<option value="2_Year">2_Year</option>
<option value="3_Year">3_Year</option>
<option value="4_Year">4_Year</option>

</select>         </td>
    </tr>


    <tr>
        <td >Quantity</td>
        <td  colspan="2" >
        <input type="number"   name="quantity"  onkeyup="calculation_of_two_number('MULTIFICATION','quantity','sales_price','each_item_total');" id="quantity" value="1.00" class="form-control">
        </td>
    </tr>


    <tr>
        <td >Sales Rate</td>
        <td  colspan="2" >
        <input type="number"   name="sales_price" onkeyup="calculation_of_two_number('MULTIFICATION','quantity','sales_price','each_item_total');" id="sales_price" value="0.00" class="form-control text-danger">
        </td>
    </tr>


    <tr>
<td >Total</td>
<td colspan="2"><input style="font-size:20px;" type="button" id="each_item_total" value="0.00" class="btn btn-defult block"></td>

</tr>

<tr>
<td ></td>

<td  colspan="3" >

<input type="button"   name="add_cart_sale" onclick="add_cart_sale()" id="add_cart_sale" value="Add++" class ="btn btn-primary pull-right" >

</td>
</tr>
    </table>


                                </div>
                            </div>
                            <!-- END DEFAULT DATATABLE -->
                         
                            <div class="panel panel-default">
                               
                                <div class="panel-body faq" id="refresh_cart">
                                    
                                <?php include('cart_sales_entry.php');?>
                                </div>
                            </div>
                            
                        </div>                        
                        
<div class="col-md-4" >
                        
                        <div class="panel panel-primary">
                            <div class="panel-body">
                               
                                <div class="push-up-10" >

                                
                                    <table class="table table-hover table-condensed">
                                    <tr id="new_customer_div">
                                            <th>Select Customer </th>
                                            <td><select id="customer_id" name="customer_id" required onchange="fatch_customer_info(this.value)"  class="form-control select" data-live-search="true">
<option value="">Select One</option>
<?php 
foreach ( $xml_customer_list->ROW as  $value ) { 
    ?>

<option <?php if($customer_id == $value['id'] ) { ?> selected="selected" <?php } ?> value="<?php print $value['id'];?>"><?php print $value['mobile'] . '-' . $value['customer_name'];?>
</option>
<?php } ?>

</select></td>
<td id="customerdiv"> <input type="button" id="add_new_customer" onclick="addNewCustomerField();" class="btn btn-info" value="+"></td>
                                        </tr>
                                        </table>

                                    
                                <div class="row">   
                                    <div class="col-md-12" id="c1" style="display:none">

                                    <div class="form-group">                                        
                                                <div class="col-md-9 col-xs-12">
                    <div class="input-group">
                        <span class="input-group-addon">New Customer Name</span>
                        <input type="text"  name="new_customerName" id="new_customerName" value="" class="form-control">
                    </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>
                                            <div class="form-group">                                        
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon">Mobile</span>
                                                <input type="text"  name="mobile" id="mobile" value="" class="form-control">
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>

                                            <div class="form-group">                                        
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon">Address</span>
                                                <input type="text"  name="address" id="address" value="" class="form-control">
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>



                                    </div>
                                </div>

                

                                        <table class="table table-hover table-condensed">


                                        <tr>
                                            <th>Invoice Date</th>
                                            <td colspan="2">
                                            
                                            <input type="date" name="invoice_date" id="invoice_date" value="<?php echo date('Y-m-d', strtotime(str_replace('/', '-', $invoice_date))); ?>" class="form-control text-danger">


                                            
                                            </td>
                                        </tr>
                                     

                                    <tr style="display:none">
                                            <th>Invoice No </th>
                                            <td colspan="2"><input type="text" name="invoice" id="invoice" READONLY  value="<?php print $invoice_no;?>"  class="form-control text-danger"></td>

                                        </tr>
                                       
                                        
                                        <tr>
                                            <th>Sub Total</th>
                                            <td colspan="2"><input type="number" READONLY  name="sub_total" id="sub_total" value="<?php print $cart_sub_total;?>" class="form-control text-info"></td>
                                        </tr>

                                      

                                    
                                        <tr style="display:none">
                                            <th>Transport  Cost </th>
                                            <td colspan="2"><input type="number"  onkeyup="calculation_of_three_number('sub_total','total_transport_cost','total_vat_cost','invoice_total')"   name="total_transport_cost"  id="total_transport_cost" value="<?php print $transport_cost;?>" class="form-control"></td>
                                        </tr>
                                        <tr style="display:none">
                                            <th>VAT</th>
                                            <td colspan="2"><input type="number"   onkeyup="calculation_of_three_number('sub_total','total_transport_cost','total_vat_cost','invoice_total')"   name="total_vat_cost"  id="total_vat_cost" value="<?php print  $total_vat ;?>" class="form-control"></td>
                                        </tr>

                                        <tr style="display:none">
                                            <th> Invoice Price </th>
                                            <td colspan="2"><input type="number" READONLY  name="invoice_total" id="invoice_total" value="<?php print $cart_sub_total;?>" class="form-control text-info"></td>
                                        </tr>
                                      


                                        <tr>
                                            <th>Discount</th>
                                            <td colspan="2"><input type="number"  onkeyup="calculation_of_two_number('DIFFREANCE','invoice_total','discount','invoice_payable'); calculation_of_two_number('SUMATION','invoice_payable','amount_due','Total_due');" name="discount" id="discount" value="<?php print  $discount ;?>" class="form-control"></td>
                                        </tr>

                                    
                                    
                                    
                                    <tr>
                                    <th> Invoice Payable </th>
                                    <td colspan="2"><input type="number" READONLY  name="invoice_payable" id="invoice_payable" value="<?php print $invoice_price;?>" class="form-control text-info"></td>
                                    </tr>

                                    

                                      
                                        <tr>
                                            <th>Previous Due</th>
                                            <td colspan="2"><input type="number"   name="amount_due"  readonly id="amount_due" value="0.00" class="form-control text-info"></td>
                                        </tr>
                                     
                                            
                                        <tr>
                                            <th>Total</th>
                                            <td colspan="2"><input type="number"   name="amount_due"  readonly id="Total_due" value="0.00" class="form-control text-info"></td>
                                        </tr>
                                        <tr>
                                            <th>Receive Now</th>
                                            <td colspan="2"><input type="number"  name="receive_now" id="receive_now" value="<?php print $pay_now ;?>" class="form-control"></td>
                                        </tr>


                                        <tr>
                                        <td  colspan="3"> <input type="button"   name="final_sales"  id="final_sales" value="Final Sale" class="btn btn-danger pull-right"></td>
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


      <!--IMPORTANT FOR PUSH NOTIFICATION -->     
<div id="load_push_mess"></div>

      <!--IMPORTANT FOR PUSH NOTIFICATION -->     
