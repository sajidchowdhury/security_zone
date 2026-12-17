<?php

include_once('function_query.php');


?>





    <div id="table-scroll">
        <div class="table-responsive">
        <table id="mytable" class="table salestable2" style="white-space:nowrap;">
                <thead>
                    <tr>

                        <th> Sl</th>
                        <th>Product Name</th>
                        <th>Warranty</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Total Amount</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>


<?php 
                        $sl = 1;

                    $cart_sub_total = 0;
                    $total_carton = 0;
                    $total_vat = 0;




if($_GET['related_id'] == 'New'){
    
$query = DB::conn()->prepare("SELECT *  FROM `sales_invoice_item`  where `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."'  AND `status` = 'Pending' ORDER BY `id` DESC");
$query->execute();
}else{
$query = DB::conn()->prepare("SELECT *  FROM `sales_invoice_item`  where `sales_invoice_id` = '".$_GET['related_id']."' ORDER BY `id` DESC");
$query->execute();
}
        $rowcount = $query->rowCount();
    $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);

    $count = 0;
    foreach ($fetch_list as $fetch) { 

        $total = number_format((float)( $fetch['sales_price']*$fetch['quantity']), 2, '.', '');
        $info_product = SETUP::SETUP_PRODUCT($fetch['product_id']);    
        $count = $count + 1;

        ?>


        
    <tr style="line-height: 0.5">

   <input value="<?php print $fetch['id'];?>"  type="hidden" name="salesId[]" id="salesId<?php print $count;?>" data-srno="<?php print $count;?>" class="form-control salesId"/>


            <td><?php print $sl++ ;?></td>
            <td><?php print $info_product['product_name'] ;?> <br><?php print $fetch['serial_no'] ;?>  </td>
            <td><?php print $fetch['warrenty'] ;?></td>
            <td><?php print $fetch['quantity'] ;?></td>
            <td><input value="<?php print $fetch['sales_price'];?>"  type="number" name="salesPrice[]" id="salesPrice<?php print $count;?>" data-srno="<?php print $count;?>" class="form-control salesPrice"/></td>
            

            <td><?php print  $total;?></td>


            <td>
            
                <button class="" onClick="delete_cart_row('cart_sales_entry','sales_invoice_item','<?php print $fetch['id'];?>');"><span class="fa fa-times"></span></button>
            </td>

             </tr>

   
             <?php  
            
            $cart_sub_total += $total;
            }

?>
   
<tr>              
<td>
            
            <button class="btn btn-danger pull-right" onClick="updateCartData();">Update data</button>
        </td>

         </tr>
          
                   </tbody>
                
                
                </table>
        </div>

    </div>    
<input type="hidden" name="count_cart" id="count_cart" value="<?php print $rowcount;?>">
<input type="hidden" name="cart_sub_total" id="cart_sub_total" value="<?php print $cart_sub_total;?>">
<input type="hidden" name="total_carton" id="total_carton" value="<?php print $total_carton;?>">
<input type="hidden" name="total_vat" id="total_vat" value="<?php print $total_vat;?>">
<input type="hidden" name="sales_invoice_id" id="sales_invoice_id" value="<?php print $_GET['related_id'];?>">


<div id="transection_modal"></div>