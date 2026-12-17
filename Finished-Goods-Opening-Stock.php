<?php 
$xml_product_list = simplexml_load_file("xml_productList.xml");



    if($_GET['related_id'] == 'New'){
        $related_id = 'new_id';

$invoice_no =  '';
$quantity = '1';
$product_id = '';
$writeoff_date = date("d-m-Y");
$notes = 'no notes';
$serial_no = '';
$purches_price  = '';
$sales_price  = '';

}else{

$DATA  = SETUP::SETUP_PURCHASE($_GET['related_id']);
$related_id = $DATA['id'];

$product_id = $DATA['product_id'];
$quantity =  $DATA['quantity'];
$invoice_no = $DATA['invoice_no'];
$writeoff_date = $DATA['invoice_date'];
$notes = $DATA['notes'];
$serial_no = $DATA['serial_no'];
$purches_price = $DATA['purches_price'];
$sales_price = $DATA['sales_price'];




}
?>

<ul class="breadcrumb">
    <li><a href="#">Inventory Management </a></li>          
    <li><a href="#">Add Stock </a></li>                    

    <li class="active">Finished-Goods-Opening-Stock</li>
</ul>
             


    <div class="row">
                        <div class="col-md-12">
                            
                            <form class="form-horizontal">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong>Add Opening Stock </strong> <b id="mess_box"></b>  </h3>
                                    <ul class="panel-controls" >
                                    
                                    </ul>
                                </div>
    <input type="hidden" name="related_id" id="related_id" value=<?php print $related_id;?>>
                                <div class="panel-body">                                                                        
                                    
                                    <div class="row">   <div class="col-md-3"></div>
                                        
                                        <div class="col-md-6">
                                            
                                        <div class="form-group">
                                                <label class="col-md-3 control-label">Product Name</label>
                                                <div class="col-md-9">                                                                                            
                                                <select id="product_id" name="product_id"   class="form-control select" data-live-search="true">
        <option value="">Select One</option>
        <?php 
    foreach ( $xml_product_list->ROW as  $value ) { ?>
    <option <?php if($product_id == $value['id'] ){ ?> selected="selected" <?php }else{} ?>  value="<?php print $value['id'];?>">
    <?php print '['.$value['product_name'].'] ['.$value['category_name'].'] ['.$value['model'].']';?></option>
<?php } ?>

</select>
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">                                        
                                                <label class="col-md-3 control-label">SERIAL NO</label>
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon"><a onclick="generateSerial()"  class="fa fa-cogs text-danger"></a></span>
                                                <input type="text" class="form-control" value="<?php print $serial_no;?>" id="serial_no" name="serial_no" >
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>

                                            <div class="form-group">                                        
                                                <label class="col-md-3 control-label">Quantity</label>
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon"></span>
                                                <input type="number" class="form-control" value="<?php print $quantity;?>" id="quantity" name="quantity" >
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>
                                       
                                            <div class="form-group">                                        
                                                <label class="col-md-3 control-label">Purchase Price</label>
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon"></span>
                                                <input type="number"  name="purches_price" id="purches_price" value="<?php print $purches_price;?>" class="form-control">
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>

                                            <div class="form-group">                                        
                                                <label class="col-md-3 control-label">Sales Price</label>
                                                <div class="col-md-9 col-xs-12">
                                            <div class="input-group">
                                                <span class="input-group-addon"></span>
                                                <input type="number"  name="sales_price" id="sales_price" value="<?php print $sales_price;?>" class="form-control">
                                            </div>            
                                                    <span class="help-block"></span>
                                                </div>         
                                            </div>
                                         
                                            <div class="form-group">
                                                <label class="col-md-3 control-label">Warranty</label>
                                                <div class="col-md-9">                                                                                            
                                                <select id="warranty" name="warranty"   class="form-control select" >
<option value="None">None</option>
<option value="3_Month">3_Month</option>
<option value="6_Month">6_Month</option>
<option value="1_Year">1_Year</option>
<option value="2_Year">2_Year</option>
<option value="3_Year">3_Year</option>
<option value="4_Year">4_Year</option>

</select>   
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label class="col-md-3 control-label"></label>
                                                <div class="col-md-9">                                                                                            
                                                <?php if($_GET['related_id'] == 'New'){ ?>
                                        <input type="button" id="add_cart_writeoff" name="add_cart_writeoff" class="btn btn-info pull-right" value="Add++"  >
                                        <?php  }else{?>
                                            <input style="margin-left:15px;" type="button" class="btn btn-warning pull-right" value="Update" id="add_cart_writeoff" name="add_cart_writeoff" >
                                            <a class="btn btn-info pull-right" href="Inventory/Finished-Goods-Opening-Stock/New" >Add New</a>
                                            <?php  }?>
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                         


                                        </div>
                                    
                                        <div class="col-md-3"></div>
                                    </div>

                                </div>
                              
                                <div class="panel-footer">
                    
                               
                                <input type="button" class="btn btn-danger pull-right" value="Final Data" onclick="" id="final_writeoff" name="final_writeoff" >
                                </div>

                            </div>
                            </form>
                            
                        </div>
                    </div>     

<div class="col-md-12" id="refresh_cart">
<?php include('opening-stock-cart.php');?>
</div>