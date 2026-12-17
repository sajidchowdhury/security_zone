<?php

include_once('function_query.php');


?>

    <div id="table-scroll">
        <div class="table-responsive">
            <table id="mytable" class="table salestable2" style="white-space:nowrap;">
                <thead>
                    <tr>

                        <th> Sl</th>
                        <th>Serial No</th>
                                                <th>Product Name</th>
                        <th>Sales Price</th>
                        <th>warranty</th>
                        <th>Purchase Price</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>Action</th>

                    </tr>
                </thead>
                <tbody>


<?php 
                        $sl = 1;
$cart_sub_total = 0;
$aa = '1';         
if($_GET['related_id'] == 'new_id' || $_GET['related_id'] == 'New'){
    $query = DB::conn()->prepare("SELECT *  FROM `purchase_item`  where `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `status` = 'Pending' ORDER BY `id` DESC");
    $query->execute();
}else{
    $query = DB::conn()->prepare("SELECT *  FROM `purchase_item`  where `purchase_id` = '".$_GET['related_id']."' ORDER BY `id` DESC");
    $query->execute();
}
   
  
    $count = $query->rowCount();       
    if($count > 0 ){
    $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);

    foreach ($fetch_list as $fetch) { 

        $info_product = SETUP::SETUP_PRODUCT($fetch['product_id']);    

        $total = number_format((float)( $fetch['purches_price']*$fetch['quantity']), 2, '.', '');

        ?>



    <tr style="line-height: 0.5">
            <td><?php print $sl++ ;?></td>
            <td><?php print $fetch['serial_no'] ;?></td>
            <td><?php print $info_product['product_name'] ;?> <br><?php print $fetch['serial_no'] ;?>  </td>
            <td><?php print $fetch['sales_price'] ;?></td>
            <td><?php print $fetch['warranty'] ;?></td>
            <td><?php print $fetch['purches_price'] ;?></td>
            <td><?php print $fetch['quantity'] ;?></td>
            <td><?php print $total ;?></td>


            <td>
            <a onClick="edit_purches(
                '<?php print $fetch['id'];?>',
                '<?php print $fetch['product_id'];?>',
                '<?php print $fetch['serial_no'];?>',
                '<?php print $fetch['sales_price'];?>',
                '<?php print $fetch['warranty'];?>',
                '<?php print $fetch['purches_price'];?>',
                '<?php print $fetch['quantity'];?>'
                );">
                
                <button class="btn btn-default btn-rounded btn-sm"><span class="fa fa-pencil"></span></button></a>
                <button class="" onClick="delete_cart_row('cart_local_purches','purchase_item','<?php print $fetch['id'];?>');"><span class="fa fa-times"></span></button>
            </td>

             </tr>

   
             <?php 
                        $cart_sub_total += $total;
 
            }

}else{ ?>
<tr><td colspan="5" style="color:red">Empty Cart</td></tr>
<?php } ?>
                
                 

          
                   </tbody></table>
        </div>

    </div>    
<input type="hidden" name="count_cart" id="count_cart" value="<?php print $count;?>">
<input type="hidden" name="cart_sub_total" id="cart_sub_total" value="<?php print $cart_sub_total;?>">

<div id="transection_modal"></div>