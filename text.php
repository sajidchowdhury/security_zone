<?php
include_once("auth.php");
include('function_query.php');
?>
 <link rel="stylesheet" type="text/css" id="theme" href="css/theme-default.css"/>




 <?php 

$qry = DB::conn()->prepare("SELECT count(id) as no_of_invoice,transection_to_id FROM `account_transection` where transection_to = 'Customer' and  data_inserted_from = 'Sales Entry' group by transection_to_id");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

    foreach($fetch_list AS $fetch) {

        if($fetch['no_of_invoice'] > 1 ){

            
            $qry2 = DB::conn()->prepare("SELECT count(id) as no_of_invoice,customer_id FROM `sales_invoice` where customer_id = '".$fetch['transection_to_id']."' group by customer_id");
            $qry2->execute();
            $fetch_list2 = $qry2->fetchAll(PDO::FETCH_ASSOC);
            foreach($fetch_list2 AS $fetch2) {
          
                if($fetch2['no_of_invoice'] > 1 ){

                    print "$fetch2[no_of_invoice] ----  $fetch2[customer_id] <br>";

                }
            }


        }
       
    }

?>