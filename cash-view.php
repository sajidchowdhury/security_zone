<?php 
$company_info = SETUP::SETUP_COMPANY('Active');
$balance_info = FIND::CASH_VIEW('ALL','','');

$content = '<div class="table-responsive"><table style="width:100%;" class="table table-hover table-condensed table-striped table-bordered">
<tr><th colspan="6" style="text-align:center;font-size:18px;color:red">Cash View</th></tr> ';

$content .= '</table></div>';

$content .= '<div class="container"><div class="row">

    <div class="col-md-3">
        
        <div class="widget widget-info">
        <div class="widget-title"<a href="#" class="list-group">
        <img style="height:150px;" src="img/cash.gif" />
    </a></div>
        <div class="widget-subtitle">Cash Balance</div>
        <div class="widget-int">৳ <span data-toggle="counter" data-to="1564">'.$balance_info['cash_balance'].'</span></div>
        
        </div>

        
    </div>
    <div class="col-md-3">
        
    <div class="widget widget-info">
    <div class="widget-title"><a href="#" class="list-group">
    <img style="height:150px;" src="img/bank.gif" />
</a>
</div>
    <div class="widget-subtitle">Bank Balance</div>
    <div class="widget-int">৳ <span data-toggle="counter" data-to="1564">'.$balance_info['bank_balance'].'</span></div>
    
    </div>

        
    </div>
    <div class="col-md-3">
        
          
    <div class="widget widget-info">
    <div class="widget-title"><a href="#" class="list-group">
    <img style="height:150px;" src="img/mobile_payment.gif" />
</a></div>
    <div class="widget-subtitle">Mobile Balance</div>
    <div class="widget-int">৳ <span data-toggle="counter" data-to="1564">'.$balance_info['mobile_balance'].'</span></div>
    
    </div>


    
</div>


    <div class="col-md-3">
        
          
    <div class="widget widget-info">
    <div class="widget-title"><a href="#" class="list-group">
    <img style="height:150px;" src="img/toal_tk.gif" />
</a></div>
    <div class="widget-subtitle">Total Balance</div>
    <div class="widget-int">৳ <span data-toggle="counter" data-to="1564">'.$balance_info['total_balance'].'</span></div>
    
    </div>


    
</div>
</div>';

$content .= '   <!-- START WIDGETS -->                    
<div class="row">';

$ck1 = DB::conn()->prepare("SELECT `id` FROM `setup_bank`   ");
$ck1->execute();

$fe_ck1 = $ck1->fetchAll(PDO::FETCH_ASSOC);
foreach($fe_ck1 AS $fetch1){

$info_bank = SETUP::BANK_SETUP($fetch1['id']);

    $content .= '<div class="col-md-3">
        
        <!-- START WIDGET MESSAGES -->
        <div class="widget widget-default widget-item-icon">
            <div class="widget-item-left">
                <h1 style="font-weight:900">৳</h1>
            </div>                             
            <div class="widget-data">
                <div class="widget-int num-count">'.$info_bank['bank_balance'].'</div>
                <div class="widget-title">'.$info_bank['bank_name'].'</div>
                <div class="widget-subtitle">'.$info_bank['account_number'].'</div>
            </div>      
           
        </div>                            
        <!-- END WIDGET MESSAGES -->
        
    </div>';
}


$content .= '</div></div>  ';

print $content ;



?>