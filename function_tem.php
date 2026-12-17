<?php
 
include_once('function_query.php');
$conn = DB::conn();

if($_POST['action'] == 'fatch_employee_details'){


    $content = '';
    
    $employe_info = SETUP::SETUP_EMPLOYEEY($_POST['ID']);
    
    $content .='<div class="form-group">
    <label class="col-md-3 col-xs-12 control-label">User ID/ Employee ID</label>
    <div class="col-md-6 col-xs-12">                                            
    <input id="username" name="username" style="color:red;" class="form-control" type="text"  value="'.$employe_info['employee_prefix'].$employe_info['code'].'">
    </div>
    </div>';
    
    $content .='<div class="form-group">
    <label class="col-md-3 col-xs-12 control-label">Emial</label>
    <div class="col-md-6 col-xs-12">                                            
    <input style="color:red;" class="form-control" type="text" readonly value="'.$employe_info['email'].'">
    </div>
    </div>';
    
    $content .='<div class="form-group">
    <label class="col-md-3 col-xs-12 control-label">Phone</label>
    <div class="col-md-6 col-xs-12">                                            
    <input style="color:red;" class="form-control" type="text" readonly value="'.$employe_info['mob_no'].'">
    </div>
    </div>';
    
    
    
    print $content ;

}else if ($_POST['action'] == 'give_access_to_user'){

    $ck1 = DB::conn()->prepare("SELECT *  FROM `menu_list` WHERE `id` = '".$_POST['MENU_ID']."'");
	$ck1->execute();
	$fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);



	$ck2 = DB::conn()->prepare("SELECT *  FROM `menu_permission` WHERE `employee_id` = '".$_POST['employee_id']."' AND `menu_id` = '".$_POST['MENU_ID']."'");
	$ck2->execute();
    if ($ck2->rowCount() > 0) { // this employee alredy have access to this menu 

        if($fetch_ck1['type'] == 'Module' ){ // if the menu is a module then all the menu under this module will get same permission

            
                $ck3 = DB::conn()->prepare("SELECT *  FROM `menu_list` WHERE `section` = '".$fetch_ck1['section']."' ");
                $ck3->execute();
                $fetch_ck3 = $ck3->fetchAll(PDO::FETCH_ASSOC);
                foreach($fetch_ck3 AS $fetch_ck_run3){
                    
                    $ck4 = DB::conn()->prepare("SELECT *  FROM `menu_permission` WHERE `employee_id` = '".$_POST['employee_id']."' AND `menu_id` = '".$fetch_ck_run3['id']."'");
                    $ck4->execute();
                    if ($ck4->rowCount() > 0) { 

                        $query1 = DB::conn()->prepare("UPDATE `menu_permission` 

                        SET
                        `view_check` ='".$_POST['view_check']."'
                    
                        WHERE `menu_id` = '".$fetch_ck_run3['id']."' AND  `employee_id` = '".$_POST['employee_id']."'");
                    
                        $query1->execute();

                    }else{

                            $query1 = DB::conn()->exec("INSERT INTO `menu_permission` 
                        ( 
                            `id` , `employee_id` , `menu_id`,`view_check`,`date`, `time`, `poster`, `lastupdate`
                        
                        ) 
                        VALUES
                        (
                            '0',
                            '".$_POST['employee_id']."',
                            '".$fetch_ck_run3['id']."',
                            '".$_POST['view_check']."',
                            '" . date("Y-m-d") . "',
                            '" . date("h:i:s a") . "',
                            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
                            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
                        ) ");
                     

                }


            }

                print "All Menu Permission Changed under $fetch_ck1[section]";

        }else{ // if not module 

            $query1 = DB::conn()->prepare("UPDATE `menu_permission` 

            SET
            `view_check` ='".$_POST['view_check']."'
        
            WHERE `employee_id` = '".$_POST['employee_id']."' AND `menu_id` = '".$_POST['MENU_ID']."' ");
        
            $query1->execute();

            print "Permission Changed";
        }


    }else{  // if new data 

        if($fetch_ck1['type'] == 'Module' ){

            $ck3 = DB::conn()->prepare("SELECT *  FROM `menu_list` WHERE `section` = '".$fetch_ck1['section']."' ");
            $ck3->execute();
            $fetch_ck3 = $ck3->fetchAll(PDO::FETCH_ASSOC);
            foreach($fetch_ck3 AS $fetch_ck_run3){

                $query1 = DB::conn()->exec("INSERT INTO `menu_permission` 
                ( 
                    `id` , `employee_id` , `menu_id`,`view_check`,`date`, `time`, `poster`, `lastupdate`
                
                ) 
                VALUES
                (
                    '0',
                    '".$_POST['employee_id']."',
                    '".$fetch_ck_run3['id']."',
                    '".$_POST['view_check']."',
                    '" . date("Y-m-d") . "',
                    '" . date("h:i:s a") . "',
                    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
                    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
                ) ");

            }
            print "All Menu Permission Changed under $fetch_ck1[section]";
        } else{ //  if not a module 

            $query1 = DB::conn()->exec("INSERT INTO `menu_permission` 
            ( 
                `id` , `employee_id` , `menu_id`,`view_check`,`date`, `time`, `poster`, `lastupdate`
            
            ) 
            VALUES
            (
                '0',
                '".$_POST['employee_id']."',
                '".$_POST['MENU_ID']."',
                '".$_POST['view_check']."',
                '" . date("Y-m-d") . "',
                '" . date("h:i:s a") . "',
                '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
                '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
            ) ");
            print "Permission Changed";
        }


    }


}else if($_POST['action'] == 'get_last_purchase_data' ){
   
     $info_product = SETUP::SETUP_PRODUCT($_POST['value']);

    $qry = DB::conn()->prepare("SELECT A.`purches_price`,A.`sales_price`,A.`warranty`   FROM `purchase_item` A LEFT JOIN `setup_product` B ON (A.`product_id` = B.`id`)   where B.`model` = '".$info_product['model']."' ORDER BY A.`date` DESC LIMIT 1 ");
    $qry->execute();
    $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);
    $count =  $qry->rowCount();
    if($count > 0 ){
    
     $p_price = $fetch_list['purches_price'];
     $s_price = $fetch_list['sales_price'];
     $warranty = $fetch_list['warranty'];

    }else{
     $p_price = 0.00;
     $s_price = 0.00;
     $warranty = 0.00;

    }

    print json_encode(array ('p_price' => $p_price , 's_price' => $s_price, 'warranty' => $warranty));


}else if($_POST['action'] == 'SEARCH_SERIAL' ){
   
    $qry = DB::conn()->prepare("SELECT `serial_no`   FROM `purchase_item`   where `serial_no` = '".$_POST['search_serial_no']."'  ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);
    $count =  $qry->rowCount();
    if($count > 0 ){
         $mess = '';
         $search_data = $fetch_list['serial_no'];
         $serial_no_info = SETUP::SETUP_PURCHASE_ITEM($fetch_list['serial_no']);
         $stock_info = STOCK::FG_SERIAL_WISE_STOCK($_POST['search_serial_no']);

         $purchase_price =  $serial_no_info['purches_price'];
         $sales_price =  $serial_no_info['sales_price'];
         $stock =  $stock_info['ITEM_STOCK'];
         $warranty =  $serial_no_info['warranty'];
         $product_id =  $serial_no_info['product_id'];

         

    }else{
        $mess = '<b style="color:red">No Data Found</b>';
        $search_data = '';
        $item_stock = '';
        $purchase_price = '';
        $sales_price = '';
        $stock = '';
        $warranty = '';
        $product_id = '';
        

    }
    


    print json_encode(array ('search_data' => $search_data,'mess' => $mess,'purchase_price' => $purchase_price,'sales_price' => $sales_price,'mess' => $mess,'stock' => $stock ,'warranty' => $warranty,'product_id' => $product_id));


}else if ($_POST['action'] == 'search_serial_wise'){


    $search_query = strtolower($_POST['value']);


    // Load the XML file
    $xml = simplexml_load_file('xml_purchase_item_list.xml') or die("Error: Cannot create object");


    $results = ' <div class="panel-body"><ul class="list-tags">';
    $count = 0; // Initialize counter for limiting results
    $sl = 0;
    // Loop through each ROW in the XML
    foreach ($xml->ROW as $row) {
        // Access the attributes of the ROW element
        $model = strtolower((string)$row['model']);
        $product_name = strtolower((string)$row['product_name']);
        $serial_no = strtolower((string)$row['serial_no']);

        // Check if the search query matches the model or product_name
        if (strpos($model, $search_query) !== false || strpos($product_name, $search_query) !== false || strpos($serial_no, $search_query) !== false) {

            $stock_info = STOCK::FG_SERIAL_WISE_STOCK($row['serial_no']);

            if($stock_info['ITEM_STOCK'] > 0 ){
    
                $place = $sl++;
                $results .= '<input type="hidden" id="get_serial_or_model'.$place.'" value="'.$row['serial_no'].'">';

            $results .= '<li style="cursor: pointer;"><a  onclick="putonsearchbar(\'get_serial_or_model'.$place.'\')"><span class="fa fa-tag"></span> <b class="text-danger">'.$row['serial_no'].'</b> <b class="text-defult"> '.$row['model'].' </b><b class="text-info"> '.$row['product_name'].' </b></a></li>';

            $count++; // Increment the counter

            // Break the loop if 5 results are found
            if ($count >= 5) {
                break;
            }
        }
        }
    }

    // If no results found
    if ($results == '') {
        $results .= '<li><a ><span class="fa fa-tag"></span> <b class="text-danger">No Data Found</b></a></li>';

    }

    $results .= '</ul>
    </div>';

    // Output the results
    echo $results;



}else if ($_POST['action'] == 'dash_bord_data'){

$balance_info = FIND::CASH_VIEW($_POST['LIMIT'],'','');
$receivepayment_info = FIND::RECEIVE_PAYMENT($_POST['LIMIT'],'','');
$income_transection_info = FIND::INCOME_TRANSECTION_DONUT($_POST['LIMIT'],'','');
$expense_transection_info = FIND::EXPENSE_TRANSECTION_DONUT($_POST['LIMIT'],'','');

print json_encode(array (
    'cash_balance' => $balance_info['cash_balance'],
    'bank_balance' => $balance_info['bank_balance'],
    'mobile_balance' => $balance_info['mobile_balance'],
    'receivepayment_cash_in' => $receivepayment_info['cash_in'],
    'receivepayment_cash_out' => $receivepayment_info['cash_out'],
    'income_transection' => $income_transection_info['data'],
    'expense_transection' => $expense_transection_info['data'],

));



}else if ($_POST['action'] == 'ledger_wise_accounts'){



    $content   = '<select name="transection_head_id" id="transection_head_id" class="form-control select"  data-live-search="true"><option value="">Select One</option>';

$qry = DB::conn()->prepare("SELECT * FROM `setup_ac_head` where (`account_type`  = '".$_POST['type']."' or   `account_type`  = 'BOTH' ) AND  `ledger_id`  = '".$_POST['ledger_id']."' ");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach ($fetch_list as $fetch) {

 $content   .= ' <option value="'.$fetch['id'].'">'.$fetch['account_head'].'</option>';

} 
$content   .= '</select>';

print $content ; 



}else if($_POST['action'] == 'save_warrenty_mess_with_new_serial'){

    $check_unique_serial_no = FIND::UNIQUE_SERIAL_NO($_POST['serial_no_new']);

    if($check_unique_serial_no['mess'] == 'Unique'){

    $query1 = $conn->prepare("SELECT * FROM `purchase_item`  WHERE `serial_no` = '".$_POST['serial_no']."' "); 
    $query1->execute();
    if ($query1->rowCount() >  0)
    {
    $query = $conn->prepare("UPDATE `purchase_item` SET `serial_no` = '".$_POST['serial_no_new']."'  WHERE `serial_no` = '".$_POST['serial_no']."' ");
    $query->execute();

    }

    $query2 = $conn->prepare("SELECT * FROM `sales_invoice_item`  WHERE `serial_no` = '".$_POST['serial_no']."' "); 
    $query2->execute();
    if ($query2->rowCount() >  0)
    {
    $query = $conn->prepare("UPDATE `sales_invoice_item` SET `serial_no` = '".$_POST['serial_no_new']."'  WHERE `serial_no` = '".$_POST['serial_no']."' ");
    $query->execute();

    }

    $new_mess = "$_POST[serial_no] প্রডাক্টটি ত্রটিপূর্ণ থাকয়, প্রডাক্টটি পরিবর্তন করে $_POST[serial_no_new] প্রডাক্টটি দেওয়া হয়েছে";

     // insert old product status
     $query = $conn->exec("INSERT INTO `warrenty` 
     (
        `id`,`serial_no`, `stage`, `message`, `note`,`date`, `time`, `poster`, `last_modify`
     ) 
     VALUES
     (
     '0',
     '".$_POST['serial_no']."',
     'Previous History',
     '".$new_mess."',
     'প্রডাক্টটি ত্রটিপূর্ণ',
     '".date("Y-m-d")."',
     '".date("H:i:s a")."',
     '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
     NOW()
     )");

 // insert old product status
 $query = $conn->exec("INSERT INTO `warrenty` 
 (
    `id`,`serial_no`, `stage`, `message`, `note`,`date`, `time`, `poster`, `last_modify`
 ) 
 VALUES
 (
 '0',
 '".$_POST['serial_no_new']."',
 'Previous History',
 '".$new_mess."',
 '',
 '".date("Y-m-d")."',
 '".date("H:i:s a")."',
 '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
 NOW()
 )");

print 'Success';

    }else{

        print 'Product Not Unique';

    }

}else if($_POST['action'] == 'find_warrenty_details'){


   $details = WORKFLOW::WARRENTY_DETAILS($_POST['serial_no']);


    print json_encode(array ('content' => $details['report']));



}else if($_POST['action'] == 'save_warrenty_mess'){

// insert old product status
     $query = $conn->exec("INSERT INTO `warrenty` 
     (
     `id`,`serial_no`, `stage`, `message`, `note`,`date`, `time`, `poster`, `last_modify`
     ) 
     VALUES
     (
     '0',
     '".$_POST['serial_no']."',
     '".$_POST['stage']."',
     '".$_POST['mess']."',
     '".$_POST['note']."',
     '".date("Y-m-d")."',
     '".date("H:i:s a")."',
     '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
     NOW()
     )");
    
     print 'Success';

}else if($_POST['action'] == 'find_purchase_invoice_by_no'){

    






    $content = '';

    $content .= ' <div class="panel-body panel-body-table">
                                
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="33.33%">Invoice</th>
                    <th width="33.33%">Supplier</th>
                    <th width="33.33%">Action</th>
                </tr>
            </thead>
            <tbody>';
            // supplier id 14 is opening stock 
            $sl =1;
            $count1 = 0;
            $qry = DB::conn()->prepare("SELECT A.*, date_format(A.`invoice_date`, '%d/%m/%Y') AS `invoice_date` 
            FROM `purchase` A
            where ( A.`invoice_no` REGEXP '".$_POST['INVOICENO']."'  OR  (SELECT GROUP_CONCAT(`serial_no`) as `serila` FROM `purchase_item` where `serial_no` REGEXP '".$_POST['INVOICENO']."' AND `purchase_id` = A.`id` ) ) AND A.`supplier_id` <> '14' order by `invoice_date` DESC ");
            $qry->execute();
            $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
            if ($qry->rowCount() > 0)
            {
                foreach($fetch_list AS $fetch) {
                    $count1 = $count1+1;
                    $info_supplier = SETUP::SETUP_SUPPLIER($fetch['supplier_id']);

                $content .= '<tr><input type="text" style="display:none" id="search_invoice_'.$count1.'" value="'.$fetch['id'].'" >

                    <td>Invoice No. <strong>'.$fetch['invoice_no'].'</strong><br>Invoice Date. <strong>'.$fetch['invoice_date'].'</strong></td>
                    <td>Name: ' . $info_supplier['supplier_name'].' <br>Mobile: '.$info_supplier['mobile'].'</td>
                    <td>';


$content .= '<button type="button" class="btn btn-info btn-rounded btn-sm" id="#exampleModalCenter" onclick="modal_wihout_refresh(\'load_data_in_modal\',\'search_invoice_'.$count1.'\',\'Purches Return\');"><i class="fa fa-eye"></i></button>';

                   

                    $content .= '</td>
                </tr>';
                }                                     
            }
                $content .= '</tbody>
        </table>
    </div>
    
</div>';


    print json_encode(array ('content' => $content));


}else if ($_POST['action'] == 'find_transection_by_details'){

    $content   ='';
    if($_POST['TYPE'] == 'Bank'){

        $content   .= '<tr>
        <th >Bank Details</th>
        <td colspan="4">
        <select class="form-control select" id="transection_by_id" name = "transection_by_id"  data-live-search="true">
        <option value="">Select One</option>';
        $qry = DB::conn()->prepare("SELECT * FROM `setup_bank` where `status`  = 'Active'   ORDER BY `id` ASC");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch) { 
            $bank_details = "$fetch[account_number] :: $fetch[brunch_name] :: $fetch[bank_name]";
            $content .= '<option ';

            if($_POST['transection_by_id'] == $fetch['id']){
                $content .= ' selected="selected"';
            }else{

            }
            $content .= 'value="'.$fetch['id'].'"><b style="font-color:blue">' .$bank_details. '</b></option>';

        }
    $content .='</select>

            </select>
        </td>
       


   </tr>';


    }else if ($_POST['TYPE'] == 'Mobile-Banking'){
 
        $content   .= '<tr>
        <th >Number</th>
        <td colspan="4">
        <select class="form-control select" id="transection_by_id" name = "transection_by_id"  data-live-search="true">
        <option value="">Select One</option>';
        $qry = DB::conn()->prepare("SELECT * FROM `setup_mobile_banking` where `status`  = 'Active'   ORDER BY `id` ASC");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch) { 
            $bank_details = "$fetch[mobile_number] :: $fetch[mobile_bank_name] ";
            $content .= '<option ';
            
            if($_POST['transection_by_id'] == $fetch['id']){
                $content .= ' selected="selected"';
            }else{

            }
            $content .=' value="'.$fetch['id'].'"><b style="font-color:blue">' .$bank_details. '</b></option>';

        }
    $content .='</select>

            </select>
        </td>
          </tr>';


    }else if($_POST['TYPE'] == 'Cash'){
        $content   .= '
        
        <input type="hidden" class="form-control" id="transection_by_id" value="0" >';

    }else{
        $content   .= '';
    }


    print json_encode(array ('content' => $content));


}else if($_POST['action'] == 'delete_table_row'){

    if( $_SESSION['USER_TYPE'] == 'Admin'){

        $query = $conn->prepare("DELETE FROM `{$_POST['TABLENAME']}` WHERE `id` = '".$_POST['ID']."' "); 
        $query->execute();

        print 'Row deleted';
    }else{
        print 'Only Admin Can Delete A Data';
    }





}else if($_POST['action'] == 'get_customer_info' ){

    $info_customer  = SETUP::SETUP_CUSTOMER($_POST['customer_id']);

    $info_customer_due = FIND::CUSTOMERDUE($_POST['customer_id'],date("Y-m-d"));



    print json_encode(array ('mobile' => $info_customer['mobile'] , 'address' => $info_customer['address'] , 'customer_due' => $info_customer_due['customer_due']));



}else if($_POST['action'] == 'get_supplier_due' ){


   
    $info_due = FIND::SUPPLIER_DUE($_POST['SUPPLIERID']);
    $due = number_format((float)( $info_due['supplier_due'] ), 2, '.', '') ;
    print json_encode(array ('supplier_due' => $due));


}else if($_POST['action'] == 'BLOCK_USER' ){

    if($_POST['check_status'] == 'true'){
          $hr_status = 'Active';
    }else{
         $hr_status = 'Blocked_BY_admiN';
         $query = $conn->prepare("DELETE FROM `webpush_member` WHERE `member_id` = '".$_POST['ADMINID']."' "); 
         $query->execute();
    }

    $query1 = DB::conn()->prepare("UPDATE `admin` 

    SET
    `hr_status` = '".$hr_status."'

    WHERE `id` = '".$_POST['ADMINID']."' ");

    $query1->execute();



    print "$_POST[mess] Done";


    
    }else{
    
    
    }
    

