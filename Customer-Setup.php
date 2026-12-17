<?php

include('xml_customer_list.php');
$xml_customer_list = simplexml_load_file("xml_customerList.xml");



$CODE = SETUP::SETUP_CODE('setup_customer');

    if($_GET['related_id'] == 'New'){
      

$customer_code = $CODE['only_code'];
$customer_name = '';
$address = '';
$mobile =  '';
$customer_type =  '';
$email =  '';
$creadit_limit  =  '50000';
$related_id = 'new_id';
$shop_name = '';

}else{

$DATA  = SETUP::SETUP_CUSTOMER($_GET['related_id']);

$customer_name = $DATA['customer_name'];
$address =  $DATA['address'];
$mobile =  $DATA['mobile'];
$customer_type =  $DATA['customer_type'];
$email =  $DATA['email'];
$related_id = $DATA['id'];
$creadit_limit =$DATA['creadit_limit'];
$shop_name =$DATA['shop_name'];
$customer_code = $CODE['prefix'] . $DATA['code'];

}
    $content = '<div class="row animated bounceIn">
    <div class="col-md-12">

        <div class="panel panel-default">
            <div class="panel-body">
            <form id="myform">
            
            <div class="alert alert-success alert-dismissible" id="success" style="display:none;">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
          </div>
          <input type="hidden" name="related_id" id="related_id" value="'.$related_id.'" >
            <table class="table table-hover table-condensed table-striped table-bordered">
                ';
                
                
$content .= '<tr>';
$content .= '<th>Customer Id </th>';
$content .= '<td>';
$content .= '<input type="text" readonly class="form-control text-danger" value="'.$customer_code.'" >';
$content .= '</td>';
$content .= '<th class="form-group required control-label">Mobile</th>';
$content .= '<td><input type="text"  class="form-control" value="'.$mobile.'" name="mobile" id="mobile"><span class="help-block" id="mess_box_mobile"></span></td>';      
$content .= '</tr>';
            

$content .= '<tr>';
$content .= '<th class="form-group required control-label">Shop Name </th>';
$content .= '<td><input type="text" class="form-control" value="'.$shop_name.'" required name="shop_name" id="shop_name"><span class="help-block" id="mess_box_shop_name"></span>
</td>';
$content .= '<th class="form-group required control-label">Customer Name</th>';
$content .= '<td> <input type="text" class="form-control" value="'.$customer_name.'" required name="customer_name" id="customer_name"><span class="help-block" id="mess_box_customer_name"></span></td>';      
$content .= '</tr>';


$content .= '<tr>';
$content .= '<th >Address</th>';
$content .= '<td><input type="text" class="form-control" value="'.$address.'" name="address" id="address"></td>';
$content .= '<th>Email</th>';
$content .= '<td> <input type="text" class="form-control" value="'.$email.'" name="email" id="email"></td>';      
$content .= '</tr>';






$content .= '<tr>


<th>Customer Type:</th>
<td> <div class="form-group">
<div class="col-md-12">
Retail? <label class="switch switch-small">
    <input type="radio" name="switch-radio1" id=""  checked value="Retail"/>
    <span></span>
</label>
Wholesale ? <label class="switch switch-small">
    <input type="radio" name="switch-radio1" value="Wholesale"/>
    <span></span>
</label>                                        
                                   
</div>
</div></td>';
$content .= '<th  class="form-group required control-label">Credit Limit</th>';
$content .= '<td> <input type="text" class="form-control" value="'.$creadit_limit.'" name="creadit_limit" id="creadit_limit"><span class="help-block" id="mess_box_creadit_limit"></span></td>

</tr>';
         

        $content .='  <tr><td style="text-align:center;" colspan="4"><input type="button" name="save_customer" id="save_customer" class="btn btn-primary" value="Save Customer"></td> </tr>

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
        <th>Name</th>
        <th>Contact Number</th>
        <th>Address</th>
        <th>Action</th>
        </thead>
            <tbody>'; 
$sl =1;
foreach ( $xml_customer_list->ROW as  $value ) { 




        $content .= '<tr>
        <th>'.$sl++.'</th>
        <th>'.$value['customer_name'].'</th>
        <th>'.$value['mobile'].'</th>
        <th>'.$value['address'].'</th>
        <td><a href="sales/Customer-Setup/'.$value['id'].'" ><i class="fa fa-edit danger"></i><a></td>
       </tr>';
    }


                
                  
$content .= '</tbody> 
      </table>
      </div>
            
    </div>

</div>
</div>';


print $content;
?>



