<?php 
include('auth.php');
include('connect_me.php');




CLASS PERMISSION{



    static function logoutcheck(){

            $ck_user = DB::conn()->prepare("SELECT *  FROM `webpush_member` WHERE `member_id` = '".$_SESSION['SECURITYZONE_SESS_MEMBER_ID']."'  ");
            $ck_user->execute();
            if($ck_user->rowCount() > 0) {


            }else{

                header("location: login/stmfailed");
                exit();
                
            }


}

}







CLASS ACCOUNT {

    static function MAKE_TRANSECTION($transection_to,$transection_to_id,$transection_head_id,$note,$AMOUNT,$TRANSECTION_ID,$DATA_INSERETED_FROM,$invoice_date){

        if($transection_to == 'Customer'){

            $in_amount = $AMOUNT;
            $out_amount = 0.00;
            $transection_type = 'INCOME';

        }else {

            $in_amount = 0.00;
            $out_amount = $AMOUNT;
            $transection_type = 'EXPENSE';

        }


        $query = DB::conn()->prepare("UPDATE `account_transection` 

		SET
		`transection_type` = '".$transection_type."',
        `transection_to` = '".$transection_to."',
        `transection_head_id` = '".$transection_head_id."',
        `transection_to_id` = '".$transection_to_id."',
        `note` = '".$note."',
        `transection_date` =  '" . $invoice_date . "',
		`in_amount` = 	'".$in_amount."',
        `status` = 'Done',
        `out_amount` = 	'".$out_amount."',
		`date` = '" . date("Y-m-d") . "',
		`time` =  '" . date("h:i:s a") . "',
		`brunch_id` =   '" . $_SESSION['SZ_USER_BRUNCH'] . "',
		`poster` =   '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
        `data_inserted_from` = '".$DATA_INSERETED_FROM."',
		`lastupdate` =  '" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'


		WHERE `id` = '".$TRANSECTION_ID."'");

		$query->execute();



}
}



CLASS FIND{


    static function FG_OPENING_STOCK_BY_SERIAL($SERIAL){


        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purchase_item`  A  WHERE A.`serial_no` = '".$SERIAL."' AND A.`status` = 'Done' AND A.`item_type` = 'Opening Stock' GROUP BY A.`serial_no` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }
    
    
        return array(
            'total' => $total
            );
    
    
      }
    
    
      static function FG_LOCAL_PURCHES_BY_SERIAL($SERIAL){
    
        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purchase_item`  A   WHERE A.`serial_no` = '".$SERIAL."' AND A.`status` = 'Done' AND A.`item_type` = 'Regular' GROUP BY A.`serial_no` ");
    
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }
    
    
        return array(
            'total' => $total
            );
    
    
      }
    
    
      static function FG_LOCAL_PURCHES_RETURN_BY_RESIAL($SERIAL){
    
    
        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purches_return`  A  WHERE A.`serial_no` = '".$SERIAL."'  GROUP BY A.`serial_no` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }
    
    
        return array(
            'total' => $total
            );
    
    
      }
    
    
      static function FG_SALES_STOCK_OUT_BY_SERIAL($SERIAL){
    
    
        
        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `sales_invoice_item`  A  WHERE A.`serial_no` = '".$SERIAL."'  GROUP BY A.`serial_no` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }
    
    
        return array(
            'total' => $total
            );
    
    
      }
    
    

      
    static function INCOME_TRANSECTION_DONUT($TYPE,$DATE_FROM,$DATE_TO){

if($TYPE == 'All' ){
$QUERY = " ";
}else if ($TYPE == 'TODAY' ){
$QUERY = "  `transection_date`  = cast(Date(Now()) as Date) AND ";
}else if ($TYPE == 'LAST-WEEK' ){

$QUERY = "  ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 WEEK) ) AND ";

}else if ($TYPE == 'LAST-MONTH' ){

$QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 MONTH) ) AND ";

}else if ($TYPE == 'LAST-MONTH' ){

    $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 YEAR) ) AND ";

}else{
$QUERY = " ";
}


    $query1 = DB::conn()->prepare("SELECT `account_head` AS `label`, sum(A.`in_amount`) AS `value`   FROM `account_transection` A  JOIN `setup_ac_head`  B ON (A.`transection_head_id` = B.`id`) WHERE  $QUERY `transection_type` = 'INCOME'  group by A.`transection_head_id` ");
    $query1->execute();
    $fetch_qry1 = $query1->fetchAll(PDO::FETCH_ASSOC);

    
    return array(
        'data' => $fetch_qry1
        );

    }


    static function EXPENSE_TRANSECTION_DONUT($TYPE,$DATE_FROM,$DATE_TO){
        if($TYPE == 'All' ){
            $QUERY = " ";
            }else if ($TYPE == 'TODAY' ){
            $QUERY = "  `transection_date`  = cast(Date(Now()) as Date) AND ";
            }else if ($TYPE == 'LAST-WEEK' ){
            
            $QUERY = "  ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 WEEK) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
            $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 MONTH) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
                $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 YEAR) ) AND ";
            
            }else{
            $QUERY = " ";
            }
    
        $query1 = DB::conn()->prepare("SELECT `account_head` AS `label`, sum(A.`out_amount`) AS `value`   FROM `account_transection` A  JOIN `setup_ac_head`  B ON (A.`transection_head_id` = B.`id`) WHERE  $QUERY `transection_type` = 'EXPENSE'  group by A.`transection_head_id` ");
        $query1->execute();
        $fetch_qry1 = $query1->fetchAll(PDO::FETCH_ASSOC);
    
        
        return array(
            'data' => $fetch_qry1
            );
    
        }


    static function RECEIVE_PAYMENT($TYPE,$DATE_FROM,$DATE_TO){

        if($TYPE == 'All' ){
            $QUERY = " ";
            }else if ($TYPE == 'TODAY' ){
            $QUERY = "  `transection_date`  = cast(Date(Now()) as Date) AND ";
            }else if ($TYPE == 'LAST-WEEK' ){
            
            $QUERY = "  ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 WEEK) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
            $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 MONTH) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
                $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 YEAR) ) AND ";
            
            }else{
            $QUERY = " ";
            }
        
                $query1 = DB::conn()->prepare("SELECT sum(`in_amount`)  as `cash_in` FROM `account_transection`  WHERE  $QUERY `transection_type` = 'INCOME' AND `transection_to` = 'Customer'   group by `transection_type` ");
                $query1->execute();
                $fetch1 = $query1->fetch(PDO::FETCH_ASSOC);

                if(!empty($fetch1['cash_in'])){ $cash_in = $fetch1['cash_in'];}else{ $cash_in = 0.00 ;}
        
                $query2 = DB::conn()->prepare("SELECT sum(`out_amount`)  as `cash_out` FROM `account_transection`  WHERE  $QUERY `transection_type` = 'EXPENSE' AND `transection_to` = 'Supplier' group by `transection_type` ");
                $query2->execute();
                $fetch2 = $query2->fetch(PDO::FETCH_ASSOC);
                if(!empty($fetch2['cash_out'])){ $cash_out = $fetch2['cash_out'];}else{ $cash_out = 0.00 ;}
        
               
                $toal_balance = $cash_in-$cash_out;
                return array(
                    'cash_in' => $cash_in,
                    'cash_out' => $cash_out,
                    'toal_balance' => $toal_balance
        
                    );
        
        
        
        
            }
            

            static function INCOME_EXPENSE($TYPE,$DATE_FROM,$DATE_TO){

                if($TYPE == 'All' ){
                    $QUERY = " ";
                    }else if ($TYPE == 'TODAY' ){
                    $QUERY = "  `transection_date`  = cast(Date(Now()) as Date) AND ";
                    }else if ($TYPE == 'LAST-WEEK' ){
                    
                    $QUERY = "  ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 WEEK) ) AND ";
                    
                    }else if ($TYPE == 'LAST-MONTH' ){
                    
                    $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 MONTH) ) AND ";
                    
                    }else if ($TYPE == 'LAST-MONTH' ){
                    
                        $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 YEAR) ) AND ";
                    
                    }else{
                    $QUERY = " ";
                    }
                
                        $query1 = DB::conn()->prepare("SELECT sum(`in_amount`)  as `cash_in` FROM `account_transection`  WHERE  $QUERY `transection_type` = 'INCOME' group by `transection_type` ");
                        $query1->execute();
                        $fetch1 = $query1->fetch(PDO::FETCH_ASSOC);
        
                        if(!empty($fetch1['cash_in'])){ $cash_in = $fetch1['cash_in'];}else{ $cash_in = 0.00 ;}
                
                        $query2 = DB::conn()->prepare("SELECT sum(`out_amount`)  as `cash_out` FROM `account_transection`  WHERE  $QUERY `transection_type` = 'EXPENSE' group by `transection_type` ");
                        $query2->execute();
                        $fetch2 = $query2->fetch(PDO::FETCH_ASSOC);
                        if(!empty($fetch2['cash_out'])){ $cash_out = $fetch2['cash_out'];}else{ $cash_out = 0.00 ;}
                
                       
                        $toal_balance = $cash_in-$cash_out;
                        return array(
                            'cash_in' => $cash_in,
                            'cash_out' => $cash_out,
                            'toal_balance' => $toal_balance
                
                            );
                
                
                
                
                    }
                    

            

    static function CASH_VIEW($TYPE,$DATE_FROM,$DATE_TO){

        if($TYPE == 'All' ){
            $QUERY = " ";
            }else if ($TYPE == 'TODAY' ){
            $QUERY = "  `transection_date`  = cast(Date(Now()) as Date) AND ";
            }else if ($TYPE == 'LAST-WEEK' ){
            
            $QUERY = "  ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 WEEK) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
            $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 MONTH) ) AND ";
            
            }else if ($TYPE == 'LAST-MONTH' ){
            
                $QUERY = "   ( `transection_date` >= DATE_ADD(NOW(), INTERVAL -1 YEAR) ) AND ";
            
            }else{
            $QUERY = " ";
            }

        $query1 = DB::conn()->prepare("SELECT sum(`in_amount`) - sum(`out_amount`) as `cash_balance` FROM `account_transection`  WHERE  $QUERY `transection_by` = 'Cash'  group by `transection_by` ");
        $query1->execute();
        $fetch1 = $query1->fetch(PDO::FETCH_ASSOC);
        if(!empty($fetch1['cash_balance'])){ $cash_balance = $fetch1['cash_balance'];}else{ $cash_balance = 0.00 ;}

        $query2 = DB::conn()->prepare("SELECT sum(`in_amount`) - sum(`out_amount`) as `bank_balance` FROM `account_transection`  WHERE  $QUERY `transection_by` = 'Bank' group by `transection_by`  ");
        $query2->execute();
        $fetch2 = $query2->fetch(PDO::FETCH_ASSOC);
        if(!empty($fetch2['bank_balance'])){ $bank_balance = $fetch2['bank_balance'];}else{ $bank_balance = 0.00 ;}

        $query3 = DB::conn()->prepare("SELECT sum(`in_amount`) - sum(`out_amount`) as `mobile_balance` FROM `account_transection`  WHERE  $QUERY `transection_by` = 'Mobile-Banking' group by `transection_by`  ");
        $query3->execute();
        $fetch3 = $query3->fetch(PDO::FETCH_ASSOC);
        if(!empty($fetch3['mobile_balance'])){ $mobile_balance = $fetch3['mobile_balance'];}else{ $mobile_balance = 0.00 ;}

        $toal_balance = $cash_balance+$bank_balance+$mobile_balance;
        return array(
            'cash_balance' => $cash_balance,
            'bank_balance' => $bank_balance,
            'mobile_balance' => $mobile_balance,
            'total_balance' => $toal_balance

            );




    }
    

    static function ACCOUNT_LEDGER($LEDGER_ID,$ACCOUNT_ID,$FROM,$TO){


        $movement_array = [];
        $count = 0;


        $date_from = date("Y-m-d", strtotime($FROM));
        $date_to = date("Y-m-d", strtotime($TO));
        
        $closing_balance = FIND::CLOSING_ACCOUNT_LEDGER($LEDGER_ID,$ACCOUNT_ID,$FROM);

        $count  = $count+1;
        $movement_array[$count]['serial'] = $count;
        $movement_array[$count]['date'] = $closing_balance['date'];
        $movement_array[$count]['time'] = '07:24:22 am';
        $movement_array[$count]['qty'] = $closing_balance['closing'];
        $movement_array[$count]['description'] = $closing_balance['note'];
        $movement_array[$count]['type'] = 'IN';


        $total_invoice_price = 0;
        $total_out = 0;

        $ck1 = DB::conn()->prepare("SELECT  * FROM `account_transection` where `ledger_id` = '".$LEDGER_ID."' AND `transection_head_id` = '".$ACCOUNT_ID."'  AND `transection_type` = 'INCOME' AND `status` = 'Done' AND ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){

            $info_ac_head =SETUP::ACCOUNT_HEAD_SETUP($fetch1['transection_head_id']);

            $count  = $count+1;
            $movement_array[$count]['serial'] = $count;
            $movement_array[$count]['date'] = $fetch1['transection_date'];
            $movement_array[$count]['time'] = $fetch1['time'];
            $movement_array[$count]['qty'] = $fetch1['in_amount'];
            $movement_array[$count]['description'] = "$info_ac_head[ledger_head] >> $info_ac_head[account_head]";
            $movement_array[$count]['type'] = 'IN';
            
        }

        
        $ck1 = DB::conn()->prepare("SELECT  * FROM `account_transection` where  `ledger_id` = '".$LEDGER_ID."' AND `transection_head_id` = '".$ACCOUNT_ID."'  AND  `transection_type` = 'EXPENSE' AND `status` = 'Done' AND ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            
            $info_ac_head =SETUP::ACCOUNT_HEAD_SETUP($fetch1['transection_head_id']);

            $count  = $count+1;
            $movement_array[$count]['serial'] = $count;
            $movement_array[$count]['date'] = $fetch1['transection_date'];
            $movement_array[$count]['time'] = $fetch1['time'];
            $movement_array[$count]['qty'] = $fetch1['out_amount'];
            $movement_array[$count]['description'] = "$info_ac_head[ledger_head] >> $info_ac_head[account_head]";
            $movement_array[$count]['type'] = 'OUT';
        }



    

        $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_account_statement_ledger");
        $stm->execute();
        
        $stmt2 = DB::conn()->prepare("CREATE TABLE tempTable_account_statement_ledger (
            id int NOT NULL AUTO_INCREMENT,
            movment_date date  NULL,
            time varchar(255)  NULL,
            note varchar(255)  NULL,
            in_amount float(20,2)  NULL,
            out_amount float(20,2)  NULL,
            PRIMARY KEY (id)
        );
        ");
        $stmt2->execute();
        
        
        foreach($movement_array as $item) {
           
            $date = date("Y-m-d", strtotime($item['date']));
        
        
        
            $query = DB::conn()->exec("INSERT INTO `tempTable_account_statement_ledger` 
            ( 
                `id`, `movment_date`,`time`,`note`,`in_amount`, `out_amount`
            
            ) 
            VALUES
            (
                '0',
                '".$date."',
              '".$item['time']."',
                '".$item['description']."',
                 IF('".$item['type']."' = 'IN','".$item['qty']."',0.00),
                 IF('".$item['type']."' = 'OUT','".$item['qty']."',0.00)
        
            ) ");
        
        }
               
        
    
    }
    
    static function CLOSING_ACCOUNT_LEDGER($LEDGER_ID,$ACCOUNT_ID,$FROM){

        $date_to = date("Y-m-d", strtotime($FROM));
    
        $InAmount = 0;
        $outAmoutnt = 0;

        $ck1 = DB::conn()->prepare("SELECT  sum(`in_amount`) AS `InAmount`  FROM `account_transection` where `ledger_id` = '".$LEDGER_ID."' AND `transection_head_id` = '".$ACCOUNT_ID."'  AND `status` = 'Done' AND `transection_type` = 'INCOME' AND ( `transection_date` < '".$date_to."' ) GROUP BY `ledger_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            
            $InAmount += $fetch1['InAmount'];

        }

        
        $ck1 = DB::conn()->prepare("SELECT  sum(`out_amount`) AS `outAmoutnt`   FROM `account_transection` where  `ledger_id` = '".$LEDGER_ID."' AND `transection_head_id` = '".$ACCOUNT_ID."'  AND `transection_type` = 'INCOME'  AND `status` = 'Done' AND ( `transection_date` < '".$date_to."' ) GROUP BY `ledger_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $outAmoutnt += $fetch1['outAmoutnt'];

        }



    
$closing =  $InAmount-$outAmoutnt;
$prev_date = date('Y-m-d', strtotime($FROM .' -1 day'));
$pdate = date("d-m-Y", strtotime($prev_date));

return array(
    'note' => "Closing Balance",
    'closing' =>  $closing,
    'date' =>  $prev_date

);

    
    }

 static function LEDGER_SUMMERY($ID,$FROM,$TO){


if($ID == '' ){
$QUERY ="";
}else{
$QUERY =" `ledger_id`  =  '".$ID."' AND  ";
}


        $movement_array = [];
        $count = 0;


        $date_from = date("Y-m-d", strtotime($FROM));
        $date_to = date("Y-m-d", strtotime($TO));
        
        $closing_balance = FIND::CLOSING_LEDGER($ID,$FROM);

        $count  = $count+1;
        $movement_array[$count]['serial'] = $count;
        $movement_array[$count]['date'] = $closing_balance['date'];
        $movement_array[$count]['time'] = '07:24:22 am';
        $movement_array[$count]['qty'] = $closing_balance['closing'];
        $movement_array[$count]['description'] = $closing_balance['note'];
        $movement_array[$count]['type'] = 'IN';


        $total_invoice_price = 0;
        $total_out = 0;

        $ck1 = DB::conn()->prepare("SELECT  * FROM `account_transection` where $QUERY `transection_type` = 'INCOME' AND `status` = 'Done' AND ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){

            $info_ac_head =SETUP::ACCOUNT_HEAD_SETUP($fetch1['transection_head_id']);
            
            $count  = $count+1;
            $movement_array[$count]['serial'] = $count;
            $movement_array[$count]['date'] = $fetch1['transection_date'];
            $movement_array[$count]['time'] = $fetch1['time'];
            $movement_array[$count]['qty'] = $fetch1['in_amount'];
            $movement_array[$count]['description'] = "$info_ac_head[ledger_head] >> $info_ac_head[account_head]";
            $movement_array[$count]['type'] = 'IN';
            
        }

        
        $ck1 = DB::conn()->prepare("SELECT  * FROM `account_transection` where  $QUERY  `transection_type` = 'EXPENSE' AND `status` = 'Done' AND ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            
            $info_ac_head =SETUP::ACCOUNT_HEAD_SETUP($fetch1['transection_head_id']);

            $count  = $count+1;
            $movement_array[$count]['serial'] = $count;
            $movement_array[$count]['date'] = $fetch1['transection_date'];
            $movement_array[$count]['time'] = $fetch1['time'];
            $movement_array[$count]['qty'] = $fetch1['out_amount'];
            $movement_array[$count]['description'] = "$info_ac_head[ledger_head] >> $info_ac_head[account_head]";
            $movement_array[$count]['type'] = 'OUT';
        }



    

        $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_account_summery_ledger");
        $stm->execute();
        
        $stmt2 = DB::conn()->prepare("CREATE TABLE tempTable_account_summery_ledger (
            id int NOT NULL AUTO_INCREMENT,
            movment_date date  NULL,
            time varchar(255)  NULL,
            note varchar(255)  NULL,
            in_amount float(20,2)  NULL,
            out_amount float(20,2)  NULL,
            PRIMARY KEY (id)
        );
        ");
        $stmt2->execute();
        
        
        foreach($movement_array as $item) {
           
            $date = date("Y-m-d", strtotime($item['date']));
        
        
        
            $query = DB::conn()->exec("INSERT INTO `tempTable_account_summery_ledger` 
            ( 
                `id`, `movment_date`,`time`,`note`,`in_amount`, `out_amount`
            
            ) 
            VALUES
            (
                '0',
                '".$date."',
              '".$item['time']."',
                '".$item['description']."',
                 IF('".$item['type']."' = 'IN','".$item['qty']."',0.00),
                 IF('".$item['type']."' = 'OUT','".$item['qty']."',0.00)
        
            ) ");
        
        }
               
        
    
    }
    
    static function CLOSING_LEDGER($ID,$FROM){

        $date_to = date("Y-m-d", strtotime($FROM));
        if($ID == '' ){
            $QUERY ="";
            }else{
            $QUERY =" `ledger_id`  =  '".$ID."' AND  ";
            }
            
    
        $InAmount = 0;
        $outAmoutnt = 0;

        $ck1 = DB::conn()->prepare("SELECT  sum(`in_amount`) AS `InAmount`  FROM `account_transection` where  $QUERY `status` = 'Done' AND `transection_type` = 'INCOME' AND ( `transection_date` < '".$date_to."' ) GROUP BY `ledger_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            
            $InAmount += $fetch1['InAmount'];

        }

        
        $ck1 = DB::conn()->prepare("SELECT  sum(`out_amount`) AS `outAmoutnt`   FROM `account_transection` where  $QUERY `transection_type` = 'INCOME'  AND `status` = 'Done' AND ( `transection_date` < '".$date_to."' ) GROUP BY `ledger_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $outAmoutnt += $fetch1['outAmoutnt'];

        }



    
$closing =  $InAmount-$outAmoutnt;
$prev_date = date('Y-m-d', strtotime($FROM .' -1 day'));
$pdate = date("d-m-Y", strtotime($prev_date));

return array(
    'note' => "Closing Balance",
    'closing' =>  $closing,
    'date' =>  $prev_date

);

    
    }



    static function getTotalInvoicePriceByClient($clientId,$DATE) {


    
        $total_invoice = 0 ;
        $total_discount = 0;
        $total_trasport = 0;
        $total_vat = 0;
    
    
        // Calculate total invoice price directly in the SQL query
        $query = DB::conn()->prepare("SELECT 
        si.id AS invoice_id,
        si.customer_id,
        SUM(sii.quantity * sii.sales_price) AS total_invoice_price,
        si.discount AS Discount,
        si.transport_cost AS Trasport,
        si.total_vat_cost AS VAT
    
    FROM 
        sales_invoice si
    JOIN 
        sales_invoice_item sii ON si.id = sii.sales_invoice_id
    WHERE 
       si.customer_id = :clientId AND si.invoice_date <= '".$DATE."' 
    GROUP BY 
        invoice_id, customer_id");
        $query->bindParam(':clientId', $clientId, PDO::PARAM_INT);
        $query->execute();
            $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
            foreach ($fetch_list as $fetch) { 
    
    
            $total_invoice += number_format((float)( $fetch['total_invoice_price']), 2, '.', '');
            $total_discount += number_format((float)( $fetch['Discount']), 2, '.', '');
            $total_trasport += number_format((float)( $fetch['Trasport']), 2, '.', '');
            $total_vat += number_format((float)( $fetch['VAT']), 2, '.', '');
               
    
               }
    
    
    
    $sub_total = number_format((float)( ( $total_invoice  + $total_trasport + $total_vat ) ), 2, '.', '');
    $invoice_price = number_format((float)( $sub_total - $total_discount ), 2, '.', '');
    
        return $invoice_price;
    }




    static function getTotalTransectionWithClient($clientId,$DATE) {
    
    
        // Calculate total invoice price directly in the SQL query
        $query = DB::conn()->prepare("SELECT  IFNULL(SUM(in_amount), 0) - IFNULL(SUM(out_amount), 0) AS total_price
            FROM account_transection
            WHERE transection_to = 'Customer' AND transection_to_id = :clientId AND transection_date <= '".$DATE."'  GROUP BY transection_to_id ");
        $query->bindParam(':clientId', $clientId, PDO::PARAM_INT);
        $query->execute();
    
    if ($query->rowCount() > 0) {
            $result = $query->fetch(PDO::FETCH_ASSOC);
            $totalInvoicePrice = number_format((float)$result['total_price'], 2, '.', '');
            } else {
            $totalInvoicePrice = 0.00;
            }
    
        return $totalInvoicePrice;
    }
    

    



    static function CUSTOMERDUE($CUSTOMER_ID, $DATE)
{


    $invoice_amount = FIND::getTotalInvoicePriceByClient($CUSTOMER_ID, $DATE);
    $transection_amount = FIND::getTotalTransectionWithClient($CUSTOMER_ID, $DATE);

    $customer_due = number_format((float)( $invoice_amount   - $transection_amount  ), 2, '.', '');

    return [
        
            'customer_due' => $customer_due,
            'invoice_amount' => $invoice_amount,
            'transection_amount' => $transection_amount
    ];
}


    static function CUSTOMER_LEDGER($ID,$FROM,$TO){


        $movement_array = [];
        $count = 0;


        $date_from = date("Y-m-d", strtotime($FROM));
        $date_to = date("Y-m-d", strtotime($TO));
        $prev_date = date('Y-m-d', strtotime($date_from .' -1 day'));

        $closing_balance = FIND::CUSTOMERDUE($ID,$prev_date);


        $count  = $count+1;
        $movement_array[$count]['serial'] = $count;
        $movement_array[$count]['date'] = $prev_date;
        $movement_array[$count]['time'] = '07:24:22 am';
        $movement_array[$count]['debit'] = $closing_balance['customer_due'];
        $movement_array[$count]['credit'] = 0;
        $movement_array[$count]['description'] = 'Closing Balance';
        $movement_array[$count]['link'] = 'No LInk';



        $ck5 =  DB::conn()->prepare("
        SELECT 
        si.id,
        si.invoice_date,
        si.time,
        si.code,
        si.invoice_no,
        COALESCE(B.in_amount, 0) AS in_amount
    FROM 
        sales_invoice si
    LEFT JOIN 
        account_transection B ON si.transection_id = B.id

        where ( `invoice_date` BETWEEN '".$date_from."' AND '".$date_to."' )  AND `customer_id` = '".$ID."' 
  ");
        $ck5->execute();
        
        $fe_ck5 = $ck5->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck5 AS $fetch5){
        
            $invoice_price = FIND::TOTAL_SALES_INVOICE_PRICE($fetch5['id']);
    
    
               $count  = $count+1;
                $movement_array[$count]['serial'] = $count;
                $movement_array[$count]['date'] = $fetch5['invoice_date'];
                $movement_array[$count]['time'] = $fetch5['time'];
                $movement_array[$count]['debit'] = $invoice_price['invoice_price'];
                $movement_array[$count]['credit'] =  $fetch5['in_amount'];
                $movement_array[$count]['description'] = " Invoice >>  $fetch5[invoice_no] ";
                $movement_array[$count]['link'] = "Sales-Challan-Copy.php?id=$fetch5[id]";
        
              
        }





    
        $ck10 = DB::conn()->prepare("SELECT * FROM `account_transection`  where  `transection_to_id` = '".$ID."' AND  ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   AND `data_inserted_from` =  'Customer Discount'  AND `transection_type` = 'EXPENSE'  " );
        $ck10->execute();
        
        $fe_ck10 = $ck10->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck10 AS $fetch10){
        
               
                $count  = $count+1;
                $movement_array[$count]['serial'] = $count;
                $movement_array[$count]['date'] = $fetch10['transection_date'];
                $movement_array[$count]['time'] = $fetch10['time'];
                $movement_array[$count]['debit'] =$fetch10['out_amount'];
                $movement_array[$count]['credit'] = 0;
                $movement_array[$count]['description'] = "Customer Discount";
                $movement_array[$count]['link'] = "No LInk";
        }
        

        $ck10 = DB::conn()->prepare("SELECT * FROM `account_transection`  where  `transection_to_id` = '".$ID."' AND  ( `transection_date` BETWEEN '".$date_from."' AND '".$date_to."' )   AND `data_inserted_from` =  'Receive From Customer'  AND `transection_type` = 'INCOME'  " );
        $ck10->execute();
        
        $fe_ck10 = $ck10->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck10 AS $fetch10){
        
               
                $count  = $count+1;
                $movement_array[$count]['serial'] = $count;
                $movement_array[$count]['date'] = $fetch10['transection_date'];
                $movement_array[$count]['time'] = $fetch10['time'];
                $movement_array[$count]['debit'] = 0;
                $movement_array[$count]['credit'] = $fetch10['in_amount'];
                $movement_array[$count]['description'] = "Customer Receive";
                $movement_array[$count]['link'] = "No LInk";
        }
        

        $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_customer_ledger");
        $stm->execute();
        
        $stmt2 = DB::conn()->prepare("CREATE TABLE tempTable_customer_ledger (
           id int NOT NULL AUTO_INCREMENT,
            movment_date date  NULL,
            time varchar(255)  NULL,
            note varchar(255)  NULL,
            invoice_amount float(20,2)  NULL,
            receive_amount float(20,2)  NULL,
            link TEXT  NULL,
        
            PRIMARY KEY (id)
        );
        ");
        $stmt2->execute();



        foreach($movement_array as $item) {
           
            $date = date("Y-m-d", strtotime($item['date']));
        
        
        
            $query = DB::conn()->exec("INSERT INTO `tempTable_customer_ledger` 
            ( 
                `id`, `movment_date`,`time`,`note`,`invoice_amount`, `receive_amount`,`link`
            
            ) 
            VALUES
            (
                '0',
                '".$date."',
                '".$item['time']."',
                '".$item['description']."',
                '".$item['debit']."',
                '".$item['credit']."',
                '".$item['link']."'
        
        
            ) ");
        
        }
               
        
    
    }
    
    static function CUSTOMER_CLOSING_LEDGER($ID,$FROM){

        $date_to = date("Y-m-d", strtotime($FROM));
        
    
        $total_invoice_price = 0;
        $total_receive = 0;

        $ck1 = DB::conn()->prepare("SELECT  `id`  FROM `sales_invoice` where  `customer_id`  =  '".$ID."' AND `status` = 'Done' AND ( `invoice_date` < '".$date_to."' ) GROUP BY `invoice_no`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $invoice_info = FIND::TOTAL_SALES_INVOICE_PRICE($fetch1['id']); 
            $total_invoice_price += $invoice_info['invoice_price'];

        }

        
        $ck1 = DB::conn()->prepare("SELECT  sum(`in_amount`) AS `inAmoutnt`   FROM `account_transection` where `transection_type` = 'INCOME' AND `transection_to` = 'Customer' AND `transection_to_id`  =  '".$ID."'  AND ( `transection_date` < '".$date_to."' ) GROUP BY `transection_to_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $total_receive += $fetch1['inAmoutnt'];

        }



    
$closing =  $total_invoice_price-$total_receive;
$prev_date = date('Y-m-d', strtotime($FROM .' -1 day'));

return array(
    'note' => "Opening Balance",
    'closing' =>  $closing,
    'date' =>  $prev_date

);

    
    }



    static function SUPPLIER_LEDGER($ID,$FROM,$TO){


        $movement_array = [];
        $count = 0;


        $date_from = date("Y-m-d", strtotime($FROM));
        $date_to = date("Y-m-d", strtotime($TO));
        
        $closing_balance = FIND::SUPPLIER_CLOSING_LEDGER($ID,$FROM);

        $count  = $count+1;
        $movement_array[$count]['serial'] = $count;
        $movement_array[$count]['date'] = $closing_balance['date'];
        $movement_array[$count]['time'] = '07:24:22 am';
        $movement_array[$count]['qty'] = $closing_balance['closing'];
        $movement_array[$count]['description'] = $closing_balance['note'];
        $movement_array[$count]['type'] = 'PURCHASE';


        $ck1 = DB::conn()->prepare("SELECT  * FROM `purchase` where  `supplier_id`  =  '".$ID."'  AND ( `invoice_date` BETWEEN '".$date_from."' AND '".$date_to."' ) ");
        $ck1->execute();
            if( $ck1->rowCount() > 0 ){

                $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
                foreach($fe_ck1 AS $fetch1){

                    $invoice_info = FIND::TOTAL_PURCHASE_INVOICE_PRICE($fetch1['id']); 

                    $count  = $count+1;
                    $movement_array[$count]['serial'] = $count;
                    $movement_array[$count]['date'] = $fetch1['invoice_date'];
                    $movement_array[$count]['time'] = $fetch1['time'];
                    $movement_array[$count]['qty'] = $invoice_info['invoice_price'];
                    $movement_array[$count]['description'] = "Invoice Created :: <a href=\"purchase_invoice_copy.php?id=$fetch1[id]\">Bill no $fetch1[supplier_bill_no]</a>";
                    $movement_array[$count]['type'] = 'PURCHASE';

            }
           
            
        }

        $ck1 = DB::conn()->prepare("SELECT  * FROM `purches_return` where  `supplier_id`  =  '".$ID."'  AND ( `date` BETWEEN '".$date_from."' AND '".$date_to."' ) ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){

  
                $total_return = $fetch1['quantity']*$fetch1['purches_price'];

if($total_return > 0 ){


                $count  = $count+1;
                $movement_array[$count]['serial'] = $count;
                $movement_array[$count]['date'] = $fetch1['date'];
                $movement_array[$count]['time'] = $fetch1['time'];
                $movement_array[$count]['qty'] = $total_return;
                $movement_array[$count]['description'] = "Purchase Return";
                $movement_array[$count]['type'] = 'RETURN';

}
            
            
        }
    

        $ck1 = DB::conn()->prepare("SELECT  *   FROM `account_transection` where  `transection_to` = 'Supplier' AND `transection_to_id`  =  '".$ID."'  AND ( `transection_date`  BETWEEN '".$date_from."' AND '".$date_to."' )  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $count  = $count+1;
            $movement_array[$count]['serial'] = $count;
            $movement_array[$count]['date'] = $fetch1['transection_date'];
            $movement_array[$count]['time'] = $fetch1['time'];
            $movement_array[$count]['qty'] = $fetch1['out_amount'];
            $movement_array[$count]['description'] = "Payment :: invoice no $fetch1[invoice_no]";
            $movement_array[$count]['type'] = 'PAY';
        }





    

        $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_supplier_ledger");
        $stm->execute();
        
        $stmt2 = DB::conn()->prepare("CREATE TABLE tempTable_supplier_ledger (
            id int NOT NULL AUTO_INCREMENT,
            movment_date date  NULL,
            time varchar(255)  NULL,
            note varchar(255)  NULL,
            PURCHASE float(20,2)  NULL,
            PAY float(20,2)  NULL,
            RET float(20,2)  NULL,

            PRIMARY KEY (id)
        );
        ");
        $stmt2->execute();
        
        
        foreach($movement_array as $item) {
           
            $date = date("Y-m-d", strtotime($item['date']));
        
        
        
            $query = DB::conn()->exec("INSERT INTO `tempTable_supplier_ledger` 
            ( 
                `id`, `movment_date`,`time`,`note`,`PURCHASE`, `PAY`, `RET`
            
            ) 
            VALUES
            (
                '0',
                '".$date."',
                '".$item['time']."',
                '".$item['description']."',
                 IF('".$item['type']."' = 'PURCHASE','".$item['qty']."',0.00),
                 IF('".$item['type']."' = 'PAY','".$item['qty']."',0.00),
                 IF('".$item['type']."' = 'RETURN','".$item['qty']."',0.00)

        
            ) ");
        
        }
       
        
    
    }
    
    static function SUPPLIER_CLOSING_LEDGER($ID,$FROM){

        $date_to = date("Y-m-d", strtotime($FROM));
        
    
    $total_invoice_price = 0;
    $total_return = 0;
    $total_paid  = 0;
        $ck1 = DB::conn()->prepare("SELECT  * FROM `purchase` where  `supplier_id`  =  '".$ID."' AND ( `invoice_date` < '".$date_to."')  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $invoice_info = FIND::TOTAL_PURCHASE_INVOICE_PRICE($fetch1['id']); 
            $total_invoice_price += $invoice_info['invoice_price'];

        }

        
        $ck1 = DB::conn()->prepare("SELECT  * FROM `purches_return` where  `supplier_id`  =  '".$ID."'  AND ( `date` < '".$date_to."' )  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $total_return += $fetch1['quantity']*$fetch1['purches_price'];


        }


        $ck1 = DB::conn()->prepare("SELECT  sum(`out_amount`) AS `OutAmoutnt`   FROM `account_transection` where  `transection_to` = 'Supplier' AND `transection_to_id`  =  '".$ID."'  AND ( `transection_date` < '".$date_to."' ) GROUP BY `transection_to_id`  ");
        $ck1->execute();
        
        $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck1 AS $fetch1){
            $total_paid += $fetch1['OutAmoutnt'];

        }
    
$closing =  $total_invoice_price-($total_paid+$total_return);


$prev_date = date('Y-m-d', strtotime($FROM .' -1 day'));

return array(
    'note' => "Opening Balance",
    'closing' =>  $closing,
    'date' =>  $prev_date

);

    
    }



    static function TOTAL_SALES_INVOICE_PURCHASE_PRICE($ID){

        
        $sub_total = 0;
        $query2 = DB::conn()->prepare("SELECT A.quantity,B.purches_price  FROM  `sales_invoice_item` A JOIN purchase_item B ON (A.serial_no = B.serial_no) WHERE A.`sales_invoice_id` = '".$ID."'  ");
        $query2->execute();
        $fetch_list = $query2->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch2) { 
            $sub_total += number_format((float)( $fetch2['purches_price']*$fetch2['quantity']), 2, '.', '');
        }
        
        
        $invoice_price = number_format((float) $sub_total , 2, '.', '');
                
        return array(
            'invoice_price' => $invoice_price
            
            );
        
            
              }


    static function TOTAL_SALES_INVOICE_PRICE($ID){



        $query = DB::conn()->prepare("SELECT *  FROM  `sales_invoice`  WHERE `id` = '".$ID."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);
        
        if(!empty($fetch['transport_cost'])){ $transport_cost = number_format((float)$fetch['transport_cost'], 2, '.', ''); }else{$transport_cost = 0.00;}
        
        if(!empty($fetch['total_vat_cost'])){ $vat_cost = number_format((float)$fetch['total_vat_cost'], 2, '.', ''); }else{$vat_cost = 0.00;}

        if(!empty($fetch['discount'])){ $discount = number_format((float)$fetch['discount'], 2, '.', ''); }else{$discount = 0.00;}

        
        
        $sub_total = 0;
        $query2 = DB::conn()->prepare("SELECT *  FROM  `sales_invoice_item`  WHERE `sales_invoice_id` = '".$ID."'  ");
        $query2->execute();
        $fetch_list = $query2->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch2) { 
            $sub_total += number_format((float)( $fetch2['sales_price']*$fetch2['quantity']), 2, '.', '');
        }
        
        
        $invoice_price = number_format((float)( ( $sub_total  + $transport_cost + $vat_cost ) - $discount ), 2, '.', '');
        $sub_total_without_other_cost = number_format((float)( ( $sub_total  ) ), 2, '.', '');
        
        
        return array(
        'invoice_price' => $invoice_price,
        'sub_total' => $sub_total,
        'sub_total_without_other_cost' => $sub_total_without_other_cost
        
        
        );
        
            
              }

    
    static function TOTAL_PURCHASE_INVOICE_PRICE($ID){



        $query = DB::conn()->prepare("SELECT *  FROM  `purchase`  WHERE `id` = '".$ID."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);
        
        if(!empty($fetch['transport_cost'])){ $transport_cost = number_format((float)$fetch['transport_cost'], 2, '.', ''); }else{$transport_cost = 0.00;}
        
        if(!empty($fetch['vat_cost'])){ $vat_cost = number_format((float)$fetch['vat_cost'], 2, '.', ''); }else{$vat_cost = 0.00;}

        
        
        $sub_total = 0;
        $query2 = DB::conn()->prepare("SELECT *  FROM  `purchase_item`  WHERE `purchase_id` = '".$ID."'  ");
        $query2->execute();
        $fetch_list = $query2->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch2) { 
            $sub_total += number_format((float)( $fetch2['purches_price']*$fetch2['quantity']), 2, '.', '');
        }
        
        
        $invoice_price = number_format((float)( ( $sub_total  + $transport_cost + $vat_cost ) ), 2, '.', '');
        $sub_total_without_other_cost = number_format((float)( ( $sub_total  ) ), 2, '.', '');
        
        
        return array(
        'invoice_price' => $invoice_price,
        'sub_total' => $sub_total,
        'sub_total_without_other_cost' => $sub_total_without_other_cost
        
        
        );
        
            
              }





  static function SUPPLIER_DUE($SUPPLIER_ID){


    $total_invoice_price = 0;
    $query = DB::conn()->prepare("SELECT `id`  FROM `purchase` where `supplier_id` = '".$SUPPLIER_ID."'  ");
    $query->execute();
    $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) { 
    $invoice_info = FIND::TOTAL_PURCHASE_INVOICE_PRICE($fetch['id']); 
    $total_invoice_price += $invoice_info['invoice_price'];
    }




    $query2 = DB::conn()->prepare("SELECT sum(`out_amount`) AS `OutAmount`  FROM `account_transection` where `transection_to_id` = '".$SUPPLIER_ID."' AND `transection_to` = 'Supplier'  ");
    $query2->execute();
    $fetch_list2 = $query2->fetch(PDO::FETCH_ASSOC);
    $total_paied = $fetch_list2['OutAmount'];


    $total_return = 0;
    $query3 = DB::conn()->prepare("SELECT *   FROM `purches_return` where `supplier_id` = '".$SUPPLIER_ID."' ");
    $query3->execute();
    $fetch_list3 = $query3->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list3 as $fetch3) { 

        $total_return += $fetch3['quantity']*$fetch3['purches_price'];
    }



    $supplier_due = number_format((float)( $total_invoice_price  - $total_paied - $total_return ), 2, '.', '');



    return array(
        'total_paid' => $total_paied,
        'total_invoice_price' => $total_invoice_price,
        'supplier_due' =>  $supplier_due,
        'total_return' =>  $total_return


        );

  }


  
  static function CUSTOMER_DUE($CUSTOMER_ID){


    $total_invoice_price = 0;
    $query = DB::conn()->prepare("SELECT `id`  FROM `sales_invoice` where `customer_id` = '".$CUSTOMER_ID."'  ");
    $query->execute();
    $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) { 
    $invoice_info = FIND::TOTAL_SALES_INVOICE_PRICE($fetch['id']); 
    $total_invoice_price += $invoice_info['invoice_price'];
    }


    
    $query2 = DB::conn()->prepare("SELECT sum(`in_amount`) AS `INAmount`  FROM `account_transection` where `transection_to_id` = '".$CUSTOMER_ID."' AND `transection_to` = 'Customer' ");
    $query2->execute();
    $fetch_list2 = $query2->fetch(PDO::FETCH_ASSOC);
    $total_receive = $fetch_list2['INAmount'];



    $customer_due = number_format((float)( $total_invoice_price  - ($total_receive)), 2, '.', '');



    return array(
        'total_receive' => $total_receive,
        'total_invoice_price' => $total_invoice_price,
        'customer_due' =>  $customer_due


        );

  }





    static function FG_OPENING_STOCK($MODEL){


        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purchase_item`  A  LEFT JOIN `setup_product` B ON (A.`product_id` = B.`id`) WHERE B.`model` = '".$MODEL."' AND A.`status` = 'Done' AND A.`item_type` = 'Opening Stock' GROUP BY B.`model` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }


        return array(
            'total' => $total
            );


      }


      static function FG_LOCAL_PURCHES($MODEL){

        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purchase_item`  A  LEFT JOIN `setup_product` B ON (A.`product_id` = B.`id`) WHERE B.`model` = '".$MODEL."' AND A.`status` = 'Done' AND A.`item_type` = 'Regular' GROUP BY B.`model` ");

        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }


        return array(
            'total' => $total
            );


      }


      static function FG_LOCAL_PURCHES_RETURN($MODEL){


        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `purches_return`  A  LEFT JOIN `setup_product` B ON (A.`product_id` = B.`id`) WHERE B.`model` = '".$MODEL."'  GROUP BY B.`model` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }


        return array(
            'total' => $total
            );


      }


      static function FG_SALES_STOCK_OUT($MODEL){


        
        $ck1 = DB::conn()->prepare("SELECT SUM(A.`quantity`) AS `total`  FROM `sales_invoice_item`  A  LEFT JOIN `setup_product` B ON (A.`product_id` = B.`id`) WHERE B.`model` = '".$MODEL."'  GROUP BY B.`model` ");
        $ck1->execute();
        $fe_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    
        if(!empty($fe_ck1['total']) ){
            $total = $fe_ck1['total'];
        }else{
            $total = 0.00;
        }


        return array(
            'total' => $total
            );


      }









    
    static function PURCHASE_RETURN_CHECK($SERIAL_NO){

        $ck_user1 = DB::conn()->prepare("SELECT sum(`quantity`) as `total_return`  FROM `purches_return` WHERE `serial_no` = '".$SERIAL_NO."'  ");
        $ck_user1->execute();
        $fetch_list = $ck_user1->fetch(PDO::FETCH_ASSOC);

        if(!empty($fetch_list['total_return'])){

            $total = $fetch_list['total_return'];
        }else{
            $total = 0.00;
        }
       

        return array(
            'total_return' => $total
        );
}



    static function UNIQUE_SERIAL_NO($SERIAL_NO){

            $ck_user1 = DB::conn()->prepare("SELECT *  FROM `purchase_item` WHERE `serial_no` = '".$SERIAL_NO."'  ");
            $ck_user1->execute();
            if($ck_user1->rowCount() > 0) {
                
                $mess = "Serial No Not Unique";

            }else{

                $mess = "Unique";
                
            }


            return array(
                'mess' => $mess
            );
}

}


