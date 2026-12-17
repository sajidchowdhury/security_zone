<?php

/** create XML file */ 

$customerArray = array();

$qry = DB::conn()->prepare("SELECT A.*  FROM `setup_customer` A  ");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach ($fetch_list as $fetch) { 

    array_push($customerArray, $fetch);
}




if(count($customerArray) > 0 ){

  createXMLfileCustomer($customerArray);

}else{
  createXMLfileCustomer($customerArray=[]);
}


/* free result set */




function createXMLfileCustomer($customerArray){
  
   $filePath = 'xml_customerList.xml';

   $dom     = new DOMDocument('1.0', 'utf-8'); 

   $root      = $dom->createElement('ROWDATA'); 

   for($i=0; $i<count($customerArray); $i++){
     
     $customerId        =  $customerArray[$i]['id'];  

     $code    =  $customerArray[$i]['code']; 
     $shop_name = htmlspecialchars($customerArray[$i]['shop_name']);
     $customer_name    =  $customerArray[$i]['customer_name']; 
     $customer_type    =  $customerArray[$i]['customer_type']; 
     $address    =  $customerArray[$i]['address']; 
     $mobile    =  $customerArray[$i]['mobile']; 


     $customer = $dom->createElement('ROW');
     $customer->setAttribute('id', $customerId);
     $customer->setAttribute('code', $code);
     $customer->setAttribute('shop_name', $shop_name);
     $customer->setAttribute('customer_name', $customer_name);
     $customer->setAttribute('customer_type', $customer_type);
     $customer->setAttribute('address', $address);
     $customer->setAttribute('mobile', $mobile);

     $root->appendChild($customer);

   }

   $dom->appendChild($root); 

   $dom->save($filePath); 

 } 