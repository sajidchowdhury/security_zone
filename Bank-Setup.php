<?php 

if($_GET['related_id'] == 'New'){


$related_id = 'new_id';
$bank_name = '';
$brunch_name = '';
$account_number = '';
$account_name = '';
$button_text = 'Add++';
$description = '';
$status = '';
}else{

$DATA  = SETUP::BANK_SETUP($_GET['related_id']);

$related_id = $DATA['id'];
$bank_name = $DATA['bank_name'];
$brunch_name = $DATA['brunch_name'];
$account_number = $DATA['account_number'];
$account_name = $DATA['account_name'];
$description = $DATA['description'];
$button_text = 'Update';
$status = $DATA['status'];

?>
<script>
    window.onload = function() {
        calculate_batch();
};
</script>
<?php 
}

?><div class="row">


                        <div class="col-md-12">
                            
                            <form class="form-horizontal">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h3 class="panel-title"><strong>Setup</strong> Bank</h3>
                                  <input type="hidden" id="related_id" name="related_id" value="<?php print $related_id;?>">
                                </div>
                                
                                <div class="panel-body">                                                                        
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Bank Name </label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="bank_name" name = "bank_name" value="<?php print $bank_name;?>" class="form-control"/>
                                            </div>                                            
                                         
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Branch Name  </label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="brunch_name" name = "brunch_name"  value="<?php print $brunch_name;?>" class="form-control"/>
                                            </div>                                            
                                         
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Account Number </label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="account_number" name = "account_number" value="<?php print $account_number;?>"  class="form-control"/>
                                            </div>                                            
                                         
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Account Name </label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="account_name" name = "account_name" value="<?php print $account_name;?>" class="form-control"/>
                                            </div>                                            
                                         
                                        </div>
                                    </div>


                    
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Description</label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <textarea class="form-control" id="description" name = "description" rows="5"><?php print $description;?></textarea>
                                        </div>
                                    </div>
                                    
                                   
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Status</label>
                                        <div class="col-md-6 col-xs-12">                                                                                            
                                            <select class="form-control select" id="status" name = "status">
                                                <option <?php if($status == 'Active'){ ?> selected="selected" <?php }else{ } ?> value="Active">Active</option>
                                                <option <?php if($status == 'Deactive'){ ?> selected="selected" <?php }else{ } ?> value="Deactive">Deactive</option>
                                               
                                            </select>
                                        </div>
                                    </div>
                               
                                  

                                </div>
                                <div class="panel-footer">
                                 <input type="button" class="btn btn-info pull-right" value="Save Bank" id="create_bank">
                                </div>
                            </div>
                            </form>
                            
                        </div>
                    </div>         