CLASS STOCK {



    static function FG_SERIAL_WISE_STOCK($SERIAL){

$opening_stock  = FIND::FG_OPENING_STOCK_BY_SERIAL($SERIAL);
$local_purches = FIND::FG_LOCAL_PURCHES_BY_SERIAL($SERIAL);
$local_purches_return = FIND::FG_LOCAL_PURCHES_RETURN_BY_RESIAL($SERIAL);
$sales_item = FIND::FG_SALES_STOCK_OUT_BY_SERIAL($SERIAL);


                $TOTAL_STOCK_IN =  
                $opening_stock['total'] + 
                $local_purches['total'] 
                ;


                $TOTAL_STOCK_OUT =  
                $local_purches_return['total']+
                $sales_item['total'] 
                ;
        

                $ITEM_STOCK =  $TOTAL_STOCK_IN-$TOTAL_STOCK_OUT;

        
                return array(
                    'ITEM_STOCK' => $ITEM_STOCK

                    );
        
        
            }

            static function FG_STOCK($MODEL){

                $opening_stock  = FIND::FG_OPENING_STOCK($MODEL);
                $local_purches = FIND::FG_LOCAL_PURCHES($MODEL);
                $local_purches_return = FIND::FG_LOCAL_PURCHES_RETURN($MODEL);
                $sales_item = FIND::FG_SALES_STOCK_OUT($MODEL);
                
                
                
                
                                $TOTAL_STOCK_IN =  
                                $opening_stock['total'] + 
                                $local_purches['total'] 
                                ;
                
                
                                $TOTAL_STOCK_OUT =  
                                $local_purches_return['total']+
                                $sales_item['total'] 
                                ;
                        
                
                                $ITEM_STOCK =  $TOTAL_STOCK_IN-$TOTAL_STOCK_OUT;
                
                
                        
                                return array(
                                    'ITEM_STOCK' => $ITEM_STOCK
                
                                    );
                        
                        
                            }
                


        }

