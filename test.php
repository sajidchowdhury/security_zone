<?php
include('function_query.php');


function generateQRCode($id) {
   
    $query = DB::conn()->prepare("SELECT `id`  FROM `setup_customer` where `id` = '".$id."'  ");
$query->execute();
$row = $query->fetch(PDO::FETCH_ASSOC);
    
    // Check if a record was found

        
        // Generate the client's QR code
        $clientName = $row['shop_name'];
        $clientPhone = $row['mobile'];
        $qrData = "tel:$clientPhone";
        
        // Generate the QR code image
        $qrCode = new QRCode($qrData);
        $qrCode->setSize(300);
        $zzz->render('upload/qrcode.png');
        
        echo "QR code generated successfully!";

    
    // Close the database connection
    $conn->close();
}

generateQRCode(6);

?>