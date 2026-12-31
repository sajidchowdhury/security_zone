<?php
include_once("auth.php");
include_once("clean.php");
include('function_query.php');


if($_POST['action'] == 'create_user' ){

    


	if(preg_match('^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])\S*^', $_POST['user_password'])) {



		if($_POST['related_id'] == 'new_id' ){
	
			$ck_mob = DB::conn()->prepare("SELECT `username` FROM `admin` WHERE `username` = '".$_POST['user_name']."' ");
			$ck_mob->execute();
	
			if ($ck_mob->rowCount() > 0) {
				print 'User Name Taken';
	
			}else{
	
				
			$query = DB::conn()->exec("INSERT INTO `admin` 
		( 
			`id`, `employee_id`, `username`,`user_type`, `password`, `dypricpt_pass`, `brunch_id`,`date`, `time`,`poster`, `lastupdate`
		) 
		VALUES
		(
			'0',
			'".$_POST['employee_id']."',
			'".$_POST['user_name']."',
			'".$_POST['user_type']."',
			'".password_hash("$_POST[user_password]",PASSWORD_DEFAULT)."',
			'".$_POST['user_password']."',
			'".$_POST['brunch_id']."',
		'" . date("Y-m-d") . "',
		'" . date("h:i:s a") . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
		) ");
		
		
		
				if ($query) {
					echo '1' ;
				} 
				else {
					echo 'Insert Failed';
				}
		
		


			}
			}else{
		
				$ck_mob = DB::conn()->prepare("SELECT `username` FROM `admin` WHERE `username` = '".$_POST['user_name']."' AND `employee_id` <> '".$_POST['employee_id']."' ");
				$ck_mob->execute();
		
				if ($ck_mob->rowCount() > 0) {
					print 'User Name Taken';
		
				}else{

					$query = DB::conn()->prepare("UPDATE `admin` 
		
					SET
			`username` = '".$_POST['user_name']."',
			`password` = 	'".password_hash("$_POST[user_password]",PASSWORD_DEFAULT)."',
			`user_type` = '".$_POST['user_type']."',
			`dypricpt_pass` = '".$_POST['user_password']."',
			`brunch_id` = '".$_POST['brunch_id']."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
			
			
					WHERE `id` = '".$_POST['related_id']."'");
			
					$query->execute();
			
					if ($query) {
						echo '2' ;
					} 
					else {
						echo 'Update Failed';
					}
				}



		
		
			}
			
	
	} else {
	
		print 'Must be a minimum of 8 characters
		Must contain at least 1 number
		Must contain at least one uppercase character
		Must contain at least one lowercase character';
	}

    
}else if ($_POST['action'] == 'save_product'){


	$product_name= clean($_POST['product_name']);
	$category_name= clean($_POST['category_name']);
	$model= clean($_POST['model']);
	$safty_stock= clean($_POST['safty_stock']);
	$product_code= clean($_POST['product_code']);

	

	if($_POST['related_id'] == 'new_id' ){

	$query = DB::conn()->exec("INSERT INTO `setup_product` 
( 
	`id`, `code`, `product_name`, `category_name`, `model`, `safty_stock` , `date`, `time`, `poster`, `last_update`,  `status`
) 
VALUES
(
	'0',
	'".$product_code."',
	'".$product_name."',
	'".$category_name."',
	'".$model."',
	'".$safty_stock."',
    '" . date("Y-m-d") . "',
    '" . date("h:i:s a") . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
    'Done'

) ");



		if ($query) {
			echo 'Insert Success' ;
		} 
		else {
			echo 'Insert Failed';
		}



	}else{

		$query = DB::conn()->prepare("UPDATE `setup_product` 

		SET
`product_name` = '".$product_name."',
`category_name` = '".$category_name."',
`model` = '".$model."',
`safty_stock` = '".$safty_stock."',
`date` = '" . date("Y-m-d") . "',
`time` =  '" . date("h:i:s a") . "',
`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
`last_update` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'



		WHERE `id` = '".$_POST['related_id']."'");

		$query->execute();

		if ($query) {
			echo 'Update Success' ;
		} 
		else {
			echo 'Update Failed';
		}



	}
    

}else if ($_POST['action'] == 'add_cart_writeoff'){

    $product_id= clean($_POST['product_id']);
    $quantity= clean($_POST['quantity']);
    $serial_no= clean($_POST['serial_no']);
    $purches_price= clean($_POST['purches_price']);
    $sales_price= clean($_POST['sales_price']);
    $warranty= clean($_POST['warranty']);

    


        if($_POST['related_id'] == 'new_id' ){
    

            $check_unique_serial_no = FIND::UNIQUE_SERIAL_NO($serial_no);
    
            if($check_unique_serial_no['mess'] == 'Unique'){


            $query = DB::conn()->exec("INSERT INTO `purchase_item` 
            ( 
                `id`, `product_id`, `serial_no`, `quantity`, `purches_price`, `sales_price`, `warranty`, `date`, `time`, `poster`, `lastupdate`, `item_type` 
            ) 
            VALUES
            (
            '0',
            '".$product_id."',
            '".$serial_no."',
            '".$quantity."',
            '".$purches_price."',
            '".$sales_price."',
            '".$warranty."',
            '" . date("Y-m-d") . "',
            '" . date("h:i:s a") . "',
            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
            'Opening Stock'
            
            
            ) ");
            
            
            
                if ($query) {
                    $mess = 'Insert Success';
                } 
                else {
                    $mess = 'Insert Failed';
                }
            
            
            }else{


                $mess = $check_unique_serial_no['mess'];
                }


            
            }else{
            
        
                
                $query = DB::conn()->prepare("UPDATE `purchase_item` 
            
                SET
                `product_id` = '".$product_id."',
                `serial_no` = '".$serial_no."',
                `quantity` = '".$quantity."',
                `purches_price` = '".$purches_price."',
                `sales_price` = '".$sales_price."',
                `warranty` = '".$warranty."',
                `date` = '" . date("Y-m-d") . "',
                `time` =  '" . date("h:i:s a") . "',
                `poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
                `lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
            
            
                WHERE `id` = '".$_POST['related_id']."'");
            
                $query->execute();
            
                if ($query) {
                    $mess = 'Update Success' ;
                } 
                else {
                    $mess = 'Update Failed';
                }
            
            
            
            }



    print json_encode(array ('mess' => $mess));

}else if ($_POST['action'] == 'add_local_purches'){



$product_id= clean($_POST['product_id']);
$quantity= clean($_POST['quantity']);
$purches_price= clean($_POST['purches_price']);
$sales_price= clean($_POST['sales_price']);
$serial_no= clean($_POST['serial_no']);
$warranty= clean($_POST['warranty']);
$related_product_id= clean($_POST['related_product_id']);
$related_id= clean($_POST['related_id']);


$related_product_id= clean($_POST['related_product_id']);

if($related_product_id == 'new_id'){
	$check_unique_serial_no = FIND::UNIQUE_SERIAL_NO($serial_no);

}
    
if($related_id == 'new_id'){

	if( $related_product_id == 'new_id'  ){

		if($check_unique_serial_no['mess'] == 'Unique'){
		
			$query = DB::conn()->exec("INSERT INTO `purchase_item` 
		( 
			`id`,`product_id`, `serial_no`, `quantity`, `purches_price`, `sales_price`, `warranty`, `date`, `time`, `poster`, `lastupdate`
		) 
		VALUES
		(
		'0',
		'".$product_id."',
		'".$serial_no."',
		'".$quantity."',
		'".$purches_price."',
		'".$sales_price."',
		'".$warranty."',
		'" . date("Y-m-d") . "',
			'" . date("h:i:s a") . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
		
		) ");
		
		
		
			if ($query) {
				$mess =  'Insert Success';
			} 
			else {
				$mess =  'Insert Failed';
			}
			
		}else{
	
			$mess =  $check_unique_serial_no['mess'];
	
		}
	
	
	}else{
	
		$query = DB::conn()->prepare("UPDATE `purchase_item` 
		
			SET
			`product_id` = '".$product_id."',
			`quantity` = '".$quantity."',
			`sales_price` = '".$sales_price."',
			`warranty` = '".$warranty."',
			`purches_price` = '".$purches_price."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
		
			WHERE `id` = '".$related_product_id."'");
		
			$query->execute();
		
			if ($query) {
				$mess = 'Update Success' ;
			} 
			else {
				$mess = 'Update Failed';
			}
		
	
	}
	

}else{

	if( $related_product_id == 'new_id'  ){

		if($check_unique_serial_no['mess'] == 'Unique'){
		
			$query = DB::conn()->exec("INSERT INTO `purchase_item` 
		( 
			`id`,`product_id`,`purchase_id`, `serial_no`, `quantity`, `purches_price`, `sales_price`, `warranty`, `date`, `time`, `poster`, `lastupdate`,`status`
		) 
		VALUES
		(
		'0',
		'".$product_id."',
		'".$related_id."',
		'".$serial_no."',
		'".$quantity."',
		'".$purches_price."',
		'".$sales_price."',
		'".$warranty."',
		'" . date("Y-m-d") . "',
		'" . date("h:i:s a") . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
		'Done'
	
		
		) ");
		
		
		
			if ($query) {
				$mess =  'Insert Success';
			} 
			else {
				$mess =  'Insert Failed';
			}
			
		}else{
	
			$mess =  $check_unique_serial_no['mess'];
	
		}
	
	
	}else{
	
		$query = DB::conn()->prepare("UPDATE `purchase_item` 
		
			SET
			`product_id` = '".$product_id."',
			`quantity` = '".$quantity."',
			`sales_price` = '".$sales_price."',
			`warranty` = '".$warranty."',
			`purches_price` = '".$purches_price."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
		
			WHERE `id` = '".$related_product_id."'");
		
			$query->execute();
		
			if ($query) {
				$mess = 'Update Success' ;
			} 
			else {
				$mess = 'Update Failed';
			}
		
	
	}
	

}





    print json_encode(array ('mess' => $mess));


}else if ($_POST['action'] == 'final_local_purches'){


    // All-or-nothing completion: every write below commits together, or nothing is saved
    // and the real database error is returned to the browser instead of a silent HTTP 500.
    try{
        DB::conn()->beginTransaction();

        $supplier_id= clean($_POST['supplier_id']);
        $supplier_bill_no= clean($_POST['supplier_bill_no']);
        $total_vat_cost= clean($_POST['total_vat_cost']);
        $pay_supplier= clean($_POST['pay_supplier']);
        $total_transport_cost= clean($_POST['total_transport_cost']);
        $invoice_date = date("Y-m-d", strtotime($_POST['invoice_date']));
        $related_id= clean($_POST['related_id']);


   if($related_id == 'new_id' ){


 $prepaire_table = SETUP::SETUP_CODE_INSERT_DATA('purchase');
 $purchase_id = $prepaire_table['last_id'] ; 


		if($pay_supplier > 0 ){

		$TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA('account_transection');
        $transection_id = $TRANSECTIONE['last_id'] ; 



		$query3 = DB::conn()->prepare("SELECT *  FROM `purchase`   where `id` = '".$purchase_id."'  ");
		$query3->execute();
		$fetch_ck12 = $query3->fetch(PDO::FETCH_ASSOC);

		if(!empty($fetch_ck12['note'])){ $note = $fetch_ck12['note'];}else{ $note = '';}
		if(!empty($fetch_ck12['invoice_no'])){ $invoice_no = $fetch_ck12['invoice_no'];}else{ $invoice_no = '';}


		$note2 =  "$note $invoice_no ";

		ACCOUNT::MAKE_TRANSECTION('Supplier',$supplier_id,44,$note2,$pay_supplier,$transection_id,'Local Purchase',$invoice_date);

    
		}else{
			 $transection_id = NULL ;
		}

	// NULL must be written as SQL NULL, not '' - strict SQL mode rejects '' for an INT column
	$transection_id_sql = ($transection_id === NULL || $transection_id === '') ? 'NULL' : "'".$transection_id."'";


	$query1 = DB::conn()->prepare("UPDATE `purchase`

	SET

	`status` = 'Done',
	`supplier_id` = '".$supplier_id."',
	`supplier_bill_no` = '".$supplier_bill_no."',
    `vat_cost` = '".$total_vat_cost."',
	`transport_cost` = '".$total_transport_cost."',
	`invoice_date` = '".$invoice_date."',
	`transection_id` = ".$transection_id_sql.",
	`date` = '" . date("Y-m-d") . "',
	`time` =  '" . date("h:i:s a") . "',
	`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
	
	WHERE  `id` = '".$purchase_id."'  ");
	
	$query1->execute();

    $query2 = DB::conn()->prepare("UPDATE `purchase_item` 
	
	SET
	`status` = 'Done',
	`purchase_id` = '".$purchase_id."',
	`date` = '" . date("Y-m-d") . "',
	`time` =  '" . date("h:i:s a") . "',
	`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'

	WHERE `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `status` = 'Pending' ");
	
	$query2->execute();



	 $last_id = $purchase_id ; 


	     if($query1){
        $mess = 'Insert Success';
    }else{
        $mess = 'Failed';
    }
    



   }else{


$query3 = DB::conn()->prepare("SELECT *  FROM `purchase`   where `id` = '".$related_id."'  ");
$query3->execute();
$fetch_ck12 = $query3->fetch(PDO::FETCH_ASSOC);



if(!empty($fetch_ck12['transection_id'])){

$transection_id = $fetch_ck12['transection_id'] ; 

if($pay_supplier > 0 ){

$query2 = DB::conn()->prepare("UPDATE `account_transection` SET `out_amount` = '".$pay_supplier."' WHERE  `id` = '".$transection_id."'  ");
$query2->execute();

}


}else{

		if($pay_supplier > 0 ){

		$TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA('account_transection');
        $transection_id = $TRANSECTIONE['last_id'] ; 
		

		if(!empty($fetch_ck12['note'])){ $note = $fetch_ck12['note'];}else{ $note = '';}
		if(!empty($fetch_ck12['supplier_id'])){ $supplier_id = $fetch_ck12['supplier_id'];}else{ $supplier_id = '';}
		if(!empty($fetch_ck12['invoice_no'])){ $invoice_no = $fetch_ck12['invoice_no'];}else{ $invoice_no = '';}


		$note2 =  "$note $invoice_no ";

		ACCOUNT::MAKE_TRANSECTION('Supplier',$supplier_id,44,$note2,$pay_supplier,$transection_id,'Local Purchase',$invoice_date);

	}else{

		$transection_id = NULL ;

	}


}

	// NULL must be written as SQL NULL, not '' - strict SQL mode rejects '' for an INT column
	$transection_id_sql = ($transection_id === NULL || $transection_id === '') ? 'NULL' : "'".$transection_id."'";

	$query1 = DB::conn()->prepare("UPDATE `purchase`

	SET

	`supplier_id` = '".$supplier_id."',
	`supplier_bill_no` = '".$supplier_bill_no."',
	`vat_cost` = '".$total_vat_cost."',
	`transport_cost` = '".$total_transport_cost."',
	`transection_id` = ".$transection_id_sql.",
	`invoice_date` = '".$invoice_date."',
	`date` = '" . date("Y-m-d") . "',
	`time` =  '" . date("h:i:s a") . "',
	`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'

	WHERE  `id` = '".$related_id."'  ");

	$query1->execute();



 $last_id = $related_id ; 

     if($query1){
        $mess = 'Insert Success';
    }else{
        $mess = 'Failed';
    }
    


   }

        DB::conn()->commit();
	print json_encode(array ('mess' => $mess , 'last_id' => $last_id));

    }catch (Throwable $e){
        if (DB::conn() && DB::conn()->inTransaction()) { DB::conn()->rollBack(); }
        print json_encode(array ('mess' => 'Server error: '.$e->getMessage() , 'last_id' => 0));
    }


}else if($_POST['action'] == 'final_sales_invocie' ){


	$related_id= clean($_POST['related_sales_id']);

	$is_it_new_customer= clean($_POST['is_it_new_customer']);
	$discount= clean($_POST['discount']);
	$transport_cost= clean($_POST['transport_cost']);
	$total_vat_cost= clean($_POST['total_vat_cost']);
	$receive_now= clean($_POST['receive_now']);
    $invoice_date = date("Y-m-d", strtotime($_POST['invoice_date']));

    $new_customerName= clean($_POST['new_customerName']);
	$mobile= clean($_POST['mobile']);
	$address= clean($_POST['address']);


	if($related_id == 'New' ){ //  insert sales recored
	 
	
		if($is_it_new_customer == 'YES'){ // if new customer 

			$ck_mob = DB::conn()->prepare("SELECT `mobile`,`customer_name` FROM `setup_customer` WHERE `mobile` = '".$mobile."' ");
			$ck_mob->execute();
			if ($ck_mob->rowCount() > 0) {
				$fetch_ck = $ck_mob->fetch(PDO::FETCH_ASSOC);
				$check='NO';
			}else{
	
				$prepaire_cus_table = SETUP::SETUP_CODE_INSERT_DATA('setup_customer');
				$customer_id= clean($prepaire_cus_table['last_id']);
	
				$query = DB::conn()->prepare("UPDATE `setup_customer` 
	
				SET
				`customer_name` = '".$new_customerName."',
				`customer_type` = 'Wholesale',
				`shop_name` = '".$new_customerName."',
				`address` = '".$address."',
				`mobile` = '".$mobile."',
				`creadit_limit` = '5000000',
				`email` = '',
				`date` = '" . date("Y-m-d") . "',
				`time` =  '" . date("h:i:s a") . "',
				`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
				`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
				`status` = 'Done'
	
	
				WHERE `id` = '".$customer_id."'");
				$query->execute();
				$check='YES';
	
			}
	
	
		 }else{ // if old customer 
			$customer_id= clean($_POST['customer_id']);
			$check='YES';
		 }

		 

 if($check =='YES'){


	if($receive_now > 0 ){

	   $TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA('account_transection');
	   $transection_id = $TRANSECTIONE['last_id'];
	   ACCOUNT::MAKE_TRANSECTION('Customer',$customer_id,'66','Invoice wise receive',$receive_now,$transection_id,'Sales Entry',$invoice_date);

   
   }else{
		$transection_id = "NULL" ;
   }


$prepaire_table = SETUP::SETUP_CODE_INSERT_DATA('sales_invoice');
$sales_inv_id = $prepaire_table['last_id'] ; 

$query1 = DB::conn()->prepare("UPDATE `sales_invoice` 
    SET
    `customer_id` = :customer_id,
    `brunch_id` = :brunch_id,
    `discount` = :discount,
    `invoice_date` = :invoice_date,
    `transport_cost` = :transport_cost,
    `total_vat_cost` = :total_vat_cost,
    `transection_id` = IF(:transection_id = 'NULL', NULL, :transection_id),
    `poster` = :poster,
    `status` = 'Done'
    WHERE  `id` = :sales_inv_id");

// Bind parameters
$query1->bindParam(':customer_id', $customer_id);
$query1->bindParam(':brunch_id', $_SESSION['SZ_USER_BRUNCH']);
$query1->bindParam(':discount', $discount);
$query1->bindParam(':invoice_date', $invoice_date);
$query1->bindParam(':transport_cost', $transport_cost);
$query1->bindParam(':total_vat_cost', $total_vat_cost);
$query1->bindParam(':transection_id', $transection_id);
$query1->bindParam(':poster', $_SESSION['SECURITYZONE_SESS_MEMBER_ID']);
$query1->bindParam(':sales_inv_id', $sales_inv_id);

// Execute the query
$query1->execute();



$query2 = DB::conn()->prepare("UPDATE `sales_invoice_item` 

SET
`sales_invoice_id` = '".$sales_inv_id."',
`status` = 'Done'
WHERE  `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."' AND `status` = 'Pending'  ");

$query2->execute();


   
   
$last_id = $sales_inv_id ;  

   if($query1){
		$mess = "New Invoice Created";
		$reload = 1;
   }else{
	   $mess = "Somthing wrong";
	   $reload = 0;

   }


}else{
$mess = 'This mobile number Assain with Mr.' . $fetch_ck['customer_name'];
$reload = 0;
$last_id = '' ; 
}
	


}else{

	$customer_id= clean($_POST['customer_id']);


	$query3 = DB::conn()->prepare("SELECT *  FROM `sales_invoice`   where `id` = '".$related_id."'  ");
	$query3->execute();
	$fetch_ck12 = $query3->fetch(PDO::FETCH_ASSOC);
	
	if(!empty($fetch_ck12['transection_id'])){ // if alredy have a transection id
	
	$transection_id = $fetch_ck12['transection_id'] ; 
	
	if($receive_now > 0 ){ 
	
	$query2 = DB::conn()->prepare("UPDATE `account_transection` SET `in_amount` = '".$receive_now."' WHERE  `id` = '".$transection_id."'  ");
	$query2->execute();
	
	}
	
	
	}else{ // if dont have a transection id
	
			if($receive_now > 0 ){
	
			$TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA('account_transection');
			$transection_id = $TRANSECTIONE['last_id'] ; 
			
			if(!empty($fetch_ck12['note'])){ $note = $fetch_ck12['note'];}else{ $note = '';}
			if(!empty($fetch_ck12['customer_id'])){ $customer_id = $fetch_ck12['customer_id'];}else{ $customer_id = '';}
			if(!empty($fetch_ck12['invoice_no'])){ $invoice_no = $fetch_ck12['invoice_no'];}else{ $invoice_no = '';}
	
	
			$note2 =  "$note $invoice_no ";
	
		ACCOUNT::MAKE_TRANSECTION('Customer',$customer_id,'66',$ac_note,$receive_now,$transection_id,'Sales Entry',$invoice_date);
	
		}else{
	
			$transection_id = NULL ; 
	
		}
	
	
	}

	// NULL must be written as SQL NULL, not '' - strict SQL mode rejects '' for an INT column
	$transection_id_sql = ($transection_id === NULL || $transection_id === '') ? 'NULL' : "'".$transection_id."'";

	$query1 = DB::conn()->prepare("UPDATE `sales_invoice`

	SET
	`customer_id` = '".$customer_id."',
	`brunch_id` =   '" . $_SESSION['SZ_USER_BRUNCH'] . "',
	`discount` ='".$discount."',
	`invoice_date` ='".$invoice_date."',
	`transport_cost` ='".$transport_cost."',
	`total_vat_cost` ='".$total_vat_cost."',
	`transection_id` = ".$transection_id_sql.",
	`poster` ='" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`status` = 'Done'

	WHERE  `id` = '".$related_id."'  ");
	
	$query1->execute();


	$mess = 'Update Success';
	$reload = 1;
	$last_id = $related_id ; 	


}

		

	print json_encode(array ('reload' => $reload, 'mess' => $mess ,'last_id' => $last_id ));


}else if($_POST['action'] == 'add_cart_sales_invocie' ){

	
	$search_serial_no= clean($_POST['search_serial_no']);
	$sales_price= clean($_POST['sales_price']);
	$quantity = clean($_POST['quantity']);
	$warrenty = clean($_POST['warrenty']);
	$product_id = clean($_POST['product_id']);
	$related_sales_item_id = clean($_POST['related_sales_item_id']);
	$related_id = clean($_POST['related_id']);


	if($related_id == 'New'){ 

		if( $related_sales_item_id == 'New'  ){

			$query = DB::conn()->prepare("SELECT *  FROM `sales_invoice_item`  where `serial_no` = '".$search_serial_no."' AND `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."' AND `status` = 'Pending' ORDER BY `id` DESC");
        $query->execute();
        $count = $query->rowCount();

		if($count > 0 ){
			print "This product alredy in cart";
		}else{

			$query = DB::conn()->exec("INSERT INTO `sales_invoice_item` 
		( 
			`id`, `serial_no`, `product_id`,`quantity`, `sales_price`,`warrenty`, `brunch_id`, `poster`, `date`, `time`, `lastupdate`
		
		) 
		VALUES
		(
			'0',
			'".$search_serial_no."',
            '".$product_id."',
			'".$quantity."',
			'".$sales_price."',
            '".$warrenty."',
			'" . $_SESSION['SZ_USER_BRUNCH'] . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			'" . date("Y-m-d") . "',
			'" . date("h:i:s a") . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		) ");


		print "Add Cart Success";

		}



		}else{

			$query = DB::conn()->prepare("UPDATE `sales_invoice_item` 

			SET
		
			`serial_no` = '".$search_serial_no."',
			`product_id` = '".$product_id."',
			`quantity` = '".$quantity."',
			`sales_price` = '".$sales_price."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
			WHERE `id` = '".$related_sales_item_id."'");
		
			$query->execute();
	
			print "Update Success";

		}

	}else{

		if( $related_sales_item_id == 'New'  ){

			$query = DB::conn()->prepare("SELECT *  FROM `sales_invoice_item`  where `serial_no` = '".$search_serial_no."' AND `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."' AND `status` = 'Pending' ORDER BY `id` DESC");
        $query->execute();
        $count = $query->rowCount();

		if($count > 0 ){
			print "This product alredy in cart";
		}else{

			$query = DB::conn()->exec("INSERT INTO `sales_invoice_item` 
		( 
			`id`, `serial_no`,`sales_invoice_id`, `product_id`,`quantity`, `sales_price`,`warrenty`, `brunch_id`, `poster`, `date`, `time`, `lastupdate`,`status`
		
		) 
		VALUES
		(
			'0',
			'".$search_serial_no."',
			'".$related_id."',
            '".$product_id."',
			'".$quantity."',
			'".$sales_price."',
            '".$warrenty."',
			'" . $_SESSION['SZ_USER_BRUNCH'] . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			'" . date("Y-m-d") . "',
			'" . date("h:i:s a") . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
			'Done'
		) ");


		print "Add Cart Success";

		}


		
		}else{
		
			$query = DB::conn()->prepare("UPDATE `sales_invoice_item` 

			SET
		
			`serial_no` = '".$search_serial_no."',
			`product_id` = '".$product_id."',
			`quantity` = '".$quantity."',
			`sales_price` = '".$sales_price."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
		
			WHERE `id` = '".$related_sales_item_id."'");
		
			$query->execute();
	
			print "Update Success";
		
		}
		



	}

}else if($_POST['action'] == 'update_sales_cart_data' ){


	$my_array = json_decode($_POST['today_data'], true);

for ($x = 0; $x < $_POST['total_item']; $x++) {

  
	$query = DB::conn()->prepare("UPDATE `sales_invoice_item` 

			SET
		
			`sales_price` = '".$my_array[$x]['element2']['salesPrice']."'
	
			WHERE `id` = '".$my_array[$x]['element2']['salesId']."'");
		
			$query->execute();  
  }

  print "Update Success";
  
  
  
}else if ($_POST['action'] == 'save_expense_transection') {

    try {

        // -----------------------------------------
        // 1. Read submitted values safely
        // -----------------------------------------

        $related_id = $_POST['related_id'] ?? '';

        $transection_type = 'EXPENSE';

        $transection_head_id = clean($_POST['transection_head_id'] ?? '');
        $amount = clean($_POST['receive_now'] ?? '0');

        $transection_by = clean($_POST['transection_by'] ?? '');
        $transection_by_id = clean($_POST['transection_by_id'] ?? '');

        $transection_to = clean($_POST['transection_to'] ?? '');
        $transection_to_id = clean($_POST['transection_to_id'] ?? '');

        $note = clean($_POST['note'] ?? '');
        $data_inserted_from = clean($_POST['data_inserted_from'] ?? '');
        $ledger_id = clean($_POST['ledger_id'] ?? '');

        // -----------------------------------------
        // 2. Validate payment method and account
        // -----------------------------------------

        if ($transection_by === 'Cash') {

            $transection_by_id = '0';

        } elseif (in_array(
            $transection_by,
            ['Bank', 'Mobile-Banking'],
            true
        )) {

            if (
                $transection_by_id === '' ||
                !ctype_digit((string)$transection_by_id) ||
                (int)$transection_by_id <= 0
            ) {
                throw new Exception('Please select a valid payment account.');
            }

        } else {

            throw new Exception('Invalid payment method.');
        }

        // -----------------------------------------
        // 3. Validate required fields and amount
        // -----------------------------------------

        if ($related_id === '') {
            throw new Exception('Transaction reference is missing.');
        }

        if ($transection_head_id === '') {
            throw new Exception('Expense head is required.');
        }

        if ($transection_to_id === '') {
            throw new Exception('Expense category or recipient is required.');
        }

        if (!is_numeric($amount) || (float)$amount <= 0) {
            throw new Exception('Please enter a valid expense amount.');
        }

        // -----------------------------------------
        // 4. Insert new or update existing expense
        // -----------------------------------------

        if ($related_id === 'new_id') {

            $TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA(
                'account_transection'
            );

            $CODE = $TRANSECTIONE['related_code'];
            $id = $TRANSECTIONE['last_id'];

            $query = DB::conn()->prepare("
                UPDATE `account_transection`
                SET
                    `transection_type` = '".$transection_type."',
                    `ledger_id` = '".$ledger_id."',
                    `transection_head_id` = '".$transection_head_id."',
                    `transection_to` = '".$transection_to."',
                    `transection_to_id` = '".$transection_to_id."',
                    `transection_by` = '".$transection_by."',
                    `transection_by_id` = '".$transection_by_id."',
                    `note` = '".$note."',
                    `status` = 'Done',
                    `transection_date` = '".date("Y-m-d")."',
                    `out_amount` = '".$amount."',
                    `data_inserted_from` = '".$data_inserted_from."',
                    `date` = '".date("Y-m-d")."',
                    `time` = '".date("h:i:s a")."',
                    `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                    `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                    `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                WHERE `id` = '".$id."'
            ");

            $query->execute();

            echo 'Insert Success';

        } else {

            $CODE = $_POST['code'] ?? '';
            $id = $related_id;

            $query = DB::conn()->prepare("
                UPDATE `account_transection`
                SET
                    `transection_type` = '".$transection_type."',
                    `ledger_id` = '".$ledger_id."',
                    `transection_head_id` = '".$transection_head_id."',
                    `transection_to` = '".$transection_to."',
                    `transection_to_id` = '".$transection_to_id."',
                    `transection_by` = '".$transection_by."',
                    `transection_by_id` = '".$transection_by_id."',
                    `note` = '".$note."',
                    `transection_date` = '".date("Y-m-d")."',
                    `out_amount` = '".$amount."',
                    `date` = '".date("Y-m-d")."',
                    `time` = '".date("h:i:s a")."',
                    `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                    `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                    `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                WHERE `id` = '".$id."'
            ");

            $query->execute();

            echo 'Update Success';
        }

    } catch (Throwable $e) {

        error_log('Expense Transaction Error: '.$e->getMessage());

        echo 'Server error: '.$e->getMessage();
    }


}else if ($_POST['action'] == 'save_supplier'){






	$supplier_name= clean($_POST['supplier_name']);
	$address= clean($_POST['address']);
	$mobile= clean($_POST['mobile']);
	$owner_name= clean($_POST['owner_name']);
	$email= clean($_POST['email']);


			if($_POST['related_id'] == 'new_id' ){


				
					$CODE = SETUP::SETUP_CODE('setup_supplier');
					$relared_code = 	$CODE['code'];

				$query = DB::conn()->exec("INSERT INTO `setup_supplier` 
			( 
				`id`,`code`, `supplier_name`, `address`, `mobile`, `owner_name`, `email`, `date`, `time`, `poster`, `lastupdate`,`status`
			) 
			VALUES
			(
				'0',
				'".$relared_code."',
				'".$supplier_name."',
				'".$address."',
				'".$mobile."',
				'".$owner_name."',
				'".$email."',
			'" . date("Y-m-d") . "',
			'" . date("h:i:s a") . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
			'Done'
			
			) ");
			
			
			
					if ($query) {
						echo 'Insert Success' ;
					} 
					else {
						echo 'Insert Failed';
					}
			
			
				
				}else{
			
					$query = DB::conn()->prepare("UPDATE `setup_supplier` 
			
					SET
			`supplier_name` = '".clean($supplier_name)."',
			`address` = '".clean($address)."',
			`mobile` = '".clean($mobile)."',
			`owner_name` = '".clean($owner_name)."',
			`email` = '".clean($email)."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
			
			
					WHERE `id` = '".$_POST['related_id']."'");
			
					$query->execute();
			
					if ($query) {
						echo 'Update Success' ;
					} 
					else {
						echo 'Update Failed';
					}
			
			
			
				}
				
		



}else if ($_POST['action'] == 'save_customer'){


	$customer_name= clean($_POST['customer_name']);
	$address= clean($_POST['address']);
	$mobile= clean($_POST['mobile']);
	$email= clean($_POST['email']);
	$customer_type= clean($_POST['customer_type']);
	$creadit_limit = clean($_POST['creadit_limit']);
	$shop_name= clean($_POST['shop_name']);


	if( $creadit_limit != 50000 &&  $_SESSION['USER_TYPE'] != 'Admin'){
	
		print 'Only Admin can change creadit limit....';
	}else{
		
		if(preg_match('/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im', $mobile)) {





			if($_POST['related_id'] == 'new_id' ){

				$ck_mob = DB::conn()->prepare("SELECT `mobile`,`customer_name` FROM `setup_customer` WHERE `mobile` = '".$mobile."' ");
				$ck_mob->execute();

				if ($ck_mob->rowCount() > 0) {
					$fetch_ck = $ck_mob->fetch(PDO::FETCH_ASSOC);
                    print 'This mobile number Assain with Mr.' . $fetch_ck['customer_name'];

				}else{

                $prepaire_table = SETUP::SETUP_CODE_INSERT_DATA('setup_customer');

				$query = DB::conn()->prepare("UPDATE `setup_customer` 

				SET
				`customer_name` = '".clean($customer_name)."',
				`customer_type` = '".clean($customer_type)."',
				`shop_name` = '".clean($shop_name)."',
				`address` = '".clean($address)."',
				`mobile` = '".clean($mobile)."',
				`creadit_limit` = '".clean($creadit_limit)."',
				`email` = '".clean($email)."',
				`date` = '" . date("Y-m-d") . "',
				`time` =  '" . date("h:i:s a") . "',
				`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
				`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "',
				`status` = 'Done'


				WHERE `id` = '".$prepaire_table['last_id']."'");
				$query->execute();

			
			
					if ($query) {
						echo 'Insert Success' ;
					} 
					else {
						echo 'Insert Failed';
					}
			
			
				}
				}else{
			
					$query = DB::conn()->prepare("UPDATE `setup_customer` 
			
					SET
			`customer_name` = '".clean($customer_name)."',
			`customer_type` = '".clean($customer_type)."',
			`shop_name` = '".clean($shop_name)."',
			`address` = '".clean($address)."',
			`mobile` = '".clean($mobile)."',
			`creadit_limit` = '".clean($creadit_limit)."',
			`email` = '".clean($email)."',
			`date` = '" . date("Y-m-d") . "',
			`time` =  '" . date("h:i:s a") . "',
			`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
			`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
			
			
					WHERE `id` = '".$_POST['related_id']."'");
			
					$query->execute();
			
					if ($query) {
						echo 'Update Success' ;
					} 
					else {
						echo 'Update Failed';
					}
			
			
			
				}
				
		
		} else {




		print 'Phone number not valid';
		}
  

	}

}else if ($_POST['action'] == 'update_return_fg_local_purches'){


	for($count=0; $count<$_POST["total_item"]; $count++)

	{

			
			$statement = DB::conn()->prepare("INSERT INTO `purches_return` 
			(   `purchase_id`, `product_id`,`supplier_id`, `serial_no`, `quantity`, `purches_price`, `date`, `time`, `poster`, `lastupdate`)
			VALUES (:purchase_id, :product_id, :supplier_id, :serial_no, :quantity, :purches_price, :date, :time, :poster, :lastupdate )
			");
			
			$statement->execute(
			  array(
				':purchase_id'               =>  $_POST['id'],
				':product_id'               =>   trim($_POST["id"]),
				':supplier_id'               =>   trim($_POST["supplier_id"]),
				':serial_no'           =>  trim($_POST["serial_no"][$count]),
				':quantity'           =>  trim($_POST["return_now"][$count]),
				':purches_price'           =>  trim($_POST["purches_price"][$count]),
				':date'           =>  date("Y-m-d"),
                ':time'           =>  date("h:i:s a"),
				':poster'           =>   $_SESSION['SECURITYZONE_SESS_MEMBER_ID'],
				':lastupdate'           =>  $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] 
                
			
			
			  )
			);


		

	
	}

	print "Report Updated";
}else if ($_POST['action'] == 'final_writeoff'){



    $supplier_id= 14;
    $supplier_bill_no= 'Opening stock' .  date("d-m-Y");
    $total_vat_cost= 0.00;
    $total_transport_cost= 0.00;
        
    $prepaire_table = SETUP::SETUP_CODE_INSERT_DATA('purchase');


	$query1 = DB::conn()->prepare("UPDATE `purchase` 
	
	SET

	`status` = 'Done',
	`supplier_id` = '".$supplier_id."',
	`supplier_bill_no` = '".$supplier_bill_no."',
    `vat_cost` = '".$total_vat_cost."',
	`transport_cost` = '".$total_transport_cost."',
	`invoice_date` ='" . date("Y-m-d") . "',
    `status` = 'Done',
	`date` = '" . date("Y-m-d") . "',
	`time` =  '" . date("h:i:s a") . "',
	`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
	
	WHERE  `id` = '".$prepaire_table['last_id']."'  ");
	
	$query1->execute();

    $query2 = DB::conn()->prepare("UPDATE `purchase_item` 
	
	SET
	`status` = 'Done',
	`purchase_id` = '".$prepaire_table['last_id']."',
	`date` = '" . date("Y-m-d") . "',
	`time` =  '" . date("h:i:s a") . "',
	`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
	`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'

	WHERE `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."' AND `status` = 'Pending' AND  `item_type` = 'Opening Stock' ");
	
	$query2->execute();


    if($query1){
        $mess = 'Insert Success';
    }else{
        $mess = 'Failed';
    }
    


	

	print json_encode(array ('mess' => $mess , 'last_id' => $prepaire_table['last_id']));

}else if($_POST['action'] == 'save_bank' ){


    



	$bank_name= clean($_POST['bank_name']);
	$brunch_name= clean($_POST['brunch_name']);
	$account_number= clean($_POST['account_number']);
	$account_name= clean($_POST['account_name']);
	$description= clean($_POST['description']);
	$status= clean($_POST['status']);

  

	if($_POST['related_id'] == 'new_id' ){

	$query = DB::conn()->exec("INSERT INTO `setup_bank` 
( 
	`id`, `bank_name`, `brunch_name`, `account_number`, `account_name`, `description`, `status`, `date`, `time`, `poster`, `lastupdate`

) 
VALUES
(
	'0',
	'".$bank_name."',
    '".$brunch_name."',
    '".$account_number."',
	'".$account_name."',
	'".$description."',
	'".$status."',
	'" . date("Y-m-d") . "',
    '" . date("h:i:s a") . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
) ");



		if ($query) {
			echo 'Insert Success' ;
		} 
		else {
			echo 'Insert Failed';
		}



	}else{

		$query = DB::conn()->prepare("UPDATE `setup_bank` 

		SET
		`bank_name` = '".$bank_name."',
        `brunch_name` = '".$brunch_name."',
        `account_number` = '".$account_number."',
        `account_name` = '".$account_name."',
        `description` = '".$description."',
		`status` = '".$status."',
		`date` = '" . date("Y-m-d") . "',
		`time` =  '" . date("h:i:s a") . "',
		`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'


		WHERE `id` = '".$_POST['related_id']."'");

		$query->execute();

		if ($query) {
			echo 'Update Success' ;
		} 
		else {
			echo 'Update Failed';
		}



	}

}else if($_POST['action'] == 'save_mobile_bank' ){



	



	$mobile_bank_name= clean($_POST['mobile_bank_name']);
	$mobile_number= clean($_POST['mobile_number']);
	$description= clean($_POST['description']);
	$status= clean($_POST['status']);

  

	if($_POST['related_id'] == 'new_id' ){

	$query = DB::conn()->exec("INSERT INTO `setup_mobile_banking` 
( 
	`id`, `mobile_bank_name`, `mobile_number`, `description`, `status`, `date`, `time`, `poster`, `lastupdate`

) 
VALUES
(
	'0',
	'".$mobile_bank_name."',
    '".$mobile_number."',
	'".$description."',
	'".$status."',
	'" . date("Y-m-d") . "',
    '" . date("h:i:s a") . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
    '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
) ");



		if ($query) {
			echo 'Insert Success' ;
		} 
		else {
			echo 'Insert Failed';
		}



	}else{

		$query = DB::conn()->prepare("UPDATE `setup_mobile_banking` 

		SET
		`mobile_bank_name` = '".$mobile_bank_name."',
        `mobile_number` = '".$mobile_number."',
        `description` = '".$description."',
		`status` = '".$status."',
		`date` = '" . date("Y-m-d") . "',
		`time` =  '" . date("h:i:s a") . "',
		`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'


		WHERE `id` = '".$_POST['related_id']."'");

		$query->execute();

		if ($query) {
			echo 'Update Success' ;
		} 
		else {
			echo 'Update Failed';
		}



	}


}else if($_POST['action'] == 'save_ac_head' ){


	$account_head= clean($_POST['account_head']);
	$account_type= clean($_POST['account_type']);
	$description= clean($_POST['description']);
	$status= clean($_POST['status']);
    $ladger_head= clean($_POST['ladger_head']);
	$parent_id= clean($_POST['parent_id']);


    if($parent_id == 'New_Parent'){

           
    $lc_fetch = DB::conn()->prepare("SELECT * FROM `setup_ladger_head` WHERE `name` = '".$ladger_head."' ");
	$lc_fetch->execute();
	if ($lc_fetch->rowCount() > 0){

      $mess = 'Duplicate Ladger Head Found';


    }else{


        $query = DB::conn()->exec("INSERT INTO `setup_ladger_head` 
        ( 
            `id`,`name`, `date`, `time`, `poster`, `lastupdate`
        
        ) 
        VALUES
        (
            '0',
            '".$ladger_head."',
            '" . date("Y-m-d") . "',
            '" . date("h:i:s a") . "',
            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
        ) ");
        

        $mess = 'Leadger Created';


    }


    }else{

	if($_POST['related_id'] == 'new_id' ){
    

	$query = DB::conn()->exec("INSERT INTO `setup_ac_head` 
    ( 
        `id`,`ledger_id`, `account_head`, `account_type`, `description`, `status`, `date`, `time`, `poster`, `lastupdate`
    
    ) 
    VALUES
    (
        '0',
        '".$parent_id."',
        '".$account_head."',
        '".$account_type."',
        '".$description."',
        '".$status."',
        '" . date("Y-m-d") . "',
        '" . date("h:i:s a") . "',
        '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
        '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
    ) ");
    
    
    
            if ($query) {
                $mess = 'Insert Success' ;
            } 
            else {
                $mess = 'Insert Failed';
            }
    
        


    
    }else{

        

		$query = DB::conn()->prepare("UPDATE `setup_ac_head` 

		SET
		`account_head` = '".$account_head."',
        `ledger_id` = '".$parent_id."',
        `account_type` = '".$account_type."',
        `have_sub_ac` = '".$have_sub_ac."',
        `parent_id` = '".$parent_id."',
        `description` = '".$description."',
		`status` = '".$status."',
		`date` = '" . date("Y-m-d") . "',
		`time` =  '" . date("h:i:s a") . "',
		`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'


		WHERE `id` = '".$_POST['related_id']."'");

		$query->execute();

		if ($query) {
            $mess = 'Update Success' ;
		} 
		else {
            $mess = 'Update Failed';
		}




    }


print $mess;

    }
 


}else if ($_POST['action'] == 'save_customer_transection') {

    try {

        // -----------------------------------------
        // 1. Read and validate submitted values
        // -----------------------------------------

        $related_id = $_POST['related_id'] ?? '';

        $transection_head_id = clean($_POST['transection_head_id'] ?? '');
        $transection_by = clean($_POST['transection_by'] ?? '');
        $transection_to = clean($_POST['transection_to'] ?? '');
        $transection_to_id = clean($_POST['transection_to_id'] ?? '');
        $note = clean($_POST['note'] ?? '');
        $ledger_id = clean($_POST['ledger_id'] ?? '');

        // This Customer Receive form currently supports Cash only.
        if ($transection_by !== 'Cash') {
            throw new Exception('Unsupported payment method.');
        }

        // Cash account ID convention used by this form.
        $transection_by_id = '0';

        if ($related_id === '') {
            throw new Exception('Transaction reference is missing.');
        }

        if ($transection_head_id === '') {
            throw new Exception('Transaction head is required.');
        }

        if ($transection_to_id === '') {
            throw new Exception('Customer is required.');
        }

        // -----------------------------------------
        // 2. Read amounts
        // -----------------------------------------

        $in_amount = !empty($_POST['receive'])
            ? (float) $_POST['receive']
            : 0.00;

        $out_amount = !empty($_POST['discount'])
            ? (float) $_POST['discount']
            : 0.00;

        if ($in_amount < 0 || $out_amount < 0) {
            throw new Exception('Amounts cannot be negative.');
        }

        if ($in_amount <= 0 && $out_amount <= 0) {
            throw new Exception('Please enter a receive amount or discount.');
        }

        // -----------------------------------------
        // 3. Insert new Customer Receive transaction
        // -----------------------------------------

        if ($related_id === 'new_id') {

            // -------------------------------------
            // A. Customer Receive / INCOME
            // -------------------------------------

            if ($in_amount > 0) {

                $data_inserted_from = 'Receive From Customer';

                $TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA(
                    'account_transection'
                );

                $CODE = $TRANSECTIONE['related_code'];
                $id = $TRANSECTIONE['last_id'];

                $query = DB::conn()->prepare("
                    UPDATE `account_transection`
                    SET
                        `transection_type` = 'INCOME',
                        `ledger_id` = '".$ledger_id."',
                        `transection_head_id` = '".$transection_head_id."',
                        `transection_to` = '".$transection_to."',
                        `transection_to_id` = '".$transection_to_id."',
                        `transection_by` = '".$transection_by."',
                        `transection_by_id` = '".$transection_by_id."',
                        `note` = '".$note."',
                        `status` = 'Done',
                        `transection_date` = '".date("Y-m-d")."',
                        `in_amount` = '".$in_amount."',
                        `out_amount` = 0.00,
                        `data_inserted_from` = '".$data_inserted_from."',
                        `date` = '".date("Y-m-d")."',
                        `time` = '".date("h:i:s a")."',
                        `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                        `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                        `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                    WHERE `id` = '".$id."'
                ");

                $query->execute();
            }

            // -------------------------------------
            // B. Customer Discount / EXPENSE
            // -------------------------------------

            if ($out_amount > 0) {

                $data_inserted_from = 'Customer Discount';

                $TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA(
                    'account_transection'
                );

                $CODE = $TRANSECTIONE['related_code'];
                $id = $TRANSECTIONE['last_id'];

                $query = DB::conn()->prepare("
                    UPDATE `account_transection`
                    SET
                        `transection_type` = 'EXPENSE',
                        `ledger_id` = '".$ledger_id."',
                        `transection_head_id` = '".$transection_head_id."',
                        `transection_to` = '".$transection_to."',
                        `transection_to_id` = '".$transection_to_id."',
                        `transection_by` = '".$transection_by."',
                        `transection_by_id` = '".$transection_by_id."',
                        `note` = '',
                        `status` = 'Done',
                        `transection_date` = '".date("Y-m-d")."',
                        `in_amount` = 0.00,
                        `out_amount` = '".$out_amount."',
                        `data_inserted_from` = '".$data_inserted_from."',
                        `date` = '".date("Y-m-d")."',
                        `time` = '".date("h:i:s a")."',
                        `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                        `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                        `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                    WHERE `id` = '".$id."'
                ");

                $query->execute();
            }

            echo 'Insert Success';

        } else {

            // Existing transaction update is not implemented yet.
            throw new Exception(
                'Updating existing Customer Receive transactions is not supported yet.'
            );
        }

    } catch (Throwable $e) {

        error_log(
            'Customer Receive Error: '.$e->getMessage()
        );

        echo 'Server error: '.$e->getMessage();
    }



}else if ($_POST['action'] == 'save_income_transection') {

    try {

        // -----------------------------------------
        // 1. Read submitted values safely
        // -----------------------------------------

        $related_id = $_POST['related_id'] ?? '';

        $transection_type = clean($_POST['tr_type'] ?? '');
        $transection_head_id = clean($_POST['transection_head_id'] ?? '');
        $amount = clean($_POST['receive_now'] ?? '0');

        $transection_by = clean($_POST['transection_by'] ?? '');
        $transection_by_id = clean($_POST['transection_by_id'] ?? '');

        $transection_to = clean($_POST['transection_to'] ?? '');
        $transection_to_id = clean($_POST['transection_to_id'] ?? '');

        $note = clean($_POST['note'] ?? '');
        $ledger_id = clean($_POST['ledger_id'] ?? '');

        // -----------------------------------------
        // 2. Validate transaction type
        // -----------------------------------------

        if (!in_array(
            $transection_type,
            ['INCOME', 'EXPENSE'],
            true
        )) {
            throw new Exception('Invalid transaction type.');
        }

        $in_amount = ($transection_type == 'INCOME')
            ? $amount
            : 0;

        $out_amount = ($transection_type == 'EXPENSE')
            ? $amount
            : 0;

        $data_inserted_from = ($transection_type == 'INCOME')
            ? 'Receive From Customer'
            : 'Customer Discount';

        // -----------------------------------------
        // 3. Validate payment method and account
        // -----------------------------------------

        if ($transection_by === 'Cash') {

            $transection_by_id = '0';

        } elseif (in_array(
            $transection_by,
            ['Bank', 'Mobile-Banking'],
            true
        )) {

            if (
                $transection_by_id === '' ||
                !ctype_digit((string)$transection_by_id) ||
                (int)$transection_by_id <= 0
            ) {
                throw new Exception('Please select a valid payment account.');
            }

        } else {

            throw new Exception('Invalid payment method.');
        }

        // -----------------------------------------
        // 4. Validate required fields and amount
        // -----------------------------------------

        if ($related_id === '') {
            throw new Exception('Transaction reference is missing.');
        }

        if ($transection_head_id === '') {
            throw new Exception('Transaction head is required.');
        }

        if ($transection_to_id === '') {
            throw new Exception('Transaction party is required.');
        }

        if (!is_numeric($amount) || (float)$amount <= 0) {
            throw new Exception('Please enter a valid transaction amount.');
        }

        // -----------------------------------------
        // 5. Insert new or update existing income
        // -----------------------------------------

        if ($related_id === 'new_id') {

            $TRANSECTIONE = SETUP::SETUP_CODE_INSERT_DATA(
                'account_transection'
            );

            $CODE = $TRANSECTIONE['related_code'];
            $id = $TRANSECTIONE['last_id'];

            $query = DB::conn()->prepare("
                UPDATE `account_transection`
                SET
                    `transection_type` = '".$transection_type."',
                    `ledger_id` = '".$ledger_id."',
                    `transection_head_id` = '".$transection_head_id."',
                    `transection_to` = '".$transection_to."',
                    `transection_to_id` = '".$transection_to_id."',
                    `transection_by` = '".$transection_by."',
                    `transection_by_id` = '".$transection_by_id."',
                    `note` = '".$note."',
                    `status` = 'Done',
                    `transection_date` = '".date("Y-m-d")."',
                    `in_amount` = '".$in_amount."',
                    `out_amount` = '".$out_amount."',
                    `data_inserted_from` = '".$data_inserted_from."',
                    `date` = '".date("Y-m-d")."',
                    `time` = '".date("h:i:s a")."',
                    `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                    `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                    `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                WHERE `id` = '".$id."'
            ");

            $query->execute();

            echo 'Insert Success';

        } else {

            $CODE = $_POST['code'] ?? '';
            $id = $related_id;

            $query = DB::conn()->prepare("
                UPDATE `account_transection`
                SET
                    `transection_type` = '".$transection_type."',
                    `data_inserted_from` = '".$data_inserted_from."',
                    `ledger_id` = '".$ledger_id."',
                    `transection_head_id` = '".$transection_head_id."',
                    `transection_to` = '".$transection_to."',
                    `transection_to_id` = '".$transection_to_id."',
                    `transection_by` = '".$transection_by."',
                    `transection_by_id` = '".$transection_by_id."',
                    `note` = '".$note."',
                    `transection_date` = '".date("Y-m-d")."',
                    `in_amount` = '".$in_amount."',
                    `out_amount` = '".$out_amount."',
                    `date` = '".date("Y-m-d")."',
                    `time` = '".date("h:i:s a")."',
                    `brunch_id` = '".$_SESSION['SZ_USER_BRUNCH']."',
                    `poster` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
                    `lastupdate` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']." Date: ".date("d-M-Y")." IP ".$_SERVER['REMOTE_ADDR']."'
                WHERE `id` = '".$id."'
            ");

            $query->execute();

            echo 'Update Success';
        }

    } catch (Throwable $e) {

        error_log('Income Transaction Error: '.$e->getMessage());

        echo 'Server error: '.$e->getMessage();
    }



}else if ($_POST['action'] == 'save_employee_data'){


    if($_POST['related_id'] == 'new_id' ){

        $query =  DB::conn()->exec("INSERT INTO `setup_employee` 
        ( 
            `id`, `code`, `name`, `medical`,`joining_department`, `birth_date`,`po_office`,`present_department`, `present_section`, `joining_section`, `designation`, `joining_designation`, `fa_name`, `mo_name`, `mob_no`, `nationality`, `division_id`,`district_id`,`upazila_id`,`union_id`,`village`,`house`, `nid`, `religion`, `email`, `edu_qul`, `previous_company`, `joining_salary`, `present_salary`, `house_rent`, `da`, `basic`, `over_time_bill`, `join_d`,`status`,  `date`, `time`, `poster`, `lastupdate` 

        ) 
        VALUES
        (
            '0',
            '".clean($_POST['code'])."',
            '".clean($_POST['name'])."',
            '".clean($_POST['medical'])."',
            '".clean($_POST['joining_department'])."',
            '".clean($_POST['birth_date'])."',				
            '".clean($_POST['po_office'])."',
            '".clean($_POST['present_department'])."',
            '".clean($_POST['present_section'])."',
            '".clean($_POST['joining_section'])."',
            '".clean($_POST['designation'])."',
            '".clean($_POST['joining_designation'])."',
            '".clean($_POST['fa_name'])."',
            '".clean($_POST['mo_name'])."',
            '".clean($_POST['mob_no'])."',
            '".clean($_POST['nationality'])."',
            '".clean($_POST['division_id'])."',
            '".clean($_POST['district_id'])."',
            '".clean($_POST['upazila_id'])."',
            '".clean($_POST['union_id'])."',
            '".clean($_POST['village'])."',
            '".clean($_POST['house'])."',
            '".clean($_POST['nid'])."',
            '".clean($_POST['religion'])."',
            '".clean($_POST['email'])."',
            '".clean($_POST['edu_qul'])."',
            '".clean($_POST['previous_company'])."',
            '".clean($_POST['joining_salary'])."',
            '".clean($_POST['present_salary'])."',
            '".clean($_POST['house_rent'])."',
            '".clean($_POST['da'])."',
            '".clean($_POST['basic'])."',
            '".clean($_POST['over_time_bill'])."',
            '".clean($_POST['join_d'])."',
            '".clean($_POST['status'])."',
            '".date("Y-m-d")."',
            '".date("h:i:s a")."',
            '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
            '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'


        ) ");

        if ($query) {
            echo 'Insert Success' ;
        } 
        else {
            echo 'Insert Failed';
        }



    }else{


        
## update into local db
$query = DB::conn()->prepare("UPDATE `setup_employee`
SET 
`name` = '".clean($_POST['name'])."',
        `joining_department`	= '".clean($_POST['joining_department'])."',
        `birth_date`	= '".clean($_POST['birth_date'])."',		
        `medical`	= '".clean($_POST['medical'])."',						
        `po_office`	= '".clean($_POST['po_office'])."',
        `present_department`	= '".clean($_POST['present_department'])."',
        `present_section`	= '".clean($_POST['present_section'])."',
        `joining_section`	= '".clean($_POST['joining_section'])."',
        `designation`	= '".clean($_POST['designation'])."',
        `joining_designation`	= '".clean($_POST['joining_designation'])."',
        `fa_name`	= '".clean($_POST['fa_name'])."',
        `mo_name`	= '".clean($_POST['mo_name'])."',
        `mob_no`	= '".clean($_POST['mob_no'])."',
        `nationality`	= '".clean($_POST['nationality'])."',
        `division_id`	= '".clean($_POST['division_id'])."',
        `district_id`	= '".clean($_POST['district_id'])."',
        `upazila_id`	= '".clean($_POST['upazila_id'])."',
        `union_id`	= '".clean($_POST['union_id'])."',
        `village`	= '".clean($_POST['village'])."',
        `house`	= '".clean($_POST['house'])."',
        `nid`	= '".clean($_POST['nid'])."',
        `religion`	= '".clean($_POST['religion'])."',
        `email`	= '".clean($_POST['email'])."',
        `edu_qul`	= '".clean($_POST['edu_qul'])."',
        `previous_company`	= '".clean($_POST['previous_company'])."',
        `joining_salary`	= '".clean($_POST['joining_salary'])."',
        `present_salary`	= '".clean($_POST['present_salary'])."',
        `house_rent`	= '".clean($_POST['house_rent'])."',
        `da`	= '".clean($_POST['da'])."',
        `basic`	= '".clean($_POST['basic'])."',
        `over_time_bill`	= '".clean($_POST['over_time_bill'])."',
        `join_d`	= '".clean($_POST['join_d'])."',
        `status`	= '".clean($_POST['status'])."',
        `date`	= '".date("Y-m-d")."',
        `time`	= '".date("h:i:s a")."',
        `poster`	= '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."',
           `lastupdate` = '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'

WHERE `id` = '".$_POST['related_id']."' "); 

        $query->execute();

        if ($query) {
            echo 'Update Success' ;
        } 
        else {
            echo 'Update Failed';
        }



    }
}else{

}