class WORKFLOW 
{

    static function WARRENTY_STAGES($SERIAL_NO,$STAGE_NAME)
    { 
    
        $level_value2 = '';

        $POSTERINFO = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);
        $hr_name = $POSTERINFO['hr_name'];
        
        $purchase_info = SETUP::SETUP_PURCHASE_ITEM($SERIAL_NO);
        $sales_info = SETUP::SETUP_SALES_ITEM($SERIAL_NO);

    
        if($STAGE_NAME == 'Receive From Customer' ){

            $mess = "<h6>পণ্য গ্রহণ স্বীকৃতি </h6><p>আসসালামুয়ালাইকুম <b>$sales_info[customer_name],</b> <br><b>$sales_info[invoice_date]</b> তারিখে  <b>$purchase_info[invoice_no]</b> নং ইনভইসে <b>$sales_info[model]</b> মডেলের <b>$SERIAL_NO</b> প্রোডাক্টটি <b>$sales_info[warranty]</b> Warrenty সুবিদায় ক্রয় করেছেন। SECURITYZONE পক্ষ থেকে <b>$hr_name </b> " . date("d-M-Y")." তারিখে পণ্যটি গ্রহণ করছি</p>";
            $style = 'timeline-item timeline-item-right';
            
            
            }else if($STAGE_NAME == 'Send To Supplier' ){
            
            $mess = '<p>SECURITYZONE পক্ষ থেকে <b>'.$hr_name. ' </b> '.  date("d-M-Y") .' তারিখে, <br>জনাব <b>'.$sales_info['customer_name'].'</b> এর <b>'.$sales_info['invoice_date'].'</b> তারিখে  <b>'.$sales_info['invoice_no'].' </b>নং ইনভইসে ক্রয়কৃত <br><b>'.$sales_info['model'].'</b> মডেলের <b>'.$SERIAL_NO.'</b> সিরিয়ালের প্রোডাক্টটি <br>Suppler '.$purchase_info['supplier_name'].' কাছে হস্তান্তর করছি। </p>';
            
            $style = 'timeline-item';
            
            }else if($STAGE_NAME == 'Receive From Supplier' ){
            
            
            $mess = '<p>SECURITYZONE পক্ষ থেকে <b>'.$hr_name. ' </b> '.  date("d-M-Y") .' তারিখে, <br>জনাব <b>'.$sales_info['customer_name'].'</b> এর <b>'.$sales_info['invoice_date'].'</b> তারিখে  <b>'.$sales_info['invoice_no'].' </b>নং ইনভইসে ক্রয়কৃত <br><b>'.$sales_info['model'].'</b> মডেলের <b>'.$SERIAL_NO.'</b> সিরিয়ালের প্রোডাক্টটি <br>Suppler '.$purchase_info['supplier_name'].'  থেকে গ্রহণ করছি। </p>';
            
            $style = 'timeline-item timeline-item-right';
            
            }else if($STAGE_NAME == 'Return To Customer' ){
            
            $mess = '<h6>পণ্য প্রদান স্বীকৃতি</h6>
            <p><b>'.$sales_info['invoice_date'].'</b> তারিখে  <b>'.$sales_info['invoice_no'].'.  </b>নং ইনভইসে <b>'.$sales_info['model'].'</b> মডেলের <b>'.$SERIAL_NO.'</b> প্রোডাক্টটি <b> SECURITYZONE </b>পক্ষ থেকে '.$hr_name. ' </b> '.  date("d-M-Y") .' তারিখে Customer এর কাছে Send করছি<p>  ';
            
            $style = 'timeline-item';
            
            }else{
            $mess = '';
            $style = '';
            }


