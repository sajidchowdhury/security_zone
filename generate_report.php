<?php
include_once("auth.php");
include('function_query.php');
?>
 <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>


 <?php


if ( $_GET['action'] == 'Purchase Record With Details'){

    $EXTRAFILED = preg_quote($_GET['EXTRAFILED'], '/');


    $date_from = date("Y-m-d", strtotime($_GET['date_from']));
    $date_to = date("Y-m-d", strtotime($_GET['date_to']));


    if($_GET['report_type'] == 'All' ){

        $QUERY = " where A.`invoice_date` BETWEEN '".$date_from."' AND '".$date_to."' " ;

    }else if ($_GET['report_type'] == 'Supplier-Wise' ){

        $QUERY = " where A.`supplier_id` = '".$_GET['EXTRAFILED']."' AND   A.`invoice_date` BETWEEN '".$date_from."' AND '".$date_to."'  " ;


    }else if ( $_GET['report_type'] == 'By-Purchase-Invoice' ){

        $QUERY = " where A.`supplier_bill_no` REGEXP '".$EXTRAFILED."'   " ;


    }else{
        
        $QUERY = " ";
    }


    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
    
    $report .= '</table></div>';

    $report .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table table-hover table-condensed table-striped table-bordered" style="white-space:nowrap;" >
<thead>
<tr>
<th>Bill No.</th> 
<th>Date</th> 
<th>Supplier Name</th> 
<th>Product Name</th> 
<th>Price</th> 
<th>Quantity</th> 
<th>Total</th> 
<th>Action</th>
</tr>
</thead>
<tbody>
                
            '; 
    $sl =1;
  
 

    $qry = DB::conn()->prepare("SELECT A.*, 
    B.supplier_name, 
    CASE 
        WHEN A.transection_id IS NOT NULL THEN C.in_amount
        ELSE 0 
    END AS receiveAmount
FROM `purchase` A
JOIN setup_supplier B ON A.supplier_id = B.id
LEFT JOIN account_transection C ON A.transection_id = C.id
$QUERY
ORDER BY A.`id` ASC;
");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {
            $invoice_date = date("d-m-Y", strtotime($fetch['invoice_date']));


                $report .= '<tr>
                <td>'.$fetch['supplier_bill_no'].'</td>
                <td>'.$invoice_date.'</td>
                <td>'.$fetch['supplier_name'].'</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td> 

                <a href="purchase_invoice_copy.php?id='.$fetch['id'].'" target="_BLINK"><span class="fa fa-file-text"></span></a>

           
                </td>
              </tr>';

              $total_qty =0;
              $total_total_price = 0 ;
              $qry2 = DB::conn()->prepare("SELECT A.*,B.product_name,B.model  FROM `purchase_item` A JOIN setup_product B ON (A.product_id = B.id) where A.`purchase_id` = '".$fetch['id']."' ");
              $qry2->execute();
              $count =   $qry2->rowCount();
              $fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
              foreach($fetch_list2 AS $fetch2) {
                $total_price = $fetch2['purches_price']*$fetch2['quantity'];
                $count_sl = $sl++;
                if($count_sl == 1 ){ $rowspan= "rowspan='.$count.'"; } else { $rowspan= '' ; }

                    $report .= '<tr>
                    <td colspan="3" '.$rowspan.'></td> 
                    <td><b class="text-info">'.$fetch2['serial_no'].' </b><b class="text-danger">'.$fetch2['model'].' </b><br><b class="text-defult">'.$fetch2['product_name'].'</b></td> 
                    <td style="text-align: right;">'.$fetch2['purches_price'].'</td> 
                    <td style="text-align: center;">'.$fetch2['quantity'].'</td> 
                    <td style="text-align: right;">'.$total_price.'</td>
                    <td></td>
                </tr>';
                $total_qty +=  $fetch2['quantity'];

                $total_total_price += $total_price ;
              }
             
              $invoice_due = $total_total_price - $fetch['receiveAmount'] ; 
              $report .= ' <tr style="font-weight: bold;"><td colspan="5"></td> 
              <td style="text-align: center;">Total Quantity<br>'.$total_qty.'</td> 
              <td style="text-align: right;">
              Total: '.$total_total_price.'<br>
              Total Paid: '.$fetch['receiveAmount'].'<br>
              Total Due: '.$invoice_due.'
          </td>               <td ></td> 
          </tr> ';
            
       

        }
        $report .= '</tbody></table>';   

                    
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';

    print $report;

}else if ( $_GET['action'] == 'Profit-Loss' ){

   


    $EXTRAFILED = '';


  $date_from = date("Y-m-d", strtotime($_GET['date_from']));
  $date_to = date("Y-m-d", strtotime($_GET['date_to']));
    
    if($_GET['report_type'] == 'All' ){

        $QUERY = " where A.`invoice_date` BETWEEN '".$date_from."' AND '".$date_to."' AND `status` = 'Done' " ;

    }else if (  $_GET['report_type'] == 'By-Sales-Invoice'){
        
        $QUERY = " " ;

    }else{
        
        $QUERY = " ";
    }


    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
    
    $report .= '</table></div>';

    $report .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Sl</th>
            <th>Invoice No.</th>
            <th>Date</th>
            <th>Customer Name</th>
            <th>Sales By</th>
            <th>Invoice Price</th>
            <th>Purchase Price</th>
            <th>Profit/Loss</th>
            <th>Action</th>

            </thead>
                <tbody>'; 
    $sl =1;

    $total_profit =0;
    $total_purchase =0;
    $total_invoice =0;
    $qry = DB::conn()->prepare("SELECT A.`id`,A.invoice_date FROM `sales_invoice`  A $QUERY ORDER BY A.`id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    if ($qry->rowCount() > 0)
    {
        foreach($fetch_list AS $fetch) {
    
            $invoice_info = SETUP::SALES_INVOICE($fetch['id']);
            $invoice_price = FIND::TOTAL_SALES_INVOICE_PRICE($fetch['id']); 
            $purchase_price = FIND::TOTAL_SALES_INVOICE_PURCHASE_PRICE($fetch['id']); 

         
                $invoice_date = date("d-m-Y", strtotime($fetch['invoice_date']));
                $profitLoss = ($invoice_price['invoice_price'] - $purchase_price['invoice_price']);

            $report .=  '<tr>
            <td>'.$sl++.'</td>
            <td>'.$invoice_info['invoice_no'].'</td>
            <td>'.$invoice_date.'</td>
            <td>'.$invoice_info['customer_name'].'</td>
            <td>'.$invoice_info['purchase_by'].'</td>
            <td>'.$invoice_price['invoice_price'].'</td>
            <td>'.$purchase_price['invoice_price'].'</td>
            <td>'.$profitLoss.'</td>
            <td>
            <a href="Sales-Profit-Loss.php?id='.$fetch['id'].'" target="_BLINK"><span class="fa fa-file-text"></span></a>
            </td>
           </tr>';

          
           $total_invoice += $invoice_info['invoice_price'];
           $total_purchase += $purchase_price['invoice_price'];
           $total_profit += $profitLoss;


        }
    
    }
                    
       
    $report .= '</tbody> ';

     $report .= '<tfoot><tr><th colspan="5" style="text-align:right ">Total</th><th>'.$total_invoice.'</th><th>'.$total_purchase.'</th><th>'.$total_profit.'</th></tr></tfoot>';           
          $report .= '</table>
          </div>
                
        </div>
    
    </div>
    </div>';

   
    

    print  $report ;


}else if ( $_GET['action'] == 'Account-Statement' ){


    $FROMDATE = date("Y-m-d", strtotime($_GET['date_from']));
    $TODATE = date("Y-m-d", strtotime($_GET['date_to']));


    $create_movement  = FIND::ACCOUNT_LEDGER($_GET['ladger_id'],$_GET['ac_head_id'],$FROMDATE,$TODATE);

    
    $report = '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Date</th>
            <th>Description</th>
            <th>Income</th>
            <th>Expense</th>
            <th>Balance</th>
          

            </thead>
                <tbody>'; 

$query =DB::conn()->prepare("
    SELECT `movment_date`,`time`,
           `note`,
           `in_amount`,
           `out_amount`,
           (@rt:=@rt + `in_amount` - `out_amount`) AS runningbalance
    FROM `tempTable_account_statement_ledger`, (SELECT @rt:=0) rt
   
    ORDER BY `movment_date`,`time`");
    $query->execute();

$fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {

            $report .= '<tr>
            <td>'.date("d-m-Y", strtotime($fetch['movment_date'])).'</td>';
            
                $report .= '<td>'.$fetch['note'].'</td>';
        
            if($fetch['note'] == 'Closing Balance' ){
                $report .= '<td><p style="display:none">'.$fetch['in_amount'].'</p></td>';
                $report .= '<td><p style="display:none">'.$fetch['out_amount'].'</p></td>';

            }else{
                $report .= '<td>'.$fetch['in_amount'].'</td>';
                $report .= '<td>'.$fetch['out_amount'].'</td>';

            }


            $report .= '
            <td>'.$fetch['runningbalance'].'</td>
           

           </tr>';

        
        }
    
    
                    
              
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';


    
    $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_account_statement_ledger");
    $stm->execute();

    print $report;

}else if ( $_GET['action'] == 'Balance-Summary' ){


    

    $date_from = date("Y-m-d", strtotime($_GET['date_from']));


    $report = '<div class="row">';
    $report .= '<div class="col-md-6">';

    $report .= '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';

    
    $report .= '<tr><td colspan="2" style="text-align:center;background-color:darkseagreen">CASH IN</td></tr>';
    
    $net_in = 0;
    $ck1 = DB::conn()->prepare("SELECT sum(`in_amount`) as `inAmount`,`ledger_id` FROM `account_transection` where `transection_type` = 'INCOME' AND `status` = 'Done' AND ( `transection_date` =  '".$date_from."' )  group by `ledger_id`  ");
    $ck1->execute();
    
    $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
    foreach($fe_ck1 AS $fetch1){

        $info_ledger = SETUP::LEDGER_HEAD_SETUP($fetch1['ledger_id']);
        $report .= '<tr><td>'.$info_ledger['ledger_head'].'</td><td>'.$fetch1['inAmount'].'</td></tr>';
        
        $net_in += $fetch1['inAmount'];

        }

    $report .= '<tr class="text-defult"><td style="text-align:center;background-color:darkseagreen"><b>TOTAL CASH IN</b></td><td style="background-color:darkseagreen"><b>'.$net_in.'</b></td></tr>';


    $report .= '</table></div>';

    $report .= '</div>';

    $report .= '<div class="col-md-6">';


    $report .= '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';


    $report .= '<tr><td colspan="2" style="text-align:center;background-color:coral">CASH OUT</td></tr>';

    $net_out = 0;
    $ck1 = DB::conn()->prepare("SELECT  sum(`out_amount`) as `outAmount`,`ledger_id`  FROM `account_transection` where `transection_type` = 'EXPENSE' AND `status` = 'Done' AND ( `transection_date` =  '".$date_from."' )  group by `ledger_id`  ");
    $ck1->execute();
    
    $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
    foreach($fe_ck1 AS $fetch1){

        $info_ledger = SETUP::LEDGER_HEAD_SETUP($fetch1['ledger_id']);
        $report .= '<tr><td>'.$info_ledger['ledger_head'].'</td><td>'.$fetch1['outAmount'].'</td></tr>';
        
      
        $net_out += $fetch1['outAmount'];

    }

    $report .= '<tr class="text-defult"><td style="text-align:center;background-color:coral"><b>TOTAL CASH OUT</b></td><td style="background-color:coral"><b>'.$net_out.'</b></td></tr>';

    
    $report .= '</table></div>';


    $report .= '</div>';

    


    $report .= '</div>';


        $report .= '<div class="row"><div class="col-md-12"><div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';

        $report .= '<tr><td><input  style="font-size:20px;font-weight:900" type="button" class="btn btn-info block" value="NET CASH :: '.number_format((float)$net_in - $net_out, 2, '.', '').'"></td></tr>';


        $report .= '</table></div></div></div>';

    print $report;



}else if ( $_GET['action'] == 'Cash-Book' ){

    $date_from = date("Y-m-d", strtotime($_GET['date_from']));


    $report = '<div class="row">';
    $report .= '<div class="col-md-6">';

    $report .= '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';

    
    $report .= '<tr><td colspan="2" style="text-align:center;background-color:darkseagreen">CASH IN</td></tr>';
    
    $net_in = 0;
    $ck1 = DB::conn()->prepare("SELECT `ledger_id`  FROM `account_transection` where `transection_type` = 'INCOME' AND `status` = 'Done' AND ( `transection_date` =  '".$date_from."' )  group by `ledger_id`  ");
    $ck1->execute();
    
    $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
    foreach($fe_ck1 AS $fetch1){

        $info_ledger = SETUP::LEDGER_HEAD_SETUP($fetch1['ledger_id']);
        $report .= '<tr><td colspan="2" style="text-align:center;"><b>'.$info_ledger['ledger_head'].'</b></td></tr>';
        
        $ck2 = DB::conn()->prepare("SELECT `transection_head_id` FROM `account_transection` where `transection_type` = 'INCOME' AND `status` = 'Done' AND `ledger_id` = '".$fetch1['ledger_id']."'   group by `transection_head_id` ");
        $ck2->execute();
        $fe_ck2 = $ck2->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck2 AS $fetch2){

            $info_ac_head = SETUP::ACCOUNT_HEAD_SETUP($fetch2['transection_head_id']);
            
            $report .= '<tr><td colspan="2" style="text-align:center;background-color: beige;">'.$info_ac_head['account_head'].'</td></tr>';
            $report .= '<tr><td>Details</td><td>Amount</td></tr>';
            $each_total_in = 0;
            $ck3 = DB::conn()->prepare("SELECT * FROM `account_transection` where `transection_type` = 'INCOME' AND `status` = 'Done' AND `ledger_id` = '".$fetch1['ledger_id']."' AND `transection_head_id` = '".$fetch2['transection_head_id']."'  ");
            $ck3->execute();
            $fe_ck3 = $ck3->fetchAll(PDO::FETCH_ASSOC);
            foreach($fe_ck3 AS $fetch3){
                $report .= '<tr><td>'.$fetch3['invoice_no'].'</td><td>'.$fetch3['in_amount'].'</td></tr>';
                $each_total_in +=$fetch3['in_amount'];

            }

            $report .= '<tr class="text-danger"><td><b>TOTAL</b></td><td><b>'.$each_total_in.'</b></td></tr>';

        }

        $net_in += $each_total_in;
    }

    $report .= '<tr class="text-defult"><td style="text-align:center;background-color:darkseagreen"><b>TOTAL CASH IN</b></td><td style="background-color:darkseagreen"><b>'.$net_in.'</b></td></tr>';


    $report .= '</table></div>';

    $report .= '</div>';

    $report .= '<div class="col-md-6">';


    $report .= '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';


    $report .= '<tr><td colspan="2" style="text-align:center;background-color:coral">CASH OUT</td></tr>';

    $net_out = 0;
    $ck1 = DB::conn()->prepare("SELECT `ledger_id`  FROM `account_transection` where `transection_type` = 'EXPENSE' AND `status` = 'Done' AND ( `transection_date` =  '".$date_from."' )  group by `ledger_id`  ");
    $ck1->execute();
    
    $fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
    foreach($fe_ck1 AS $fetch1){

        $info_ledger = SETUP::LEDGER_HEAD_SETUP($fetch1['ledger_id']);
        $report .= '<tr><td colspan="2" style="text-align:center;"><b>'.$info_ledger['ledger_head'].'</b></td></tr>';
        
        $ck2 = DB::conn()->prepare("SELECT `transection_head_id` FROM `account_transection` where `transection_type` = 'EXPENSE' AND `status` = 'Done' AND `ledger_id` = '".$fetch1['ledger_id']."'  group by `transection_head_id`  ");
        $ck2->execute();
        $fe_ck2 = $ck2->fetchAll(PDO::FETCH_ASSOC);
        foreach($fe_ck2 AS $fetch2){

            $info_ac_head = SETUP::ACCOUNT_HEAD_SETUP($fetch2['transection_head_id']);
            
            $report .= '<tr><td colspan="2" style="text-align:center;background-color: beige;">'.$info_ac_head['account_head'].'</td></tr>';
            $report .= '<tr><td>Details</td><td>Amount</td></tr>';
            
            $each_total_out = 0 ;
            $ck3 = DB::conn()->prepare("SELECT * FROM `account_transection` where `transection_type` = 'EXPENSE' AND `status` = 'Done' AND `ledger_id` = '".$fetch1['ledger_id']."' AND `transection_head_id` = '".$fetch2['transection_head_id']."'  ");
            $ck3->execute();
            $fe_ck3 = $ck3->fetchAll(PDO::FETCH_ASSOC);
            foreach($fe_ck3 AS $fetch3){
                $report .= '<tr><td>'.$fetch3['invoice_no'].'</td><td>'.$fetch3['out_amount'].'</td></tr>';
                $each_total_out +=$fetch3['out_amount'];

            }
            $report .= '<tr class="text-danger"><td><b>TOTAL</b></td><td><b>'.$each_total_out.'</b></td></tr>';


        }
        $net_out += $each_total_out;

    }

    $report .= '<tr class="text-defult"><td style="text-align:center;background-color:coral"><b>TOTAL CASH OUT</b></td><td style="background-color:coral"><b>'.$net_out.'</b></td></tr>';

    
    $report .= '</table></div>';


    $report .= '</div>';

    


    $report .= '</div>';


        $report .= '<div class="row"><div class="col-md-12"><div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">';

        $report .= '<tr><td><input  style="font-size:20px;font-weight:900" type="button" class="btn btn-info block" value="NET CASH :: '.number_format((float)$net_in - $net_out, 2, '.', '').'"></td></tr>';


        $report .= '</table></div></div></div>';

    print $report;

}else if ( $_GET['action'] == 'Account-Summary' ){

  

    $FROMDATE = date("Y-m-d", strtotime($_GET['date_from']));
    $TODATE = date("Y-m-d", strtotime($_GET['date_to']));


    $create_movement  = FIND::LEDGER_SUMMERY($_GET['EXTRAFILED'],$FROMDATE,$TODATE);

    
    $report = '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Date</th>
            <th>Description</th>
            <th>Income</th>
            <th>Expense</th>
            <th>Balance</th>
          

            </thead>
                <tbody>'; 

$query =DB::conn()->prepare("
    SELECT `movment_date`,`time`,
           `note`,
           `in_amount`,
           `out_amount`,
           (@rt:=@rt + `in_amount` - `out_amount`) AS runningbalance
    FROM `tempTable_account_summery_ledger`, (SELECT @rt:=0) rt
   
    ORDER BY `movment_date`,`time`");
    $query->execute();

$fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {

            $report .= '<tr>
            <td>'.date("d-m-Y", strtotime($fetch['movment_date'])).'</td>';
            
                $report .= '<td>'.$fetch['note'].'</td>';
        
            if($fetch['note'] == 'Closing Balance' ){
                $report .= '<td><p style="display:none">'.$fetch['in_amount'].'</p></td>';
                $report .= '<td><p style="display:none">'.$fetch['out_amount'].'</p></td>';

            }else{
                $report .= '<td>'.$fetch['in_amount'].'</td>';
                $report .= '<td>'.$fetch['out_amount'].'</td>';

            }


            $report .= '
            <td>'.$fetch['runningbalance'].'</td>
           

           </tr>';

        
        }
    
    
                    
              
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';


    $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_account_summery_ledger");
    $stm->execute();


    print $report;

}else if ( $_GET['action'] == 'Purchase Return Record' ){


    

    $date_from = date("Y-m-d", strtotime($_GET['date_from']));
    $date_to = date("Y-m-d", strtotime($_GET['date_to']));
    $EXTRAFILED = preg_quote($_GET['EXTRAFILED'], '/');


    if($_GET['report_type'] == 'All' ){

        $QUERY = " where `date` BETWEEN '".$date_from."' AND '".$date_to."' " ;

    }else if ($_GET['report_type'] == 'Supplier-Wise' ){

        $QUERY = " where `supplier_id` = '".$_GET['EXTRAFILED']."' AND   `date` BETWEEN '".$date_from."' AND '".$date_to."'  " ;


    }else if ( $_GET['report_type'] == 'By-Serial-No' ){

        $QUERY = " where `serial_no` REGEXP '".$EXTRAFILED."'   " ;


    }else{
        
        $QUERY = " ";
    }


    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
    
    $report .= '</table></div>';

    $report .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table table-hover table-condensed table-striped table-bordered" style="white-space:nowrap;" >
<thead>
<tr>
<th>Date</th> 
<th>Supplier Name</th> 
<th>Product Name</th> 
<th>Qty</th> 
<th>Price</th> 
<th>Total</th> 
</tr>
</thead>
<tbody>
                
            '; 
    $sl =1;
  
 

    $qry = DB::conn()->prepare("SELECT *  FROM `purches_return`  $QUERY ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {
    
                $info_supplier = SETUP::SETUP_SUPPLIER($fetch['supplier_id']);

        
                $report .= '<tr>
                <td>'.$fetch['date'].'</td>
                <td>'.$info_supplier['supplier_name'].'</td>
                <td>'.$fetch['serial_no'].'</td>
                <td>'.$fetch['quantity'].'</td>
                <td>'.$fetch['purches_price'].'</td>
                <td>'.$fetch['purches_price']*$fetch['quantity'].'</td>

              </tr>';

       

        }
        $report .= '</tbody></table>';   

                    
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';

    print $report;

    
}else if ( $_GET['action'] == 'Stock Report' ){


   
    

    $reportType = $_GET['report_type'] ?? '';
    $whereSql = '';
    $params = [];

    if ($reportType === 'FG-Category') {
        $whereSql = " WHERE B.`category_name` = :extra_field ";
        $params['extra_field'] = $_GET['EXTRAFILED'] ?? '';
    } elseif ($reportType === 'FG-Model') {
        $whereSql = " WHERE B.`model` = :extra_field ";
        $params['extra_field'] = $_GET['EXTRAFILED'] ?? '';
    } elseif ($reportType === 'Finished-Goods') {
        $whereSql = " WHERE B.`id` = :extra_field ";
        $params['extra_field'] = (int)($_GET['EXTRAFILED'] ?? 0);
    }

    $content = '<div class="row mydivclass">
    <div class="col-md-12">
    <div class="panel panel-default">
    <div class="panel-body" id="load_table">
    <div class="table-responsive">
    <table id="MSalary" class="table table-hover table-condensed table-striped table-bordered datatable" style="white-space:nowrap;">
    <thead><tr>
    <th>Sl</th><th>Category</th><th>Product Name</th><th>Model</th>
    <th>SERIAL</th><th>QUANTITY</th><th>Purchase Price</th><th>Sales Price</th>
    </tr></thead><tbody>';

    $sl = 1;
    $total_item = 0;
    $total_purchase = 0;
    $total_sales = 0;

    $sql = "
        SELECT
            A.sales_price,
            A.purches_price,
            A.serial_no,
            B.product_name,
            B.category_name,
            B.model,
            (
                COALESCE(ST.opening_qty, 0)
                + COALESCE(ST.regular_qty, 0)
                - COALESCE(PR.return_qty, 0)
                - COALESCE(SI.sales_qty, 0)
            ) AS ITEM_STOCK
        FROM purchase_item A
        JOIN setup_product B ON A.product_id = B.id
        LEFT JOIN (
            SELECT
                serial_no,
                SUM(CASE WHEN item_type = 'Opening Stock' THEN quantity ELSE 0 END) AS opening_qty,
                SUM(CASE WHEN item_type = 'Regular' THEN quantity ELSE 0 END) AS regular_qty
            FROM purchase_item
            WHERE status = 'Done'
              AND item_type IN ('Opening Stock', 'Regular')
            GROUP BY serial_no
        ) ST ON ST.serial_no = A.serial_no
        LEFT JOIN (
            SELECT serial_no, SUM(quantity) AS return_qty
            FROM purches_return
            GROUP BY serial_no
        ) PR ON PR.serial_no = A.serial_no
        LEFT JOIN (
            SELECT serial_no, SUM(quantity) AS sales_qty
            FROM sales_invoice_item
            GROUP BY serial_no
        ) SI ON SI.serial_no = A.serial_no
        $whereSql
        ORDER BY B.category_name, B.product_name, B.model
    ";

    $query2 = DB::conn()->prepare($sql);
    $query2->execute($params);
    $fetch_list2 = $query2->fetchAll(PDO::FETCH_ASSOC);

    foreach ($fetch_list2 as $fetch2) {
        $stock = (float)$fetch2['ITEM_STOCK'];

        if ($stock > 0 && $fetch2['product_name'] !== 'Service') {
            $content .= '<tr>
                <td>'.$sl++.'</td>
                <td>'.$fetch2['category_name'].'</td>
                <td>'.$fetch2['product_name'].'</td>
                <td>'.$fetch2['model'].'</td>
                <td>'.$fetch2['serial_no'].'</td>
                <td>'.$stock.'</td>
                <td>'.$fetch2['purches_price'].'</td>
                <td>'.$fetch2['sales_price'].'</td>
            </tr>';

            $total_item += $stock;
            $total_purchase += $fetch2['purches_price'];
            $total_sales += $fetch2['sales_price'];
        }
    }

    $content .= '</tbody><tfoot><tr>';
    $content .= '<th colspan="5" style="text-align:right">Total</th>';
    $content .= '<th>'.$total_item.'</th>';
    $content .= '<th>'.$total_purchase.'</th>';
    $content .= '<th>'.$total_sales.'</th>';
    $content .= '</tr></tfoot></table></div></div></div></div></div>';

    print $content;


}else if ( $_GET['action'] == 'Supplier Due Report'){

    
     
    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
    
    $report .= '</table></div>';

    if($_GET['report_type'] == 'All' ){


    $report .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Sl</th>
            <th>Supplier Id	</th>
            <th>Supplier Name	</th>
            <th>Bill Amount	</th>
            <th>Paid Amount	</th>
            <th>Returned Amount		</th>
            <th>Due</th>

            </thead>
                <tbody>'; 
    $sl =1;
    $qry = DB::conn()->prepare("SELECT *  FROM `setup_supplier`  ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    if ($qry->rowCount() > 0)
    {
        foreach($fetch_list AS $fetch) {
    
            $info_supplier_due = FIND::SUPPLIER_DUE($fetch['id']);
    
            if($info_supplier_due['supplier_due'] != 0 ){

                $report .= '<tr>
                <td>'.$sl++.'</td>
                <td>'.$fetch['code'].'</td>
                <td>'.$fetch['supplier_name'].'</td>
                <td>'.$info_supplier_due['total_invoice_price'].'</td>
                <td>'.$info_supplier_due['total_paid'].'</td>
                <td>'.$info_supplier_due['total_return'].'</td>
                <td>'.$info_supplier_due['supplier_due'].'</td>
    
               </tr>';

            }
           
        }
    
    }
                    
                      
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';
    
    }else{






        $FROMDATE = date("Y-m-d", strtotime($_GET['date_from']));
        $TODATE = date("Y-m-d", strtotime($_GET['date_to']));
    
    
        $create_movement  = FIND::SUPPLIER_LEDGER($_GET['EXTRAFILED'],$FROMDATE,$TODATE);
    
        
     
        $report = '<div class="row">
        <div class="col-md-12">
        
            <div class="panel panel-default">
                <div class="panel-body" id="load_table">
               
                <table class="table datatable" id="MSalary">
                <thead>
                                <th>sl</th>

                <th>Date</th>
                <th>Description</th>
                <th>Purchase </th>
                <th>Paid</th>
                <th>Return </th>
                <th>Closing Due</th>
            

                </thead>
                    <tbody>'; 
    
    $total_purchase =0;
    $total_pay =0;
    $total_return =0;
    $due = 0 ;

                $sl = 1 ; 
    $query =DB::conn()->prepare("
    SELECT
    `movment_date`,
    `time`,
    `note`,
    `PURCHASE`,
    `PAY`,
    `RET`,
    (@rt := @rt + `PURCHASE` - `PAY` - `RET` ) AS runningbalance
FROM
    `tempTable_supplier_ledger`,
    (SELECT @rt := 0) rt
ORDER BY
    `movment_date`,`time`");
        
        $query->execute();
    

    $fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);
    
            foreach($fetch_list AS $fetch) {

            $report .= '<tr>
            <td>'.$sl++.'</td>
            <td>'.date("d-m-Y", strtotime($fetch['movment_date'])).'</td>';
            
      



                $report .= '<td>'.$fetch['note'].'</td>';
            
            
            if($fetch['note'] == 'Opening Balance' ){
                $report .= '<td><p style="display:none">'.$fetch['PURCHASE'].' </p></td>';
                $report .= '<td><p style="display:none">'.$fetch['PAY'].'</p></td>';
                $report .= '<td><p style="display:none">'.$fetch['RET'].'</p></td>';

            }else{
                $report .= '<td>'.number_format((float)( $fetch['PURCHASE'] ), 2, '.', '').' </td>';
                $report .= '<td>'.number_format((float)( $fetch['PAY'] ), 2, '.', '').'</td>';
                $report .= '<td>'.number_format((float)( $fetch['RET'] ), 2, '.', '').'</td>';


            }


            

            $report .= '
            <td>'.number_format((float)( $fetch['runningbalance'] ), 2, '.', '').' </td>
           

           </tr>';
           $total_purchase +=$fetch['PURCHASE'];
           $total_pay +=$fetch['PAY'];
           $total_return += $fetch['RET'];
           $due = number_format((float)( $fetch['runningbalance'] ), 2, '.', '') ;
            
            }
        
        


                        
                  
        $report .= '</tbody> ';

              $report .= '<tfooter> ';
                $report .= '<tr> ';
                $report .= '<th colspan="3"> Total</th> '; 
                $report .= '<th> '.$total_purchase.'</th>';
                $report .= '<th> '.$total_pay.'</th>';
                $report .= '<th> '.$total_return.'</th>';
                $report .= '<th> '.$due.'</th>';
                $report .= '</tr> ';

              $report .= '</tfooter> 
              </table>
              </div>
                    
            </div>
        
        </div>
        </div>';
    

    }

 //   $stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_supplier_ledger");
   // $stm->execute();

    print  $report ;


}else if ( $_GET['action'] == 'Sales Record'){

    $date_from = date("Y-m-d", strtotime($_GET['date_from'] ?? ''));
    $date_to = date("Y-m-d", strtotime($_GET['date_to'] ?? ''));
    $report_type = $_GET['report_type'] ?? 'All';
    $extra_field = $_GET['EXTRAFILED'] ?? '';

    $where = " WHERE 1=1 ";
    $params = array();

    if ($report_type == 'All') {
        $where .= " AND A.invoice_date BETWEEN ? AND ? AND A.status = 'Done' ";
        $params = array($date_from, $date_to);
    } elseif ($report_type == 'Customer-Wise') {
        $where .= " AND A.customer_id = ? AND A.invoice_date BETWEEN ? AND ? AND A.status = 'Done' ";
        $params = array($extra_field, $date_from, $date_to);
    } elseif ($report_type == 'By-Sales-Invoice') {
        $where .= " AND A.invoice_no REGEXP ? AND A.status = 'Done' ";
        $params = array(preg_quote($extra_field, '/'));
    }

    /*
     * Fetch invoice, customer, employee and payment information together.
     * This replaces repeated SALES_INVOICE(), ADMIN_SETUP(),
     * SETUP_EMPLOYEEY(), SETUP_CUSTOMER() and ACCOUNT_TRANSECTION() calls.
     */
    $qry = DB::conn()->prepare("
        SELECT
            A.id,
            A.invoice_no,
            A.invoice_date,
            A.customer_id,
            A.poster,
            A.transection_id,
            A.transport_cost,
            A.total_vat_cost,
            A.discount,
            C.customer_name,
            E.name AS purchase_by,
            T.in_amount AS pay_now
        FROM sales_invoice A
        LEFT JOIN setup_customer C ON C.id = A.customer_id
        LEFT JOIN admin AD ON AD.id = A.poster
        LEFT JOIN setup_employee E ON E.id = AD.employee_id
        LEFT JOIN account_transection T ON T.id = A.transection_id
        $where
        ORDER BY A.id ASC
    ");
    $qry->execute($params);
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

    $invoice_ids = array_map('intval', array_column($fetch_list, 'id'));
    $invoice_subtotals = array();

    /*
     * Fetch all report invoice items in one query.
     * Keep the original per-item two-decimal rounding behavior.
     */
    if (count($invoice_ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($invoice_ids), '?'));

        $item_query = DB::conn()->prepare("
            SELECT sales_invoice_id, sales_price, quantity
            FROM sales_invoice_item
            WHERE sales_invoice_id IN ($placeholders)
            ORDER BY sales_invoice_id, id
        ");
        $item_query->execute($invoice_ids);

        foreach ($item_query->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $invoice_id = (int)$item['sales_invoice_id'];

            if (!isset($invoice_subtotals[$invoice_id])) {
                $invoice_subtotals[$invoice_id] = 0;
            }

            $invoice_subtotals[$invoice_id] += number_format(
                (float)($item['sales_price'] * $item['quantity']),
                2,
                '.',
                ''
            );
        }
    }

    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr>
    </table></div>';

    $report .= '<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
                <table class="table datatable" id="MSalary">
                <thead>
                <th>Sl</th>
                <th>Invoice No.</th>
                <th>Date</th>
                <th>Customer Name</th>
                <th>Sales By</th>
                <th>Invoice Price</th>
                <th>Paid</th>
                <th>Due</th>
                <th>Action</th>
                </thead>
                <tbody>';

    $sl = 1;
    $total_invoice = 0;

    foreach ($fetch_list as $invoice) {
        $invoice_id = (int)$invoice['id'];

        $sub_total = $invoice_subtotals[$invoice_id] ?? 0;

        $transport_cost = !empty($invoice['transport_cost'])
            ? number_format((float)$invoice['transport_cost'], 2, '.', '')
            : 0.00;

        $vat_cost = !empty($invoice['total_vat_cost'])
            ? number_format((float)$invoice['total_vat_cost'], 2, '.', '')
            : 0.00;

        $discount = !empty($invoice['discount'])
            ? number_format((float)$invoice['discount'], 2, '.', '')
            : 0.00;

        $invoice_price = number_format(
            (float)(($sub_total + $transport_cost + $vat_cost) - $discount),
            2,
            '.',
            ''
        );

        $pay_now = $invoice['pay_now'] ?? 0.00;
        $invoice_date = $invoice['invoice_date']
            ? date('d/m/Y', strtotime($invoice['invoice_date']))
            : '';

        $report .= '<tr>
            <td>'.$sl++.'</td>
            <td>'.$invoice['invoice_no'].'</td>
            <td>'.$invoice_date.'</td>
            <td>'.$invoice['customer_name'].'</td>
            <td>'.$invoice['purchase_by'].'</td>
            <td>'.$invoice_price.'</td>
            <td>'.$pay_now.'</td>
            <td>'.number_format((float)($invoice_price - $pay_now), 2, '.', '').'</td>
            <td>
                <a href="Sales-Challan-Copy.php?id='.$invoice_id.'" target="_BLINK"><span class="fa fa-file-text"></span></a>
                <a href="Sales/Sales-Entry/'.$invoice_id.'" target="_BLINK"><span class="fa fa-pencil"></span></a>
            </td>
        </tr>';

        $total_invoice += $invoice_price;
    }

    $report .= '</tbody>';
    $report .= '<tfoot><tr><th colspan="5">Total</th><th>'.$total_invoice.'</th></tr></tfoot>';
    $report .= '</table>
            </div>
        </div>
    </div>
    </div>';

    print $report;


}else if ( $_GET['action'] == 'Sales Record With Details'){

    $date_from = date("Y-m-d", strtotime($_GET['date_from'] ?? ''));
    $date_to = date("Y-m-d", strtotime($_GET['date_to'] ?? ''));
    $report_type = $_GET['report_type'] ?? 'All';
    $extra_field = $_GET['EXTRAFILED'] ?? '';

    $where = " WHERE 1=1 ";
    $params = array();

    if ($report_type == 'All') {
        $where .= " AND A.invoice_date BETWEEN ? AND ? AND A.status = 'Done' ";
        $params = array($date_from, $date_to);
    } elseif ($report_type == 'Customer-Wise') {
        $where .= " AND A.customer_id = ? AND A.invoice_date BETWEEN ? AND ? AND A.status = 'Done' ";
        $params = array($extra_field, $date_from, $date_to);
    } elseif ($report_type == 'By-Sales-Invoice') {
        $where .= " AND A.invoice_no REGEXP ? AND A.status = 'Done' ";
        $params = array(preg_quote($extra_field, '/'));
    }

    /*
     * Fetch report invoices and display names in one query.
     */
    $qry = DB::conn()->prepare("
        SELECT
            A.id,
            A.invoice_no,
            A.invoice_date,
            A.customer_id,
            A.poster,
            A.transport_cost,
            A.total_vat_cost,
            A.discount,
            C.customer_name,
            E.name AS purchase_by
        FROM sales_invoice A
        LEFT JOIN setup_customer C ON C.id = A.customer_id
        LEFT JOIN admin AD ON AD.id = A.poster
        LEFT JOIN setup_employee E ON E.id = AD.employee_id
        $where
        ORDER BY A.id ASC
    ");
    $qry->execute($params);
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

    $invoice_ids = array_map('intval', array_column($fetch_list, 'id'));
    $customer_ids = array_values(array_unique(array_map(
        'intval',
        array_column($fetch_list, 'customer_id')
    )));

    $report_items = array();
    $invoice_subtotals = array();

    /*
     * Fetch displayed items and product details in one query.
     */
    if (count($invoice_ids) > 0) {
        $placeholders = implode(',', array_fill(0, count($invoice_ids), '?'));

        $item_query = DB::conn()->prepare("
            SELECT
                I.id,
                I.sales_invoice_id,
                I.product_id,
                I.serial_no,
                I.sales_price,
                I.quantity,
                P.model,
                P.product_name
            FROM sales_invoice_item I
            LEFT JOIN setup_product P ON P.id = I.product_id
            WHERE I.sales_invoice_id IN ($placeholders)
            ORDER BY I.sales_invoice_id, I.id
        ");
        $item_query->execute($invoice_ids);

        foreach ($item_query->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $invoice_id = (int)$item['sales_invoice_id'];

            if (!isset($report_items[$invoice_id])) {
                $report_items[$invoice_id] = array();
            }
            $report_items[$invoice_id][] = $item;

            if (!isset($invoice_subtotals[$invoice_id])) {
                $invoice_subtotals[$invoice_id] = 0;
            }
            $invoice_subtotals[$invoice_id] += number_format(
                (float)($item['sales_price'] * $item['quantity']),
                2,
                '.',
                ''
            );
        }
    }

    /*
     * Reproduce CUSTOMER_DUE() for every customer in the report.
     * IMPORTANT: its original formula includes invoices of every status,
     * not only Done invoices or invoices within the selected date range.
     */
    $customer_due_map = array();

    if (count($customer_ids) > 0) {
        $customer_placeholders = implode(',', array_fill(0, count($customer_ids), '?'));

        $due_invoice_query = DB::conn()->prepare("
            SELECT id, customer_id, transport_cost, total_vat_cost, discount
            FROM sales_invoice
            WHERE customer_id IN ($customer_placeholders)
            ORDER BY id
        ");
        $due_invoice_query->execute($customer_ids);

        $due_invoice_headers = $due_invoice_query->fetchAll(PDO::FETCH_ASSOC);
        $due_invoice_subtotals = array();
        $due_invoice_customer = array();

        foreach ($due_invoice_headers as $header) {
            $due_invoice_id = (int)$header['id'];
            $due_customer_id = (int)$header['customer_id'];

            $due_invoice_customer[$due_invoice_id] = $due_customer_id;
            $due_invoice_subtotals[$due_invoice_id] = 0;
        }

        /*
         * One scan of all invoice items belonging to these customers.
         * Round each line exactly as TOTAL_SALES_INVOICE_PRICE() does.
         */
        $due_item_query = DB::conn()->prepare("
            SELECT I.sales_invoice_id, I.sales_price, I.quantity
            FROM sales_invoice_item I
            INNER JOIN sales_invoice S ON S.id = I.sales_invoice_id
            WHERE S.customer_id IN ($customer_placeholders)
            ORDER BY I.sales_invoice_id, I.id
        ");
        $due_item_query->execute($customer_ids);

        foreach ($due_item_query->fetchAll(PDO::FETCH_ASSOC) as $item) {
            $due_invoice_id = (int)$item['sales_invoice_id'];

            if (isset($due_invoice_subtotals[$due_invoice_id])) {
                $due_invoice_subtotals[$due_invoice_id] += number_format(
                    (float)($item['sales_price'] * $item['quantity']),
                    2,
                    '.',
                    ''
                );
            }
        }

        foreach ($due_invoice_headers as $header) {
            $due_invoice_id = (int)$header['id'];
            $due_customer_id = (int)$header['customer_id'];

            $transport_cost = !empty($header['transport_cost'])
                ? number_format((float)$header['transport_cost'], 2, '.', '')
                : 0.00;

            $vat_cost = !empty($header['total_vat_cost'])
                ? number_format((float)$header['total_vat_cost'], 2, '.', '')
                : 0.00;

            $discount = !empty($header['discount'])
                ? number_format((float)$header['discount'], 2, '.', '')
                : 0.00;

            $invoice_total = number_format(
                (float)((
                    $due_invoice_subtotals[$due_invoice_id]
                    + $transport_cost
                    + $vat_cost
                ) - $discount),
                2,
                '.',
                ''
            );

            if (!isset($customer_due_map[$due_customer_id])) {
                $customer_due_map[$due_customer_id] = array(
                    'total_invoice_price' => 0,
                    'total_receive' => null
                );
            }

            $customer_due_map[$due_customer_id]['total_invoice_price'] += $invoice_total;
        }

        /*
         * Preserve NULL when a customer has no matching receipt rows,
         * as the original SUM() helper returned NULL in that situation.
         */
        $receipt_query = DB::conn()->prepare("
            SELECT transection_to_id, SUM(in_amount) AS total_receive
            FROM account_transection
            WHERE transection_to = 'Customer'
              AND transection_to_id IN ($customer_placeholders)
            GROUP BY transection_to_id
        ");
        $receipt_query->execute($customer_ids);

        foreach ($receipt_query->fetchAll(PDO::FETCH_ASSOC) as $receipt) {
            $customer_id = (int)$receipt['transection_to_id'];

            if (!isset($customer_due_map[$customer_id])) {
                $customer_due_map[$customer_id] = array(
                    'total_invoice_price' => 0,
                    'total_receive' => null
                );
            }

            $customer_due_map[$customer_id]['total_receive'] = $receipt['total_receive'];
        }
    }

    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr>
    </table></div>';

    $report .= '<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
                <table class="table table-hover table-condensed table-striped table-bordered" style="white-space:nowrap;">
                <thead>
                <tr>
                    <th>Invoice No.</th>
                    <th>Date</th>
                    <th>Customer Name</th>
                    <th>Employee Name</th>
                    <th>Saved By</th>
                    <th>Product Name</th>
                    <th>VAT</th>
                    <th>Discount</th>
                    <th>Transport Cost</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>';

    $sl = 1;

    foreach ($fetch_list as $invoice) {
        $invoice_id = (int)$invoice['id'];
        $customer_id = (int)$invoice['customer_id'];

        $sub_total = $invoice_subtotals[$invoice_id] ?? 0;

        $transport_cost = !empty($invoice['transport_cost'])
            ? number_format((float)$invoice['transport_cost'], 2, '.', '')
            : 0.00;

        $vat_cost = !empty($invoice['total_vat_cost'])
            ? number_format((float)$invoice['total_vat_cost'], 2, '.', '')
            : 0.00;

        $discount = !empty($invoice['discount'])
            ? number_format((float)$invoice['discount'], 2, '.', '')
            : 0.00;

        $invoice_price = number_format(
            (float)(($sub_total + $transport_cost + $vat_cost) - $discount),
            2,
            '.',
            ''
        );

        $invoice_date = $invoice['invoice_date']
            ? date('d/m/Y', strtotime($invoice['invoice_date']))
            : '';

        $customer_due = $customer_due_map[$customer_id] ?? array(
            'total_invoice_price' => 0,
            'total_receive' => null
        );

        $total_receive = $customer_due['total_receive'];
        $customer_balance = number_format(
            (float)($customer_due['total_invoice_price'] - ($total_receive ?? 0)),
            2,
            '.',
            ''
        );

        $report .= '<tr>
            <td>'.$invoice['invoice_no'].'</td>
            <td>'.$invoice_date.'</td>
            <td>'.$invoice['customer_name'].'</td>
            <td>'.$invoice['purchase_by'].'</td>
            <td></td>
            <td></td>
            <td>'.$invoice['total_vat_cost'].'</td>
            <td></td>
            <td>'.$invoice['transport_cost'].'</td>
            <td></td>
            <td></td>
            <td></td>
            <td>
                <a href="Sales-Challan-Copy.php?id='.$invoice_id.'" target="_BLINK"><span class="fa fa-file-text"></span></a>
                <a href="Sales/Sales-Entry/'.$invoice_id.'" target="_BLINK"><span class="fa fa-pencil"></span></a>
            </td>
        </tr>';

        $total_qty = 0;
        $items_for_invoice = $report_items[$invoice_id] ?? array();
        $count = count($items_for_invoice);

        foreach ($items_for_invoice as $fetch2) {
            $count_sl = $sl++;

            if ($count_sl == 1) {
                $rowspan = "rowspan='".$count."'";
            } else {
                $rowspan = '';
            }

            $report .= '<tr>
                <td colspan="5" '.$rowspan.'></td>
                <td><b class="text-info">'.$fetch2['serial_no'].' </b><b class="text-danger">'.$fetch2['model'].' </b><br><b class="text-defult">'.$fetch2['product_name'].'</b></td>
                <td colspan="3"></td>
                <td style="text-align: right;">'.$fetch2['sales_price'].'</td>
                <td style="text-align: center;">'.$fetch2['quantity'].'</td>
                <td style="text-align: right;">'.$fetch2['sales_price']*$fetch2['quantity'].'</td>
                <td></td>
            </tr>';

            $total_qty += $fetch2['quantity'];
        }

        $report .= ' <tr style="font-weight: bold;">
            <td colspan="10"></td>
            <td style="text-align: center;">Total Quantity<br>'.$total_qty.'</td>
            <td style="text-align: right;">
                Total: '.$invoice_price.'<br>
                Total Paid: '.$total_receive.'<br>
                Total Due: '.$customer_balance.'
            </td>
            <td></td>
        </tr>';
    }

    $report .= '</tbody></table>';
    $report .= '</div>
        </div>
    </div>
    </div>';

    print $report;

}else if ( $_GET['action'] == 'Customer Due Report'){

    $FROMDATE = date("Y-m-d", strtotime($_GET['date_from']));
    $TODATE = date("Y-m-d", strtotime($_GET['date_to']));


    $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
    <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
    
    $report .= '</table></div>';
    

    if($_GET['report_type'] == 'All' ){


    $report .= '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body" id="load_table">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Sl</th>
            <th>Customer Id	</th>
            <th>Shop Name</th>
            <th>Customer Name	</th>
            <th>Invoice Amount	</th>
            <th>Receive </th>
            <th>Due</th>
            </thead>
                <tbody>'; 
    $sl =1;
    $total_invoice = 0 ;$total_receive = 0 ;$total_due = 0 ;
    $qry = DB::conn()->prepare("SELECT * FROM `setup_customer` ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    if ($qry->rowCount() > 0)
    {
        foreach($fetch_list AS $fetch) {
    
            $info_customer_due = FIND::CUSTOMERDUE($fetch['id'],date("Y-m-d"));

    if($info_customer_due['customer_due'] != 0 ){

        $report .= '<tr>
        <td>'.$sl++.'</td>
        <td>'.$fetch['code'].'</td>
        <td>'.$fetch['shop_name'].'</td>
        <td>'.$fetch['customer_name'].'</td>
        <td>'.$info_customer_due['invoice_amount'].'</td>
        <td>'.$info_customer_due['transection_amount'].'</td>
        <td>'.$info_customer_due['customer_due'].'</td>

       </tr>';

    $total_invoice += $info_customer_due['invoice_amount'] ;$total_receive += $info_customer_due['transection_amount'] ;$total_due += $info_customer_due['customer_due'] ;
    }
          
        }
    
    }
         
    $report .= '</tbody> 
    <tfoot>
    <tr style="color:red;" >
    <td></td>    
    <td></td>    
    <td></td>    
    <td >Total</td> <td>'.$total_invoice.'</td> <td>'.$total_receive.'</td> <td>'.$total_due.'</td>
    </tr>
    </tfoot>
    </table>
    </div>
          
  </div>

</div>
</div>';


}else{


    FIND::CUSTOMER_LEDGER($_GET['EXTRAFILED'],$FROMDATE,$TODATE);
    $customer_info = SETUP::SETUP_CUSTOMER($_GET['EXTRAFILED']);

      
 
    $report = '<div class="row">
    <div class="col-md-12">
    
        <div class="panel panel-default">
            <div class="panel-body">
           
            <table class="table datatable" id="MSalary">
            <thead>
            <th>Sl</th>

            <th>Date</th>
            <th> Description </th>
            <th> Debit </th>
            <th> Credit </th>
            <th>Due</th>
            </thead>
                <tbody>'; 

                $total_invoice_amount =0;
                $total_receive_amount =0;
   $due = 0 ;
$query = DB::conn()->prepare("
SELECT 
    movment_date,
    note,
    link,
    invoice_amount,
    receive_amount,
    @running_due := @running_due + invoice_amount - receive_amount AS running_due
FROM 
    tempTable_customer_ledger,
    (SELECT @running_due := 0) AS init
ORDER BY 
    movment_date, time


");
$query->execute();
            
$sl = 1;
$fetch_list = $query->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {

            $report .= '<tr>
            <td>'.$sl++.'</td>
            <td>'.date("d-m-Y", strtotime($fetch['movment_date'])).'</td>';
            
            if($fetch['link'] === 'No LInk' ){
                $report .= '<td>'.$fetch['note'].'</td>';
            }else{
                $report .= '<td><a href="'.$fetch['link'].'">'.$fetch['note'].'</a></td>';
            }
            
        
                $report .= '<td>'.$fetch['invoice_amount'].' </td>';
                $report .= '<td>'.$fetch['receive_amount'].'</td>';


            


            

            $report .= '
            <td>'.$fetch['running_due'].' </td>
           

           </tr>';
           $total_invoice_amount +=$fetch['invoice_amount'];
           $total_receive_amount +=$fetch['receive_amount'];
          $due = number_format((float)( $fetch['running_due'] ), 2, '.', '') ;
        }
    
    
        $report .= '<tfoot>
        <tr>
            <th colspan="3" style="text-align:right"><b>Total</b></th>
            <th>' . $total_invoice_amount . '</th>
            <th>' . $total_receive_amount . '</th>
            <th style="color:red;font-size:18px;"> '.$due.'</th>

        </tr>
        </tfoot>';
        
        
              
    $report .= '</tbody> 
          </table>
          </div>
                
        </div>
    
    </div>
    </div>';

        
      

$stm = DB::conn()->prepare("DROP table IF EXISTS tempTable_customer_ledger");
$stm->execute();

        
}              
  

print  $report ;


}else if ( $_GET['action'] == 'Purchase Return Report'){



    $date_from = date("Y-m-d", strtotime($_GET['date_from']));
    $date_to = date("Y-m-d", strtotime($_GET['date_to']));
    $EXTRAFILED = preg_quote($_GET['EXTRAFILED'], '/');

if($_GET['report_type'] == 'All' ){

$QUERY = " where A.`date` BETWEEN '".$date_from."' AND '".$date_to."' " ;

}else if ($_GET['report_type'] == 'Supplier-Wise' ){

$QUERY = " where A.`supplier_id` = '".$_GET['EXTRAFILED']."' AND  A.`date` BETWEEN '".$date_from."' AND '".$date_to."'   " ;

}else{

$QUERY = " ";
}

  
      $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
      <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
      
      $report .= '</table></div>';

      $report .= '<div class="row">
      <div class="col-md-12">
      
          <div class="panel panel-default">
              <div class="panel-body" id="load_table">
             
              <table class="table datatable" id="MSalary">
              <thead>
              <th>Sl</th>
              <th>Date</th>
              <th>Supplier Name</th>
              <th>Product Name</th>
              <th>Serial No</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Total</th>
              </thead>
                  <tbody>'; 
      $sl =1;
  
      $total_invoice =0;
      $qry = DB::conn()->prepare("SELECT A.*,B.`supplier_name` FROM `purches_return`  A  JOIN `setup_supplier` B ON (A.`supplier_id` = B.`id` ) $QUERY ORDER BY A.`id` ASC");
      $qry->execute();
      $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
     
          foreach($fetch_list AS $fetch) {
        
            $info_product = SETUP::SETUP_PRODUCT($fetch['product_id']);
            $product = "Model " . $info_product['model'] . " Product  " .  $info_product['product_name']  ; 
            $total = $fetch['purches_price']*$fetch['quantity'] ; 

            if($total > 0 ){
 $report .= '<tr>
            <td>'.$sl++.'</td>
            <td>'.$fetch['date'].'</td>
            <td>'.$fetch['supplier_name'].'</td>
            <td>'.$product.'</td>
            <td>'.$fetch['serial_no'].'</td>
            <td>'.$fetch['quantity'].'</td>
            <td>'.$fetch['purches_price'].'</td>
            <td>'.$total.' </td>

            </tr> ';
            }
           

  
            $total_invoice += $total; 


           }
      
    
                      
             
      $report .= '</tbody> ';

         $report .= '<tr> ';
            $report .= '<td colspan="7"> Total</td> ';
              $report .= '<td> '.$total_invoice.'</td>';

         $report .= '</tr> ';
$report .= '<tfooter>';


$report .= '</tfooter>';

            $report .= '</table>
            </div>
                  
          </div>
      
      </div>
      </div>';
 
      
  
      print  $report ;
  


}else if ( $_GET['action'] == 'Purchase Record'){

    $date_from = date("Y-m-d", strtotime($_GET['date_from']));
    $date_to = date("Y-m-d", strtotime($_GET['date_to']));
    $EXTRAFILED = preg_quote($_GET['EXTRAFILED'], '/');

if($_GET['report_type'] == 'All' ){

$QUERY = " where A.`invoice_date` BETWEEN '".$date_from."' AND '".$date_to."' " ;

}else if ($_GET['report_type'] == 'Supplier-Wise' ){

$QUERY = " where A.`supplier_id` = '".$_GET['EXTRAFILED']."' AND  A.`invoice_date` BETWEEN '".$date_from."' AND '".$date_to."'   " ;

}else if ( $_GET['report_type'] == 'By-Purchase-Invoice' ){

$QUERY = " where `supplier_bill_no` REGEXP '".$EXTRAFILED."'   " ;

}else{

$QUERY = " ";
}

  
      $report = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
      <tr><th colspan="6" style="text-align:center;font-size:18px;color:red">'.$_GET['action'].'</th></tr> ';
      
      $report .= '</table></div>';

      $report .= '<div class="row">
      <div class="col-md-12">
      
          <div class="panel panel-default">
              <div class="panel-body" id="load_table">
             
              <table class="table datatable" id="MSalary">
              <thead>
              <th>Sl</th>
              <th>Bill No.</th>
              <th>Date</th>
              <th>Supplier Name</th>
              <th>Total</th>
              <th>Action</th>

              </thead>
                  <tbody>'; 
      $sl =1;
      $total_sub_total =0;
      $total_vat =0;
      $total_transport =0;
      $total_discount =0;
      $total_invoice =0;
      $qry = DB::conn()->prepare("SELECT A.* FROM `purchase`  A $QUERY ORDER BY A.`id` ASC");
      $qry->execute();
      $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
     
          foreach($fetch_list AS $fetch) {
      
            $invoice_info = SETUP::SETUP_PURCHASE($fetch['id']);

            $invoice_date = date("d-m-Y", strtotime($fetch['invoice_date']));

            $report .= '<tr>
            <td>'.$sl++.'</td>
            <td>'.$fetch['supplier_bill_no'].'</td>
            <td>'.$invoice_date.'</td>
            <td>'.$invoice_info['supplier_name'].'</td>
            <td>'.$invoice_info['invoice_price'].' </td>
            <td>
            <a href="purchase_invoice_copy.php?id='.$fetch['id'].'" target="_BLINK"><span class="fa fa-file-text"></span></a>
            <a href="sales/Local-Purchase/'.$fetch['id'].'" target="_BLINK"><span class="fa fa-pencil"></span></a>
            </td>


            </tr> ';

  
            $total_sub_total += $invoice_info['sub_total'] ; 
            $total_vat += $fetch['vat_cost'] ; 
            $total_transport += $fetch['transport_cost'] ; 
            $total_invoice += $invoice_info['invoice_price'] ; 

           }
      
    
                      
             
      $report .= '</tbody> ';

         $report .= '<tr> ';
            $report .= '<td colspan="4"> Total</td> ';

              $report .= '<td> '.$total_invoice.'</td> <td></td>';

         $report .= '</tr> ';
$report .= '<tfooter>';


$report .= '</tfooter>';

            $report .= '</table>
            </div>
                  
          </div>
      
      </div>
      </div>';
 
      
  
      print  $report ;
  

}else{


}

?>