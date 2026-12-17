<?php 

if($_GET['related_id'] == 'New'){


$related_id = 'new_id';
$mobile_bank_name = '';
$mobile_number = '';
$button_text = 'Add++';
$description = '';
$status = '';
}else{

$DATA  = SETUP::BANK_MOBILE_BANKING($_GET['related_id']);

$related_id = $DATA['id'];
$mobile_bank_name = $DATA['mobile_bank_name'];
$mobile_number = $DATA['mobile_number'];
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
                                    <h3 class="panel-title"><strong>Mobile Banking Setup</strong></h3>
                                  <input type="hidden" id="related_id" name="related_id" value="<?php print $related_id;?>">
                                </div>
                                
                                <div class="panel-body">                                                                        
                                    
                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Name </label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="mobile_bank_name" name = "mobile_bank_name" value="<?php print $mobile_bank_name;?>" class="form-control"/>
                                            </div>                                            
                                         
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 col-xs-12 control-label">Mobile Number</label>
                                        <div class="col-md-6 col-xs-12">                                            
                                            <div class="input-group">
                                                <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                                <input type="text" id="mobile_number" name = "mobile_number"  value="<?php print $mobile_number;?>" class="form-control"/>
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
                                <input type="button" class="btn btn-info pull-right" value="Save Data" id="create_mobile_bank">

                                </div>
                            </div>
                            </form>
                            
                        </div>
                    </div>         