            $level_value2 .= '<input type="hidden" name="serial_no" id="serial_no" value="'.$SERIAL_NO.'" >
            <input type="hidden" name="stage_name" id="stage_name" value="'.$STAGE_NAME.'" >';
        


            if($STAGE_NAME == 'Receive From Supplier' ){

     
                $level_value2 .= '<div class="timeline-item timeline-main">
                <div class="timeline-date" style="right: -95px;width: 190px;">'.$STAGE_NAME.'</div>
            </div>
            
            <div class="'.$style.'">
                <div class="timeline-item-info">'.date("d-M-Y").'</div>
                <div class="timeline-item-icon"><span class="fa fa-print"></span></div>
                <div class="timeline-item-content">
                    <div class="timeline-heading">
                    </div>
                    
                   
                    <div class="timeline-body">';
                                            
                   
                    $level_value2 .= '<div class="panel panel-default tabs">                            
        <ul class="nav nav-tabs" role="tablist">';
    
            $level_value2 .= '<li class="active"><a href="#tab-firstSame" role="tab" data-toggle="tab">Same Product</a></li>';
        
            $level_value2 .= '<li><a href="#tab-firstNew" role="tab" data-toggle="tab">New Product</a></li></ul>                            
        <div class="panel-body tab-content">
            <div class="tab-pane active" id="tab-firstSame">';
    
                $level_value2 .= '<p id="mess1">SECURITYZONE পক্ষ থেকে <b>'.$hr_name. ' </b> '.  date("d-M-Y") .' তারিখে, <br>জনাব <b>'.$sales_info['customer_name'].'</b> এর <b>'.$sales_info['invoice_date'].'</b> তারিখে  <b>'.$sales_info['invoice_no'].' </b>নং ইনভইসে ক্রয়কৃত <br><b>'.$sales_info['model'].'</b> মডেলের <b>'.$SERIAL_NO.'</b> সিরিয়ালের প্রোডাক্টটি <br>Suppler '.$purchase_info['supplier_name'].'  থেকে গ্রহণ করছি। </p>';
            
           
                $level_value2 .= '<input type="text" name="note1" id="note1" value="" class="form-control" placeholder="write a note" ><input type="hidden" name="receive_type1" id="receive_type1" value="same_product" ><br>';

                $level_value2 .= '<input type="button" name="confirm_supplier_receive1" id="confirm_supplier_receive1" value="Confirm Receive" onclick="savesupplierReturnSameProduct()"  class="btn btn-info block">';
               
            $level_value2 .= '</div>
    
    
    
            <div class="tab-pane" id="tab-firstNew">';
                
            $level_value2 .= '<input placeholder="insert serial number"  type="text"  name="serial_no_new" id="serial_no_new" class="form-control" value="">
            <span id="serial_no_div"></span>
    <br>';

            $level_value2 .= '<p id="mess2">SECURITYZONE পক্ষ থেকে <b>'.$hr_name. ' </b> '.  date("d-M-Y") .' তারিখে, <br>জনাব <b>'.$sales_info['customer_name'].'</b> এর <b>'.$sales_info['invoice_date'].'</b> তারিখে  <b>'.$sales_info['invoice_no'].' </b>নং ইনভইসে ক্রয়কৃত <br><b>'.$sales_info['model'].'</b> মডেলের <b>'.$SERIAL_NO.'</b> সিরিয়ালের প্রোডাক্টটির পরিবর্তন করে <br>Suppler <b id="productText"></b> প্রোডাক্টটি '.$purchase_info['supplier_name'].'  থেকে গ্রহণ করছি। </p>';


            
    $level_value2 .= '<input type="text" name="note2" id="note2" value="" class="form-control" placeholder="write a note" ><input type="hidden" name="receive_type2" id="receive_type2" value="new_product" >

    <p id="new_recive_text"></p>
                <input  type="button" name="confirm_supplier_receive2" id="confirm_supplier_receive2" value="Confirm Receive" 
    onclick="savesupplierReturnNewProduct()" 
    class="btn btn-danger block">
            </div>
            
        </div>
    </div> ';     
    $level_value2 .= '</div>
                             
                    
                </div>
            </div>';     


            }else{


             
        
            $level_value2 .= '<div class="timeline-item timeline-main">
            <div class="timeline-date" style="right: -95px;width: 190px;">'.$STAGE_NAME.'</div>
        </div>
        
        <div class="'.$style.'">
            <div class="timeline-item-info">'.date("d-M-Y").'</div>
            <div class="timeline-item-icon"><span class="fa fa-print"></span></div>
            <div class="timeline-item-content">
                <div class="timeline-heading"></div>
                


                <input type="hidden" name="mess" id="mess" value="'.$mess.'" >


                <div class="timeline-body">
                '.$mess.'                               
                </div>





                <input type="text" name="note" id="note" value="" class="form-control" placeholder="write a note" >
                         
                <div class="timeline-footer">
                <input type="button" name="confirm_action" id="confirm_action" value="Confirm" 
                onclick="savewarrentymess()" 
                class="btn btn-info block">
                </div>
            </div>
        </div>';    

            

    }
        

        
            
