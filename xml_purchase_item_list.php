<?php

/** create XML file */ 

$productArray = array();

$qry = DB::conn()->prepare("SELECT A.product_id,A.serial_no,B.product_name,B.model,B.category_name  FROM `purchase_item`  A JOIN setup_product B ON (A.product_id = B.id)  ");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
foreach ($fetch_list as $fetch) { 
    array_push($productArray, $fetch);
}


if(count($productArray) > 0 ){

    createXMLfile($productArray);

}else{
  createXMLfile($productArray=[]);
}

/* free result set */




function createXMLfile($productArray){
  

   $filePath = 'xml_purchase_item_list.xml';

   $dom     = new DOMDocument('1.0', 'utf-8'); 

   $root      = $dom->createElement('ROWDATA'); 

   for($i=0; $i<count($productArray); $i++){
     
     $productId        =  $productArray[$i]['product_id'];  

     $productName = htmlspecialchars($productArray[$i]['product_name'] );

     $productCategory    =  $productArray[$i]['category_name']; 
     $productModel    =  $productArray[$i]['model']; 
     $productSerial    =  $productArray[$i]['serial_no']; 


     $product = $dom->createElement('ROW');
     $product->setAttribute('id', $productId);
     $product->setAttribute('product_name', $productName);
     $product->setAttribute('category_name', $productCategory);
     $product->setAttribute('model', $productModel);
     $product->setAttribute('serial_no', $productSerial);

     $root->appendChild($product);

   }

   $dom->appendChild($root); 

   $dom->save($filePath); 

 } 