            return array(
                'warrenty_action' => $level_value2
    
                );
                


    
    }
  
    static function WARRENTY_DETAILS($SERIAL_NO)
    { 
        
        
        $level_value = '';
    
        $qry = DB::conn()->prepare("SELECT A.*  
        FROM `purchase_item` A  where A.`serial_no` = '".$SERIAL_NO."' ");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        if ($qry->rowCount() > 0)
        { 
        
            $product_info = SETUP::SETUP_PURCHASE_ITEM($SERIAL_NO);
    
            // $sales_info = SETUP::SETUP_SALES_ITEM($SERIAL_NO);
          //  $warenty = WARRENTY::WARRENTY_DETAILS($SERIAL_NO);
           
        
           // $history = WARRENTY::WARRENTY_DETAILS($SERIAL_NO);
        
        
          
        
        
            $level_value .='
        <div class="panel panel-default" style="padding-top:15px;">
            
            <div class="panel-body scroll" style="height: auto;">';     
        
              
        
        $level_value .='<div class="row">
        
        <div class="col-md-12">
        
        <div class="panel panel-default tabs">                            
            <ul class="nav nav-tabs" role="tablist">
                <li class="active"><a href="#tab-first" role="tab" data-toggle="tab">Product History</a></li>
                <li><a href="#tab-second" role="tab" data-toggle="tab">Activity</a></li>
               
            </ul>                            
            <div class="panel-body tab-content">';
        
        
            $level_value .='<div class="tab-pane active" id="tab-first">';
        
            $level_value .='<table class="table table-bordered" style="white-space:nowrap;">';
              
            $level_value .='<tbody>';
        
            $level_value .='<tr class="info">
        
            <th colspan="3" style="text-align:center"><b >Product Information</b></th>
        
            </tr>
            <tr class="warning">
            <td>Serial</td>
            <td colspan="2">'.$product_info['serial_no'].'</td>
            </tr>
            <tr class="warning">
            <td>Product Name</td>
            <td colspan="2">'.$product_info['product_name'].'</td>
            </tr>
    
            <tr class="warning">
            <td>Modal</td>
            <td colspan="2">'.$product_info['model'].'</td>
            </tr>
            <tr class="warning">
            <td>Category</td>
            <td colspan="2">'.$product_info['category_name'].'</td>
            </tr>
            <tr class="warning">
            <td>Sefty Stock</td>
            <td colspan="2">'.$product_info['safty_stock'].'</td>
        
            </tr>
            <tr class="warning">
            <td>Warranty</td>
            <td colspan="2">'.$product_info['warranty'].'</td>
            </tr>';
        
            $level_value .='<tr class="info">
        
            <th colspan="3" style="text-align:center"><b >Purches Information</b></th>
        
            </tr>
            <tr class="warning">
            <td>Supplier</td>
            <td colspan="2">'.$product_info['supplier_name'].'</td>
            </tr>
            <tr class="warning">
            <td>Purches Date</td>
            <td colspan="2">'.$product_info['invoice_date'].'</td>
            </tr>
            <tr class="warning">
            <td>Invoice</td>
            
            <td colspan="2"><a target= "_BLINK" href="purchase_invoice_copy.php?id='.$product_info['purchase_id'].'">'.$product_info['invoice_no'].'</a></td>
            </tr>
            <tr class="warning">
            <td>Purches Price</td>
            <td colspan="2">'.$product_info['purches_price'].'</td>
        
            </tr>
        
            <tr class="warning">
            <td>Recent Stock</td>
            <td colspan="2">'.$product_info['quantity'].'</td>
        
            </tr>
            ';
        
          
            $level_value .='<tr class="info">
            
            <th colspan="3" style="text-align:center"><b>Sales Information</b></th>
           
        
            </tr>';
    
      
    
            $qry = DB::conn()->prepare("SELECT A.*  
            FROM `sales_invoice_item` A  where A.`serial_no` = '".$SERIAL_NO."' ");
            $qry->execute();
            $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
            if ($qry->rowCount() > 0)
            { 
                $sales_info = SETUP::SETUP_SALES_ITEM($SERIAL_NO);
        
    
            $level_value .='<tr class="warning">
            <td>Customer Name</td>
            <td colspan="2">'.$sales_info['customer_name']. ' <br>' .  $sales_info['mobile'] . '<br>' . $sales_info['address'] .'</td>
            </tr>
            <tr class="warning">
            <td>Sale Date</td>
            <td colspan="2">'.$sales_info['invoice_date'].'</td>
            </tr>
            <tr class="warning">
            <td>Invoice</td>
            <td colspan="2"><a target= "_BLINK" href="Sales-Challan-Copy.php?id='.$sales_info['sales_invoice_id'].'">'.$sales_info['invoice_no'].'</a></td>
            </tr>
        
          
            <tr class="warning">
            <td>Sale Price</td>
            <td colspan="2">'.$sales_info['sales_price'].'</td>
            </tr>
        
            <tr class="warning">
            <td>Sale Qty</td>
            <td colspan="2">'.$sales_info['quantity'].'</td>
            </tr>
        
            <tr class="warning">
            <td>Sale Warrenty</td>
            <td colspan="2">'.$sales_info['warranty'].'</td>
            </tr>
        
        
            <tr class="warning">
            <td>Sales Person</td>
            <td colspan="2"></td>
            </tr>';

            $CHECK_WARRANTY_DATA = 'YES';
        }else{
            $level_value .='<tr class="warning">
            <td></td>
            <td colspan="2">Not Sold Yet</td>
            </tr>';
            $CHECK_WARRANTY_DATA = 'NO';
        }
        
           // $level_value .= $history['warrenty_history'];
           
            $level_value .='</tbody>';
            $level_value .='</table>';
        
            $level_value .='</div>';
        
        
            $level_value .='<div class="tab-pane" id="tab-second">';
        
            $level_value .= '<div id="warrentyalertBox"></div><div class="row" style="padding-top:15px;">
            <div class="col-md-12"><div class="timeline">';
        
            if($CHECK_WARRANTY_DATA == 'YES'){

                if($sales_info['warranty'] == 'None'){
        
                    $level_value .= 'No Warrenty given during sale';
        
                }else{
            
                    $now = time(); 
                    $now_date = date("Y-m-d");
                    $explode_warrenty = explode("_","$sales_info[warranty]");
                    $warrenty_last_date = date("Y-M-d", strtotime("+$explode_warrenty[0] $explode_warrenty[1]" . $now_date));
            
            
                    $your_date = strtotime("$warrenty_last_date");
                    $datediff = $now - $your_date;
                
                    $warrenty_ends =  round($datediff / (60 * 60 * 24));
                
            $sl =1;
                     $query = DB::conn()->prepare("SELECT * FROM `warrenty`  WHERE `serial_no` = '".$SERIAL_NO."'  "); 
                        $query->execute();
                        $query_history = $query->fetchAll(PDO::FETCH_ASSOC);
                            foreach($query_history AS $fetch)
                {
                    
              
                     $sl++;
                
                     if($sl  % 2 == 0 ){
                         $style = 'right';
                    }else{
                        $style = 'left';
                    }

                    $level_value .= '<div class="timeline-item timeline-main">
                    <div class="timeline-date" style="right: -95px;width: 190px;">'.$fetch['stage'].'</div>
                </div>
                
                
                <div class="timeline-item timeline-item-'.$style.'">
                    <div class="timeline-item-info">' . $fetch['date'].'</div>
                    <div class="timeline-item-icon"><span class="fa fa-print"></span></div>
                    <div class="timeline-item-content"> 
                        <div class="timeline-heading">
                        </div>
                        <div class="timeline-body">
                        '.$fetch['message'].' <br>
                        Note: '.$fetch['note'].'                               
                        </div>
                     
                
                        
                    </div>
                </div>';    
                
                }
            
            
            
                    if($warrenty_ends < 0){
            
            
                        $query = DB::conn()->prepare("SELECT `stage` FROM `warrenty`  WHERE `serial_no` = '".$SERIAL_NO."'  ORDER BY `last_modify` DESC LIMIT 1 "); 
                        $query->execute();
                        $query_history = $query->fetch(PDO::FETCH_ASSOC);
                      if  ($query->rowCount() > 0)
            {
            
                if( $query_history['stage'] == 'Previous History' ){
            
            
                    $level_value .= '';
            
                }else if($query_history['stage'] == 'Return To Customer'){
            
                 $stage = WORKFLOW::WARRENTY_STAGES($SERIAL_NO,'Receive From Customer');
               $level_value .= $stage['warrenty_action'];
        
                }else if($query_history['stage'] == 'Receive From Supplier'){
            
                  $stage = WORKFLOW::WARRENTY_STAGES($SERIAL_NO,'Return To Customer');
                $level_value .= $stage['warrenty_action'];
                  
                }else if($query_history['stage'] == 'Send To Supplier'){
            
                $stage = WORKFLOW::WARRENTY_STAGES($SERIAL_NO,'Receive From Supplier');
                 $level_value .= $stage['warrenty_action'];
                }else if($query_history['stage'] == 'Receive From Customer'){
            
                 $stage = WORKFLOW::WARRENTY_STAGES($SERIAL_NO,'Send To Supplier');
                 $level_value .= $stage['warrenty_action'];
                }else{
                  $level_value .='';
                }
            
            }else{
                  $stage = WORKFLOW::WARRENTY_STAGES($SERIAL_NO,'Receive From Customer');
                  $level_value .= $stage['warrenty_action'];
            
            }
                       
            
            
            
            
            
                    }
            
                }
                



            }else{
                   $level_value .='Activity will start after sale';
            }

          
            $level_value .='</div>';
            $level_value .='</div>';
            $level_value .='</div>';
        
        
        
            $level_value .='</div>';
        
            $level_value .='</div>';
        
            $level_value .='</div>';
        
            $level_value .='</div>';
            $level_value .='</div>';
            $level_value .='</div>';
        
        
        
        }else{
        
            $level_value = 'No Serial No Found';
        }
        
        return array(

            'report' =>  $level_value
    
    
            );



    }
   

    static function PURCHASE($TYPE,$ID)
    {


        $purchase_info = SETUP::LOCAL_PURCHES($ID);

    
        $report = '';
    
        if($TYPE == 'Purches Return' ){


        $report .= '<table style="width:100%;" class="table datatable_simple">
        <tr><th colspan="8" style="text-align:center;font-size:18px">'.$TYPE.'</th></tr> 
        <tr><th colspan="8" style="text-align:center;font-size:12px">Invoice No. '.$purchase_info['invoice_no'].'</th></tr> 
        <tr><th colspan="8" style="text-align:center;font-size:12px">Supplier Name'.$purchase_info['supplier_name'].'</th></tr> 

         <input type="hidden" id="id"  name="id"  value="'.$ID.'">
         <input type="hidden" id="supplier_id"  id="supplier_id"  value="'.$purchase_info['supplier_id'].'">
            <tr>
                <th>Sl</th>
                <th>Serial No</th>
                <th>Quantity </th>
                <th>Total Return</th>

                <th>Return Now</th>
            </tr>';

        $total_qyantity = 0;
        $total_total_receive  = 0;
        $sl =1;
        $count = 0;
        $query = DB::conn()->prepare("SELECT A.* FROM `purchase_item` A  where A.`purchase_id` = '".$ID."' order by A.`date` DESC  ");
        $query->execute();
        $rowCount =$query->rowCount();
        $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch ) {
        $count = $count + 1;
        $check_purchase_retuen = FIND::PURCHASE_RETURN_CHECK($fetch['serial_no']);

        $total_receive = 00;
        $total_reject = 00;


 

        $report .= '<input value="'.$fetch['quantity'].'"  type="hidden" name="actual_quantity[]" id="actual_quantity'.$count.'" data-srno="'.$count.'" class="form-control actual_quantity"/> ';

        $report .= '<input value="'.$fetch['product_id'].'"  type="hidden" name="product_id[]" id="product_id'.$count.'" data-srno="'.$count.'" class="form-control product_id"/> ';

        $report .= '<input value="'.$fetch['serial_no'].'"  type="hidden" name="serial_no[]" id="serial_no'.$count.'" data-srno="'.$count.'" class="form-control serial_no"/> ';

        $report .= '<input value="'.$fetch['purches_price'].'"  type="hidden" name="purches_price[]" id="purches_price'.$count.'" data-srno="'.$count.'" class="form-control purches_price"/> ';


            $report .= '<tr class="tr'. $count .'">';
            $report .= '<td>'.$sl++.'</td>';
            $report .= '<td>'.$fetch['serial_no'].'</td>';
            $report .= '<td>'.$fetch['quantity'].'</td>';
            $report .= '<td>'.$check_purchase_retuen['total_return'].'</td>';
            $report .= '<td>';


            $report .='<input type="number" name="return_now[]" id="return_now'.$count.'" data-srno="'.$count.'" class="form-control return_now" value="0.00"/> ';

        
            $report .= '</td>';



            $report .= '</tr>';

    $total_qyantity += $fetch['quantity']; 
    $total_total_receive  += $total_receive;

        }

        $report .='<tr>
                       
        <input type="hidden" name="total_item" id="total_item" value="'.$rowCount.'"/>
        <th style="text-align:center;color:red" colspan="4" id="action_bar">';
        $report .='<input type="button" onclick="update_return_fg_local_purches();"   value="Update Receive">';



    $report .='</tr>';

    $report .='</table>';
        }

        return array(

            'report' =>  $report
    
    
            );
    }


  
}



class TEMPLET 
{

   

    static function TEMPLET_CONTENT($PAGENAME,$RELATEDID)
    {

        $access = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);


        if($PAGENAME == 'Dashboard' ){



            $content = '';
            

        }else if ($PAGENAME == 'Welcome'){



            $com_profile = SETUP::SETUP_COMPANY('Active');
   

          
     
         $content = ' <div class="error-container animated flash" >
         <div class="error-text">'.$com_profile['company_name'].'</div>
         <div class="error-subtext">'.$com_profile['company_address'].' <br>'.$com_profile['company_phone']. '<br>'.$com_profile['company_email'].'</div>            
     </div>';
     

     
}else if($PAGENAME == 'Employee-Personal-Profile'){



    $DATA  = SETUP::ADMIN_SETUP($_GET['related_id']);
    $related_id = $DATA['employee_id'];
    $hr_name = $DATA['hr_name'];
    $fa_name = '';
    $mo_name = '';
    $birth_date = '';
    $mob_no = '';
    $photo = $DATA['photo'];
$email =  '';
    if(!empty($photo)){
       $ck_logo = '<a target="_blink" href="upload/employee_photo/'.$photo.'" > Click here to see the logo </a>';
    }else{
        $ck_logo = 'No Logo';
    }


    
        $content = '<div class="row animated bounceIn">
        <div class="col-md-12">
    
            <div class="panel panel-default">
                <div class="panel-body">
                <form id="myform">
                
                <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
              </div>
    
                <table class="table table-hover table-condensed table-striped table-bordered">
                    <tbody> 
                    <tr>
                            <th>Name <input type="hidden" name="related_id" id="related_id" value="'.$related_id.'" > <input type="hidden" name="ad_id" id="ad_id" value="'.$_GET['related_id'].'" ></th>
                            <td><input type="text" class="form-control" value="'.$hr_name.'" name="hr_name" id="hr_name"></td>
                    </tr>

                    <tr>
                    <th>Father Name </th>
                    <td><input type="text" class="form-control" value="'.$fa_name.'" name="fa_name" id="fa_name"></td>
            </tr>

            
            <tr>
            <th>Mother Name </th>
            <td><input type="text" class="form-control" value="'.$mo_name.'" name="mo_name" id="mo_name"></td>
    </tr>

    
    <tr>
    <th>Birth Date </th>
    <td><input type="text" class="date form-control" value="'.$birth_date.'" name="birth_date" id="birth_date"></td>
</tr>


<tr>
<th>Mobile</th>
<td><input type="text" class="form-control" value="'.$mob_no.'" name="mob_no" id="mob_no"></td>
</tr>


    <tr>
<th>Image </th>
<td><input type="file" class="fileinput btn-primary" accept=".xls,.xlsx,.jpg,.pdf,.jpeg,.docx,.doc" name="photo" id="photo"  title="Browse & Upload" >
<span class="help-block"  id="load_msg_company_logo">'.$ck_logo.'</span>
</td>
</tr>


            
            <tr>
            <th>Email </th>
            <td><input type="text" class="form-control" value="'.$email.'" name="email" id="email"></td>
    </tr>



        <tr>
            
            <td style="text-align:center;" colspan=2><input type="button" name="update_personal_profile" id="update_personal_profile" class="btn btn-primary" value="Save Profile"></td>
        </tr>
                  </tbody> 
              </table>
            </form>  
                    
            </div>
    
        </div>
    </div>';






    }else if($PAGENAME == 'User-Management'){
    
        if($RELATEDID == 'New'){
           
    
            $active_class1 = 'active';
            $active_class2 = '';
            $related_id = 'new_id';
            $employee_id = '';
            $user_type = '';
    
            $brunch_id = '';
            $user_password = '';
            $employee_id = '';
            $employee_name = '';
            $username = '';
            }else{
                $info = SETUP::ADMIN_DATA_BY_EMPLOYEEID($RELATEDID);
    
                $related_id = $info['id'];
                $employee_id =  $info['employee_id'];
                $user_type = $info['user_type'];
                $employee_name = $info['employee_name'];
                $username = $info['username'];
                $brunch_id =  $info['brunch_id'];
                $user_password =  $info['dypricpt_pass'];
        
                $active_class2 = 'active';
                $active_class1 = '';
            }
    
    $content = '';
    
    $content .=  
    
    
    '<div class="row">
        <div class="col-md-12">
        
            <form class="form-horizontal">
                          <input type="hidden" id="related_id" name ="related_id" value="'.$related_id.'">    
                <div class="panel panel-default tabs">                            
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="'.$active_class1.'"><a href="#tab-first" role="tab" data-toggle="tab"> User Info</a></li>
                        <li  class="'.$active_class2.'"><a href="#tab-third" role="tab" data-toggle="tab">Permission</a></li>
                        <li><a href="Setup/User-Management/New" >Create New </a></li>
    
                    </ul>
                    <div class="panel-body tab-content">
                        <div class="tab-pane '.$active_class1.'" id="tab-first">';
                           
                        if($employee_id == ''){
                            $content .= '<div class="form-group">
                                <label class="col-md-3 col-xs-12 control-label">Employee Name</label>
                <div class="col-md-6 col-xs-12"> 
                
                    <select data-live-search="true" onchange="get_employee_details(this.value);" class="select form-control" required id="employee_id" name="employee_id" data-rel="chosen">
                    <option value="">Select One</option>';
            $qry = DB::conn()->prepare("SELECT * FROM `setup_employee`  ORDER BY `id` ASC");
            $qry->execute();
            $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
             foreach($fetch_list AS $fetch) { 
                $content .=  '<option ';
                if($employee_id == $fetch['id']){
                    $content .=  'selected="selected"';
                }else{
    
                }
                $content .= ' value="'.$fetch['id'].'">'.$fetch['code'].' - '.$fetch['name'].'</option>'; 
             } 
             $content .= '</select> </div>
             </div> ';
                }else{
    
                    $content .= '<div class="form-group">
                    <label class="col-md-3 col-xs-12 control-label">Employee Name</label>
                    <div class="col-md-6 col-xs-12">                                            
                    <input type="hidden" id="employee_id" value="'.$employee_id.'"> <input style="color:green;" id="employee_name" readonly class="form-control" type="text"  value="'.$employee_name.'">
                    </div>
                    </div>
    
                    <div class="form-group">
                    <label class="col-md-3 col-xs-12 control-label">username</label>
                    <div class="col-md-6 col-xs-12">                                            
                    <input style="color:green;" id="username"  class="form-control" type="text"  value="'.$username.'">
                    </div>
                    </div>';
    
                  
                    
                }                                                                                                                                                       
                                         
                
    
                $content .= '
    
                            <div id="load_emailoyee_details" style="padding-bottom:15px;"></div>
    
                           
                            <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">Password</label>
                            <div class="col-md-6 col-xs-12">                                            
                            <input style="color:green;" id="user_password" class="form-control" type="text"  value="'.$user_password.'">
                            </div>
                            </div>
                            
    
                            <div class="form-group">
                                <label class="col-md-3 col-xs-12 control-label">Select Brunch</label>
                <div class="col-md-6 col-xs-12">                                                                                                                                                        
                                    <select data-live-search="true" class="select form-control" required id="brunch_id" name="brunch_id" data-rel="chosen">
                                        <option value="">Select One</option>';
                                $qry = DB::conn()->prepare("SELECT * FROM `setup_brunch`  ORDER BY `id` ASC");
                                $qry->execute();
                                $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
                                 foreach($fetch_list AS $fetch) { 
                                    $content .=  '<option ';
                                    if($brunch_id == $fetch['id']){
                                        $content .=  'selected="selected"';
                                    }else{
                    
                                    }
                                    $content .= ' value="'.$fetch['id'].'">'.$fetch['brunch'].'</option>'; 
                                 } 
                                 $content .= '</select>                                                  
                                </div>
                            </div>
    
                            <div class="form-group">
                            <label class="col-md-3 col-xs-12 control-label">User Type</label>
            <div class="col-md-6 col-xs-12">                                                                                                                                                        
                                <select data-live-search="true" class="select form-control" required id="user_type" name="user_type">
                                    <option value="">Select One</option>';
                                    
                                  $content .='<option '; if($user_type == 'Admin'){ $content .=  'selected="selected"'; } $content .=  ' value="Admin">Admin</option>';
                                  $content .='<option '; if($user_type == 'Editor'){ $content .=  'selected="selected"'; } $content .=  ' value="Editor">Editor</option>';
                                  $content .='<option '; if($user_type == 'Viewer'){ $content .=  'selected="selected"'; } $content .=  ' value="Viewer">Viewer</option>';
    
    
                                
                             $content .= '</select>                                                  
                            </div>
                        </div>

                        <div class="form-group">
                        <label class="col-md-3 col-xs-12 control-label"></label>
        <div class="col-md-6 col-xs-12">                                                                                                                                                        
        <input type="button" id="create_user" value="Create User" class="btn btn-info pull-right">                                             
                        </div>
                    </div>


    
                        </div>
    
                                                           
                        <div class="tab-pane '.$active_class2.'" id="tab-third">';
                            
                        $content .= '<div class="row">
            <div class="col-md-12">
            
                <div class="panel panel-default">
                    <div class="panel-body" id="load_table">';
                   
                
    if($RELATEDID == 'New'){
        $content .= '<b style="color:red">Need To Save The User First</b>';
    
    }else{
        
    
    
                    $content .= '<table class="table datatable">
    <thead>
      <tr>
        <th>sl</th>
        <th>Menu Name</th>
        <th>Section</th>
        <th>Type</th>
        <th>Action</th>
    
      </tr>
    
    </thead><tbody>'; 
    
        $sl =1;
        $qry = DB::conn()->prepare("SELECT * FROM `menu_list`  ORDER BY `parent_id` ");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    
    
            if ($qry->rowCount() > 0)
            {
                foreach($fetch_list AS $fetch) {
    
                  $ck_access = SETUP::MENU_PERMISSION($fetch['id'],$RELATEDID);
    
                  
                      
                            $content .= '<tr>
                            <td>'.$sl++.'</td>
                            <td><b style="color:blue">'.$fetch['menu'].'</b></td>
                            <td>'.$fetch['section'].'</td>
                            <td>'.$fetch['type'].'</td>';
                            
                            
                            $content .=  '<td>';
                            $content .= '<label class="switch switch-small"><input type="checkbox" '.$ck_access['view_check'].' 
                            onchange="give_access(this.value);" value="'.$fetch['id'].'" id="view_check_'.$fetch['id'].'" /><span></span></label>';
                            $content .=  '</td>';
            
                        
                    $content .=  '</tr>';
                }
            
            }
                            
            $content .=  '<tr><input type="button" id="create_user" value="Create User" class="btn btn-info pull-right"></tr>';          
            $content .= '</tbody> 
                  </table>';
                }
                 $content .=' </div>
                        
                </div>
            
            </div>
            </div>';
    
    
                       $content .=' </div>
                        <div class="tab-pane" id="tab-fourth">
                        </div>
                    </div>
                    <div class="panel-footer">';  
                    $content .= ' <br>';   
                    $content .'</div>
                </div>                                
            
            </form>
            
        </div>
    </div>              ';      
    
    $content .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable">
            <thead>
            <th>Sl</th>
            <th>Code</th>
            <th>Employee Name</th>
            <th>Employee Type</th>
            <th>Action</th>
            </thead>
                <tbody>'; 
    $sl =1;
    $qry = DB::conn()->prepare("SELECT * FROM `admin`  ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    if ($qry->rowCount() > 0)
    {
        foreach($fetch_list AS $fetch) {
            $get_employeeid = SETUP::ADMIN_SETUP($fetch['id']);
    
            $content .= '<tr>
            <th>'.$sl++.'</th>
            <th>'.$get_employeeid['employee_code_with_prefix'] .' </th>
            <th>'. $get_employeeid['hr_name'].'</th>
            <th>'. $fetch['user_type'].'</th>
            <th><a href="Setup/User-Management/'.$get_employeeid['employee_id'].'">Edit</a></th>
           </tr>';
        }
    
    }
                    
                      
    $content .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';
    
    

}else if($PAGENAME == 'Product-Setup'){


    include('xml_product_list.php');
    $xml_product_list = simplexml_load_file("xml_productList.xml");

    if($RELATEDID == 'New'){
        $product_info = SETUP::SETUP_CODE('setup_product');

        $product_name = '';
        $category_name = '';
        $model = '';
        $code = $product_info['code'];
        $safty_stock = '';
        $related_id = 'new_id';
        
        }else{
        
        $DATA  = SETUP::SETUP_PRODUCT($RELATEDID);
        
        $product_name = $DATA['product_name'];
        $related_id =  $DATA['id'];
        $category_name = $DATA['category_name'];
        $code = $DATA['code'];
        $model = $DATA['model'];
        $safty_stock = $DATA['safty_stock'];

        
        
        }
            $content = '<div class="row animated bounceIn">
            <div class="col-md-12">
        
                <div class="panel panel-default">
                    <div class="panel-body">
                    <form id="myform">
                    
                    <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                  </div>
        
                    <table class="table table-hover table-condensed table-striped table-bordered">
                        <tbody> 
                        <input type="hidden" name="related_id" id="related_id" value="'.$related_id.'" > 
                        <tr style="display:none">
                        <th>Product Code  </th>
                        <td><input type="text" READONLY  class="form-control" value="'.$code.'" name="product_code" id="product_code"></td>
                        </tr>

                        <tr>
                        <th>Product Name</th>
                        <td><input type="text" class="form-control" value="'.$product_name.'" name="product_name" id="product_name"></td>
                        </tr>

                        <tr>
                        <th>Category   </th>
                        <td>';
                      
                        $content .= '<input type="text" class="form-control" value="'.$category_name.'" name="category_name" id="category_name">';
                        

                        $content .= '</td>
                        </tr>
             



                        <tr>
                        <th>Model</th>
                        <td><input type="text" class="form-control" value="'.$model.'" name="model" id="model"></td>


                        </tr>
                        <tr>
                        <th>Safty Stock</th>
                        <td><input type="text" class="form-control" value="'.$safty_stock.'" name="safty_stock" id="safty_stock"></td>


                   

                            <tr>
                                
                                <td style="text-align:center;" colspan=2><input type="button" name="save_product" id="save_product" class="btn btn-primary" value="Save Product"></td>
                            </tr>
                      </tbody> 
                  </table>
                </form>  
                        
                </div>
        
            </div>
        </div>';
        
        $content .= '<div class="row">
        <div class="col-md-12">
        
            <div class="panel panel-default">
                <div class="panel-body" id="load_table">
               
                <table class="table datatable">
                <thead>
                <th>Sl</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Model</th>
                <th>Action</th>
                </thead>
                    <tbody>'; 
                    $sl=1;
                    foreach ( $xml_product_list->ROW as  $value ) { 
                $content .= '<tr>
                <th>'.$sl++.'</th>
                <th>'.$value['product_name'].'</th>
                <th>'.$value['category_name'].'</th>
                <th>'.$value['model'].'</th>
                <td><a href="Setup/Product-Setup/'.$value['id'].'" ><i class="fa fa-edit danger"></i><a></td>
               </tr>';
            }
        
    
                        
                          
        $content .= '</tbody> 
              </table>
              </div>
                    
            </div>
        
        </div>
        </div>';


    
    
}else if($PAGENAME == 'Block-User'){
    
    $content = '';
    $content .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable">
            <thead>
            <th>Sl</th>
            <th>Code</th>
            <th>Employee Name</th>
            <th>Details</th>
            <th>Action</th>
            </thead>
                <tbody>'; 
    $sl =1;
    $qry = DB::conn()->prepare("SELECT * FROM `admin`  ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    if ($qry->rowCount() > 0)
    {
        foreach($fetch_list AS $fetch) {
            $get_employeeid = SETUP::ADMIN_SETUP($fetch['id']);
          if($fetch['hr_status'] == 'Active'){ $checked  = 'checked' ;}else{ $checked  = '';}
            $content .= '<tr>
            <th>'.$sl++.'</th>
            <th>'.$get_employeeid['employee_code_with_prefix'] .' </th>
            <th><input type="text" readonly value="'. $get_employeeid['hr_name'].'" class="form-control text-danger" id="emp_name"></th>
            <th>'.$fetch['hr_status'].'</th>
            <td><label class="switch switch-small"><input onchange="block_user(\''.$fetch['id'].'\');" type="checkbox"  '.$checked.' id="user_block" /><span></span></label></td>
           </tr>';
        }
    
    }
                    
                      
    $content .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';

        
    
}else if($PAGENAME == 'User-Activity'){

  

    if($RELATEDID == 'New'){
    $show_activity_line = 'No';
    $photo = 'no_image.jpg';
    $name = 'Mr. Nobody';
    $code = '';
    $present_department = '';
    $mob_no = '';
    $email = '';
    $admin_id = '';

    }else{
        
        $info = SETUP::ADMIN_SETUP($RELATEDID);
        $show_activity_line = 'Yes';
        $admin_id = $info['id'];
        $photo = $info['photo'];
        $name = $info['hr_name'];
        $code = $info['username'];
        $present_department = $info['designation'];

    
    }


    $content ='<div class="row">
    <div class="col-md-3">
        
        <div class="panel panel-default">
            <div class="panel-body profile" style="background: #941d63 center center no-repeat;">
                <div class="profile-image">
                    <img src="upload/employee_photo/'.$photo.'" alt="'.$name.'"/>
                </div>
                <div class="profile-data">
                    <div class="profile-data-name">'.$name.'</div>
                    <div class="profile-data-title" style="color: #FFF;"></div>
                </div>
                <div class="profile-controls">
                   
                </div>                                    
            </div>                                
            <div class="panel-body">                                    
                <div class="row">
                    <div class="col-md-12">
                    <input type="text" class="date form-control" id="date_from" name="date_from" value="'.date('d-m-Y').'">
                    </div><br>
                    <div class="col-md-12">
                    <input type="text" class="date form-control" id="date_to" name="date_to" value="'.date('d-m-Y').'">
                    </div><br>

                    <div class="col-md-12" style="padding-top:15px">
                    <input type="button" onclick = "get_report(\'activity_report\',\'date_from\',\'date_to\',\''.$RELATEDID.'\')" value="Search" class="btn btn-primary block" >
                    </div>
                </div>
            </div>

            
<div class="panel-group accordion">

<div class="panel panel-warning">';

            $qry = DB::conn()->prepare("SELECT *,group_concat(`id`) as `em` FROM `admin`  group by `user_type`");
            $qry->execute();
            $fetch_qry = $qry->fetchAll(PDO::FETCH_ASSOC);
            
                foreach($fetch_qry AS $fetch_data) {


            
                $content .=' <div class="panel-heading">
                <h4 class="panel-title">
                <a href="#'.$fetch_data['id'].'">
                ' . $fetch_data['user_type']. ' 
                </a>
                </h4>
                </div>                                
                <div class="panel-body" id="'.$fetch_data['id'].'">';
                   
                $content .=' ';
                     
                    $aa = explode(",",$fetch_data['em']);
                    $bb = count($aa);

                    for($no=0 ; $no<$bb; $no++) {
                        
                        $hr_info = SETUP::ADMIN_SETUP($aa[$no]);

                $content .=' <div class="col-md-4 col-xs-4">
                        <a href="Activity/'.$aa[$no].'" class="friend">
                        <img src="upload/employee_photo/'.$hr_info['photo'].'"/>
                        <span>'.$hr_info['hr_name'].'</span>
                        </a>                                            
                    </div>';

                    }




                $content .=' </div>    ';   


                   
                }
                $content .='  
       
                </div>
                </div>
            
        </div>                            
        
    </div>';
 if( $show_activity_line == 'Yes') {
    

    $content .='<div class="col-md-9">

        <!-- START TIMELINE -->
        <div class="timeline">
            
            <!-- START TIMELINE ITEM -->
            <div id="Load_activity_report_div" style="overflow-y: scroll;height:600px;">';
                                                 
            
    
            
    

            
            $content .='</div>                        
            <!-- END TIMELINE ITEM -->
        </div>
        <!-- END TIMELINE -->                            
        
    </div>';
 }else{

    $content .='Select someone ';
 }
$content .= '</div>';





        }else{
            

   
    $content = ' <div class="error-container animated flash" >
    <div class="error-code">You Lost !! </div>
    <div class="error-text">Need Help</div>
    <div class="error-subtext">call 911</div>            
</div>';

        }

        $mess = '';
        return array(
            'content' => $mess . $content

            );


    }



}



CLASS SETUP {





    static function BANK_MOBILE_BANKING($ID)
    {

        $ck1 = DB::conn()->prepare("SELECT *  FROM `setup_mobile_banking` where `id` = '".$ID."'");
        $ck1->execute();
        $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);


        return array(
            'id' => $fetch_ck1['id'],
            'mobile_bank_name' => $fetch_ck1['mobile_bank_name'],
            'mobile_number' => $fetch_ck1['mobile_number'],
            'description' => $fetch_ck1['description'],
            'status' => $fetch_ck1['status']

            );



    }

    
    static function BANK_SETUP($ID)
    {

        $ck1 = DB::conn()->prepare("SELECT *  FROM `setup_bank` where `id` = '".$ID."'");
        $ck1->execute();
        $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);

        $ck2 = DB::conn()->prepare("SELECT sum(`in_amount`) - sum(`out_amount`)  AS `balance` FROM `account_transection` where  `transection_by` = 'Bank'  AND `transection_by_id` = '".$ID."'");
        $ck2->execute();
        $fetch1 = $ck2->fetch(PDO::FETCH_ASSOC);
        if(!empty($fetch1['balance'])){ $balance = $fetch1['balance'];}else{ $balance = 0.00 ;}



        return array(
            'id' => $fetch_ck1['id'],
            'bank_name' => $fetch_ck1['bank_name'],
            'brunch_name' => $fetch_ck1['brunch_name'],
            'account_number' => $fetch_ck1['account_number'],
            'account_name' => $fetch_ck1['account_name'],
            'description' => $fetch_ck1['description'],
            'bank_balance' => $balance,
            'status' => $fetch_ck1['status']

            );



    }


    static function SETUP_SALES_ITEM($SERIAL_NO)
    {

        $query = DB::conn()->prepare("SELECT * FROM `sales_invoice_item`  WHERE `serial_no` = '".$SERIAL_NO."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);
         
         $info_product = SETUP::SETUP_PRODUCT($fetch['product_id']);

         $info_sales_info = SETUP::SALES_INVOICE($fetch['sales_invoice_id']);

         $info_customer_info = SETUP::SETUP_CUSTOMER($info_sales_info['customer_id']);

         
        return array(
            'id' => $fetch['id'],
            'product_id' => $fetch['product_id'],
            'customer_id' => $info_sales_info['customer_id'],
            'sales_invoice_id' => $fetch['sales_invoice_id'],
            'customer_code' => $info_customer_info['customer_code'],
            'customer_name' => $info_customer_info['customer_name'],
            'address' => $info_customer_info['address'],
            'mobile' => $info_customer_info['mobile'],
            'invoice_date' => $info_sales_info['invoice_date'],
            'invoice_no' => $info_sales_info['invoice_no'],
            
            'product_code' => $info_product['product_code'],
            'category_name' => $info_product['category_name'],
            'product_name' => $info_product['product_name'],
            'model' => $info_product['model'],
            'safty_stock' => $info_product['safty_stock'],


            'serial_no' => $fetch['serial_no'],
            'quantity' => $fetch['quantity'],
            'sales_price' => $fetch['sales_price'],
            'warranty' => $fetch['warrenty']  
        
        );

    }



    static function SETUP_PURCHASE_ITEM($SERIAL_NO)
    {

        $query = DB::conn()->prepare("SELECT * FROM `purchase_item`  WHERE `serial_no` = '".$SERIAL_NO."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);
         
         $info_product = SETUP::SETUP_PRODUCT($fetch['product_id']);
         $info_purchase_info = SETUP::LOCAL_PURCHES($fetch['purchase_id']);
         $info_supplier_info = SETUP::SETUP_SUPPLIER($info_purchase_info['supplier_id']);

         
        return array(
            'id' => $fetch['id'],
            'product_id' => $fetch['product_id'],
            'purchase_id' => $fetch['purchase_id'],
            'supplier_id' => $info_purchase_info['supplier_id'],
            'supplier_code' => $info_supplier_info['supplier_code'],
            'supplier_name' => $info_supplier_info['supplier_name'],
            'address' => $info_supplier_info['address'],
            'mobile' => $info_supplier_info['mobile'],
            'invoice_date' => $info_purchase_info['invoice_date'],
            'invoice_no' => $info_purchase_info['invoice_no'],

            'product_code' => $info_product['product_code'],
            'category_name' => $info_product['category_name'],
            'product_name' => $info_product['product_name'],
            'model' => $info_product['model'],
            'safty_stock' => $info_product['safty_stock'],
            'serial_no' => $fetch['serial_no'],
            'quantity' => $fetch['quantity'],
            'purches_price' => $fetch['purches_price'],
            'sales_price' => $fetch['sales_price'],
            'warranty' => $fetch['warranty'],
            'item_type' => $fetch['item_type']
            );

    }


    static function SETUP_SUPPLIER($ID)
    {

        $query = DB::conn()->prepare("SELECT * FROM `setup_supplier`  WHERE `id` = '".$ID."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);

        return array(
            'id' => $fetch['id'],
            'supplier_code' => 'S' . $fetch['code'],
            'supplier_name' => $fetch['supplier_name'],
            'address' => $fetch['address'],
            'mobile' => $fetch['mobile'],
            'owner_name' => $fetch['owner_name'],
            'email' => $fetch['email']

            );

    }



    static function SETUP_CUSTOMER($ID)
    {

        $query = DB::conn()->prepare("SELECT * FROM `setup_customer`  WHERE `id` = '".$ID."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);

        
        return array(
            'id' => $fetch['id'],
            'customer_name' => $fetch['customer_name'],
            'customer_code' => 'C' . $fetch['code'],
            'shop_name' => $fetch['shop_name'],
            'code' => $fetch['code'],
            'address' => $fetch['address'],
            'mobile' => $fetch['mobile'],
            'customer_type' => $fetch['customer_type'],
            'creadit_limit' => $fetch['creadit_limit'],
            'email' => $fetch['email']


            );

    }





    static function SETUP_PRODUCT($ID)
    {

        $query = DB::conn()->prepare("SELECT * FROM `setup_product`  WHERE `id` = '".$ID."' ");
        $query->execute();
        $fetch = $query->fetch(PDO::FETCH_ASSOC);
        



         $prefix_info = SETUP::SETUP_PREFIX('setup_product');

        return array(
            'id' => $fetch['id'],
            'product_code' => $prefix_info['prefix'] . $fetch['code'],
            'category_name' => $fetch['category_name'],
            'code' => $fetch['code'],
            'product_name' => $fetch['product_name'],
            'model' => $fetch['model'],
            'safty_stock' => $fetch['safty_stock']


            );


         


    }



    static function ADMIN_DATA_BY_EMPLOYEEID($ID)
    {
        $qry = DB::conn()->prepare("SELECT * FROM `admin`  where `employee_id` = '".$ID."' ");
        $qry->execute();
        $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);


        $hr_info = SETUP::SETUP_EMPLOYEEY($fetch_list['employee_id']);
        


        return array(
            'id' => $fetch_list['id'],
            'employee_id' => $fetch_list['employee_id'],
            'user_type' => $fetch_list['user_type'],
            'employee_name' => $hr_info['name'],
            'username' => $hr_info['employee_code'],
            'brunch_id' => $fetch_list['brunch_id'],
            'dypricpt_pass' => $fetch_list['dypricpt_pass'],
            'designation' => $hr_info['designation_text'],
            'photo' => $hr_info['photo'],
            'hr_name' => $hr_info['name']
        );
    }

    
    static function TOP_BAR()
    {

        
        $info_employee = SETUP::ADMIN_SETUP($_SESSION['SECURITYZONE_SESS_MEMBER_ID']);


        $notification_marque = '';
        $notic_qry = DB::conn()->prepare("SELECT * FROM `notice_bord`  WHERE `status` = 'true' ORDER BY `id` ASC");
        $notic_qry->execute();
        $fetch_notification = $notic_qry->fetchAll(PDO::FETCH_ASSOC);
        if ($notic_qry->rowCount() > 0)
        {
            foreach($fetch_notification AS $fetch_N) {
        
        
                $notification_marque .=  '<i class="fa fa-asterisk"></i>
                '.  $fetch_N['notice_text'] . '
                ' ;
               
            }
        
        }
    

        $active_user_query = DB::conn()->prepare("SELECT * FROM `webpush_member`  WHERE `flag` = 1 ORDER BY `member_id` ASC");
        $active_user_query->execute();
        $fetch_user = $active_user_query->fetchAll(PDO::FETCH_ASSOC);
        $count_user = $active_user_query->rowCount();


        $pendingTask = DB::conn()->prepare("SELECT * FROM `mess_box`  WHERE `designation_id` = '".$info_employee['designation']."' AND `seen` = 0 ");
        $pendingTask->execute();
        $fetch_task = $pendingTask->fetchAll(PDO::FETCH_ASSOC);
        $count_task = $pendingTask->rowCount();



        $content = '<ul class="x-navigation x-navigation-horizontal x-navigation-panel">
     
        <!-- SIGN OUT -->
        <li>
        <marquee  style="color:white;padding-top:10px;" behavior="scroll" direction="left" Scrollamount=3
        onmousedown="this.stop();"
        onmouseup="this.start();">'.$notification_marque.'</marquee></a>                        
        </li> 


 

            <!-- SIGN OUT (logs out directly - no confirmation modal) -->
            <li class="xn-icon-button  pull-right">
                <a href="logout.php" title="Logout"><span class="fa fa-sign-out"></span></a>
            </li>
            <!-- END SIGN OUT -->
            <!-- MESSAGES -->
            <li class="xn-icon-button pull-right">
                <a href="#"><span class="fa fa-users"></span></a>
                <div class="informer informer-danger">'.$count_user.'</div>
                <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                    <div class="panel-heading">
                        <h3 class="panel-title"><span class="fa fa-comments"></span> Active User</h3>                                
                        <div class="pull-right">
                            <span class="label label-danger">'.$count_user.' </span>
                        </div>
                    </div>
                    <div class="panel-body list-group list-group-contacts scroll" style="height: 200px;">';

                    foreach($fetch_user AS $fetch_user_info) {

                        $user_info = SETUP::ADMIN_SETUP($fetch_user_info['member_id']);

                         $content .= '<a href="Activity/'.$user_info['employee_id'].'" class="list-group-item">
                            <div class="list-group-status status-online"></div>
                            <img src="upload/employee_photo/'.$user_info['photo'].'" class="pull-left" alt="John Doe"/>
                            <span class="contacts-title">'.$user_info['hr_name'].'</span>
                            <p>'.$user_info['designation'].'</p>
                        </a>';
                    }
                       
                        $content .= ' </div>     
                    <div class="panel-footer text-center">
                       
                    </div>                            
                </div>                        
            </li>
            <li class="xn-icon-button pull-right">
                <a href="#"><span class="fa fa-bell-o"></span></a>
                <div class="informer informer-danger">'.$count_task.'</div>
                <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                    <div class="panel-heading">
                        <h3 class="panel-title"><span class="fa fa-exclamation"></span> Pending Task</h3>                                
                        <div class="pull-right">
                            <span class="label label-danger">'.$count_task.' </span>
                        </div>
                    </div>
                    <div class="panel-body list-group list-group-contacts scroll" style="height: 200px;">';

                    foreach($fetch_task AS $fetch_user_task) {

                        $user_info = SETUP::ADMIN_SETUP($fetch_user_task['mess_posted_by']);

                        $content .= '<a onclick="SeenMess(\''.$fetch_user_task['id'].'\',\''.$fetch_user_task['link'].'\')" class="list-group-item">
                        <div class="list-group-status status-online"></div>
                        <img src="upload/employee_photo/'.$user_info['photo'].'" class="pull-left" alt="John Doe"/>
                        <span class="contacts-title">'.$fetch_user_task['head_line'].' ::: '.$user_info['hr_name'].'</span>
                        <p style="font-size:11px">'.$fetch_user_task['message'].'</p>
                    </a>';
                    
                      
                    }
                       
                        $content .= ' </div>     
                    <div class="panel-footer text-center">
                       
                    </div>                            
                </div>                        
            </li>
            <!-- END MESSAGES -->
            <!-- TASKS -->
            
        </ul>';
        


    return array(
        'top_bar_content' => $content

        );



    }


    static function SETUP_CODE_INSERT_DATA($table)
    {



    $pdo = DB::conn();

    $CODE = SETUP::SETUP_CODE($table);

	$query =$pdo->exec("INSERT INTO `{$table}` 
	( 
		`code`, `invoice_no`, `date`, `time`, `poster`, `lastupdate`
	) 
	VALUES
	(
	
	'".$CODE['code']."',
		'".$CODE['invoice_no']."',
	'" . date("Y-m-d") . "',
		'" . date("h:i:s a") . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . "',
		'" . $_SESSION['SECURITYZONE_SESS_MEMBER_ID'] . ' Date: ' . date("d-M-Y") . ' IP ' . $_SERVER['REMOTE_ADDR'] . "'
	
	
	) ");
    

    $last_insert_id = $pdo->lastInsertId();



        return array(
            'last_id' => $last_insert_id,
            'invoice_no' =>  $CODE['invoice_no'],
            'related_code' => $CODE['code']

        );

    }


    static function SALES_INVOICE($ID)
    {

        $qry = DB::conn()->prepare("SELECT *,date_format(invoice_date, '%d/%m/%Y') AS `invoicedate` FROM `sales_invoice`  where `id` = '".$ID."' ");
        $qry->execute();
        $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);


        $info_cutomer = SETUP::SETUP_CUSTOMER($fetch_list['customer_id']);
        $user_info = SETUP::ADMIN_SETUP($fetch_list['poster']);
        $prefix = SETUP::SETUP_PREFIX('purchase');

        $info_invoice = FIND::TOTAL_SALES_INVOICE_PRICE($fetch_list['id']);

        
        return array(
            'id' => $fetch_list['id'],
            'code' => $prefix['prefix'] . $fetch_list['code'],
            'invoice_no' => $fetch_list['invoice_no'],
            'customer_id' => $fetch_list['customer_id'],
            'transection_id' => $fetch_list['transection_id'],
            'shop_name' => $info_cutomer['shop_name'],
            'customer_name' => $info_cutomer['customer_name'],
            'transport_cost' => $fetch_list['transport_cost'],
            'address' => $info_cutomer['address'],
            'vat_cost' => $fetch_list['total_vat_cost'],
            'mobile' => $info_cutomer['mobile'],
            'customer_code' => $info_cutomer['customer_code'],
            'invoice_date' => $fetch_list['invoicedate'],
            'InvoiceDate' => $fetch_list['invoice_date'],
            'status' => $fetch_list['status'],
            'invoice_price' => $info_invoice['invoice_price'],
            'sub_total' => $info_invoice['sub_total'],
            'discount' => $fetch_list['discount'],
            'purchase_by' => $user_info['hr_name']



        );

    }







    static function LOCAL_PURCHES($ID)
    {

        $qry = DB::conn()->prepare("SELECT *,date_format(invoice_date, '%d/%m/%Y') AS `invoicedate` FROM `purchase`  where `id` = '".$ID."' ");
        $qry->execute();
        $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);


        
        $info_supplier = SETUP::SETUP_SUPPLIER($fetch_list['supplier_id']);
        $user_info = SETUP::ADMIN_SETUP($fetch_list['poster']);
        $prefix = SETUP::SETUP_PREFIX('purchase');

        
        return array(
            'id' => $fetch_list['id'],
            'code' => $prefix['prefix'] . $fetch_list['code'],
            'invoice_no' => $fetch_list['invoice_no'],
            'transection_id' => $fetch_list['transection_id'],
            'supplier_id' => $fetch_list['supplier_id'],
            'supplier_name' => $info_supplier['supplier_name'],
            'transport_cost' => $fetch_list['transport_cost'],
            'supplier_address' => $info_supplier['address'],
            'vat_cost' => $fetch_list['vat_cost'],
            'supplier_mobile' => $info_supplier['mobile'],
            'supplier_code' => $info_supplier['supplier_code'],
            'supplier_bill_no' => $fetch_list['supplier_bill_no'],
            'invoice_date' => $fetch_list['invoicedate'],
            'invoiceDate' => $fetch_list['invoice_date'],
            'status' => $fetch_list['status'],
            'purchase_by' => $user_info['hr_name'],
            'note' => $fetch_list['note']





        );

    }




    static function SETUP_CODE($table)
    {

        $lc_fetch = DB::conn()->prepare("SELECT `code` FROM `{$table}`  where  `status` = 'Done'  ORDER BY `id` DESC ");
        $lc_fetch->execute();
        if ($lc_fetch->rowCount() > 0)
{
    $fetch_list = $lc_fetch->fetch(PDO::FETCH_ASSOC);
    $number =  $fetch_list['code'];
    $number++;
    $code =  str_pad($number, 4, "0", STR_PAD_LEFT);  //00002

    


}else{
    $code = '0001';
}
$REFIX = SETUP::SETUP_PREFIX($table);

$invoice_no = $REFIX['prefix']  . '-' .$code;
$only_code = $REFIX['prefix'] . $code;


        return array(
            'code' => $code,
            'prefix' => $REFIX['prefix'],
            'invoice_no' => $invoice_no,
            'only_code' => $only_code


        );

    }


    
static function ADMIN_SETUP($ID)
{

    $qry = DB::conn()->prepare("SELECT * FROM `admin`  where `id` = '".$ID."' ");
    $qry->execute();
    $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);

    $hr_info = SETUP::SETUP_EMPLOYEEY($fetch_list['employee_id']);
    $hr_brunch = SETUP::SETUP_BRUNCH($fetch_list['brunch_id']);
    $employee_code_with_prefix = $hr_info['employee_prefix'] . $hr_info['code'];

    return array(
        'id' => $fetch_list['id'],
        'employee_id' => $fetch_list['employee_id'],
        'username' => $fetch_list['username'],
        'brunch_id' => $fetch_list['brunch_id'],
        'brunch_name' => $hr_brunch['brunch'],
        'dypricpt_pass' => $fetch_list['dypricpt_pass'],
        'employee_code_with_prefix' => $employee_code_with_prefix,
        'designation' => $hr_info['designation_text'],
        'designation_id' => $hr_info['designation'],
        'photo' => $hr_info['photo'],
        'hr_name' => $hr_info['name']
    );

}


static function ACCOUNT_HEAD_SETUP($ID)
{

    $ck1 = DB::conn()->prepare("SELECT *  FROM `setup_ac_head` where `id` = '".$ID."'");
    $ck1->execute();
    $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);
    $info_L_head = SETUP::LEDGER_HEAD_SETUP($fetch_ck1['ledger_id']);

    return array(
        'id' => $fetch_ck1['id'],
        'account_head' => $fetch_ck1['account_head'],
        'ledger_head' => $info_L_head['ledger_head'],
        'account_type' => $fetch_ck1['account_type'],
        'description' => $fetch_ck1['description'],
        'status' => $fetch_ck1['status']

        );



}


static function LEDGER_HEAD_SETUP($ID)
{

    $ck1 = DB::conn()->prepare("SELECT *  FROM `setup_ladger_head` where `id` = '".$ID."'");
    $ck1->execute();
    $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);


    return array(
        'id' => $fetch_ck1['id'],
        'ledger_head' => $fetch_ck1['name']
        );



}




static function ACCOUNT_TRANSECTION($ID)
{

    $ck1 = DB::conn()->prepare("SELECT *,date_format(transection_date, '%d/%m/%Y') AS `transectiondate`  FROM `account_transection` where `id` = '".$ID."'");
    $ck1->execute();
    $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);

    if($fetch_ck1['transection_to'] == 'Supplier' ){
    $info1 = SETUP::SETUP_SUPPLIER($fetch_ck1['transection_to_id']);
    $name = "Supplier: $info1[supplier_name] ($info1[mobile]) ";
    $due = 0 ;

    }else if ($fetch_ck1['transection_to'] == 'Customer'){

    $info1 = SETUP::SETUP_CUSTOMER($fetch_ck1['transection_to_id']);
    $name = "Customer: $info1[customer_name] ($info1[mobile]) ";
    $due = 0 ;

    }else if ($fetch_ck1['transection_to'] == 'Employee'){
    $info1 = SETUP::SETUP_EMPLOYEEY($fetch_ck1['transection_to_id']);
    $name = "Employee: $info1[employee_prefix] $info1[code] $info1[name]";
    $due = 0.00;
    }else{
    $name ="No Name";
    $due = 0.00;
    }

    if(!empty($fetch_ck1['transection_head_id'])){
        $info2 = SETUP::ACCOUNT_HEAD_SETUP($fetch_ck1['transection_head_id']);
        $transection_head_name = $info2['account_head'];
    }else{
        $transection_head_name = 'Not Set Yet';
    }

    return array(
        'id' => $fetch_ck1['id'],
        'code' => $fetch_ck1['code'],
        'invoice_no' => $fetch_ck1['invoice_no'],
        'transection_type' => $fetch_ck1['transection_type'],
        'data_inserted_from' => $fetch_ck1['data_inserted_from'],
        'in_amount' => $fetch_ck1['in_amount'],
        'out_amount' => $fetch_ck1['out_amount'],
        'due' => $due,
        'transection_head_name' => $transection_head_name,
        'transection_head_id' => $fetch_ck1['transection_head_id'],
        'transection_to' => $fetch_ck1['transection_to'],
        'transection_to_id' => $fetch_ck1['transection_to_id'],
        'transection_by' => $fetch_ck1['transection_by'],
        'transection_by_id' => $fetch_ck1['transection_by_id'],
        'note' => $fetch_ck1['note'],
        'details_of_transection_to' => $name,
        'transection_date' => $fetch_ck1['transection_date'],
        'transectiondate' => $fetch_ck1['transectiondate']

        
        );



}


static function SETUP_EMPLOYEEY($id)
{
    $query = DB::conn()->prepare("SELECT *,date_format(join_d, '%d/%m/%Y') AS `join_d` FROM `setup_employee`  WHERE `id` = '".$id."' ");
    $query->execute();
    $fetch = $query->fetch(PDO::FETCH_ASSOC);

    $company_info = SETUP::SETUP_COMPANY('Active');
    $prefix = SETUP::SETUP_PREFIX('setup_employee');


    $designation_info = SETUP::SETUP_DESIGNATION($fetch['designation']);
    $department_info = SETUP::SETUP_DEPARTMENT($fetch['present_department']);


if($fetch['photo'] != NULL ){ $photo = $fetch['photo'];}else{ $photo = 'no_image.jpg'; }
    return array(
        'id' => $fetch['id'],
        'code' => $fetch['code'],
        'employee_prefix' => $prefix['prefix'],
        'employee_code' => $prefix['prefix'] . $fetch['code'],
        'name' => $fetch['name'],
        'joining_department' => $fetch['joining_department'],
        'present_department' => $fetch['present_department'],
        'present_department_name' => $department_info['department'],
        'present_section' => $fetch['present_section'],
        'joining_section' => $fetch['joining_section'],
        'designation' => $fetch['designation'],
        'designation_text' => $designation_info['designation'],
        'joining_designation' => $fetch['joining_designation'],
        'fa_name' => $fetch['fa_name'],
        'mo_name' => $fetch['mo_name'],
        'birth_date' => $fetch['birth_date'],
        'mob_no' => $fetch['mob_no'],
        'nationality' => $fetch['nationality'],
        'division_id' => $fetch['division_id'],
        'district_id' => $fetch['district_id'],
        'upazila_id' => $fetch['upazila_id'],
        'union_id' => $fetch['union_id'],
        'village' => $fetch['village'],
        'po_office' => $fetch['po_office'],
        'house' => $fetch['house'],
        'nid' => $fetch['nid'],
        'religion' => $fetch['religion'],
        'email' => $fetch['email'],
        'edu_qul' => $fetch['edu_qul'],
        'previous_company' => $fetch['previous_company'],
        'joining_salary' => $fetch['joining_salary'],
        'present_salary' => $fetch['present_salary'],
        'house_rent' => $fetch['house_rent'],
        'medical' => $fetch['medical'],
        'mob_bill' => $fetch['mob_bill'],
        'da' => $fetch['da'],
        'basic' => $fetch['basic'],
        'over_time_bill' => $fetch['over_time_bill'],
        'other_allowance' => $fetch['other_allowance'],
        'join_d' => $fetch['join_d'],
        'status' => $fetch['status'],
        'photo' => $photo
        );


}




static function SETUP_COMPANY($status)
{
    $query = DB::conn()->prepare("SELECT * FROM `setup_company`  WHERE `status` = '".$status."' ");
    $query->execute();
    $fetch = $query->fetch(PDO::FETCH_ASSOC);


    $header_content ='<div class="container"><div class="row"><div class="col-print-12">';

    $header_content .='<img style="height:120px;width:100%" src="upload/Invoice_Header/header.png">';

    $header_content .='</div></div></div>';

    return array(
        'id' => $fetch['id'],
        'company_name' => $fetch['name'],
        'company_short_name' => $fetch['short_name'],
        'company_address' => $fetch['address'],
        'company_phone' => $fetch['phone'],
        'company_email' => $fetch['email'],
        'company_logo' => $fetch['logo'],
        'invoice_header' => $fetch['invoice_header'],
        'invoice_footer' => $fetch['invoice_footer'],
        'empty_invoice_header' => $fetch['empty_invoice_header'],
        'empty_invoice_footer' => $fetch['empty_invoice_footer'],
        'software_start_date' => $fetch['software_start_date'],
        'software_end_date' => $fetch['software_end_date'],
        'header_content' => $header_content,
        'lastupdate' => $fetch['lastupdate'],
        'time' => $fetch['time'],
        'status' => $fetch['status']
        );


}




static function SETUP_PREFIX($table_name)
{

    $lc_fetch = DB::conn()->prepare("SELECT * FROM `invoice_prefix`  where  `table_name` = '".$table_name."'  ");
    $lc_fetch->execute();
    $fetch_list = $lc_fetch->fetch(PDO::FETCH_ASSOC);

    // Missing invoice_prefix rows must not crash the page; fall back to an empty prefix.
    $prefix = '';
    if (is_array($fetch_list) && isset($fetch_list['prefix']) && $fetch_list['prefix'] !== null && $fetch_list['prefix'] !== '') {
        $prefix = $fetch_list['prefix'];
    }

    return array(
        'prefix' => $prefix

    );

}


static function SETUP_DESIGNATION($ID)
{

    $query = DB::conn()->prepare("SELECT * FROM `setup_designation`  WHERE `id` = '".$ID."' ");
    $query->execute();
    $fetch = $query->fetch(PDO::FETCH_ASSOC);

    return array(
        'id' => $fetch['id'],
        'designation' => $fetch['designation']

        );

}



static function SETUP_PURCHASE($ID)
{

    $qry = DB::conn()->prepare("SELECT * FROM `purchase`  where `id` = '".$ID."' ");
    $qry->execute();
    $fetch_list = $qry->fetch(PDO::FETCH_ASSOC);
 
    $info_supplier = SETUP::SETUP_SUPPLIER($fetch_list['supplier_id']);
    $info_emp = SETUP::ADMIN_SETUP($fetch_list['poster']);
    $info_invoice = FIND::TOTAL_PURCHASE_INVOICE_PRICE($ID);
    
    return array(
        'id' => $fetch_list['id'],
        'code' => $fetch_list['code'],
        'invoice_no' => $fetch_list['invoice_no'],
        'invoice_date' => $fetch_list['invoice_date'],
        'supplier_id' => $fetch_list['supplier_id'],
        'supplier_name' => $info_supplier['supplier_name'],
        'status' => $fetch_list['status'],
        'emp_name' => $info_emp['hr_name'],
        'invoice_price' => $info_invoice['invoice_price'],
        'sub_total' => $info_invoice['sub_total']





    );

}

static function SETUP_DEPARTMENT($ID)
{

    $query = DB::conn()->prepare("SELECT * FROM `setup_department`  WHERE `id` = '".$ID."' ");
    $query->execute();
    $fetch = $query->fetch(PDO::FETCH_ASSOC);

    return array(
        'id' => $fetch['id'],
        'department' => $fetch['department']

        );

}



static function SETUP_BRUNCH($ID)
{

    $query = DB::conn()->prepare("SELECT * FROM `setup_brunch`  WHERE `id` = '".$ID."' ");
    $query->execute();
    $fetch = $query->fetch(PDO::FETCH_ASSOC);

    return array(
        'id' => $fetch['id'],
        'brunch' => $fetch['brunch'],
        'address' => $fetch['address'],
        'phone' => $fetch['phone']


        );

}



static function MENU_PERMISSION($MENU_ID,$EMLOYEE_ID)
{

    $ck1 = DB::conn()->prepare("SELECT *  FROM `menu_permission` WHERE `employee_id` = '".$EMLOYEE_ID."' AND `menu_id` = '".$MENU_ID."'");
    $ck1->execute();
    $fetch_ck1 = $ck1->fetch(PDO::FETCH_ASSOC);

    if ($ck1->rowCount() > 0) { 

        $view_check = $fetch_ck1['view_check'];
        $edit_check = $fetch_ck1['edit_check'];

    }else{

        $view_check = '';
        $edit_check = '';
    }


    return array(
        'view_check' => $view_check,
        'edit_check' => $edit_check,

        );



}


}