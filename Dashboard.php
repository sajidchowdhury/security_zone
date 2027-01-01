<?php
$balance_info = FIND::CASH_VIEW('TODAY','','');
$receivepayment_info = FIND::RECEIVE_PAYMENT('TODAY','','');
$income_transection_info = FIND::INCOME_TRANSECTION_DONUT('TODAY','','');
$expense_transection_info = FIND::EXPENSE_TRANSECTION_DONUT('TODAY','','');

// Real numbers for the summary widgets (read-only; replaces the template's
// hard-coded placeholders "48 New messages" / "375 Registered users").
$sz_today_sales = 0;
$sz_today_purchase = 0;
$sz_customer_count = 0;
$sz_product_count = 0;
try {
    $sz_today_sales = DB::conn()->query("SELECT COUNT(*) FROM `sales_invoice` WHERE `status` = 'Done' AND `invoice_date` = CURDATE()")->fetchColumn();
    $sz_today_purchase = DB::conn()->query("SELECT COUNT(*) FROM `purchase` WHERE `status` = 'Done' AND `invoice_date` = CURDATE()")->fetchColumn();
    $sz_customer_count = DB::conn()->query("SELECT COUNT(*) FROM `setup_customer` WHERE `status` = 'Done'")->fetchColumn();
    $sz_product_count = DB::conn()->query("SELECT COUNT(*) FROM `setup_product` WHERE `status` = 'Done'")->fetchColumn();
} catch (Throwable $e) { /* keep zero values rather than breaking the dashboard */ }

?>
  <!-- PAGE CONTENT WRAPPER -->
  <div class="page-content-wrap" style="padding-top:30px">
                    
  <div class="row">
                        <div class="col-md-12">

                        <div class="panel-body">
<a class="label label-default" onclick="DatewiseDashbord('TODAY');" style="background-color:danger">TODAY</a>                                    
<a class="label label-default" onclick="DatewiseDashbord('LAST-WEEK');" style="background-color:#28B463">FROM LAST WEEK</a>
<a class="label label-default" onclick="DatewiseDashbord('LAST-MONTH');" style="background-color:Salmon">FROM LAST MONTH</a>
<a class="label label-default" onclick="DatewiseDashbord('LAST-YEAR');" style="background-color:green">FROM LAST YEAR</a>


                                </div>                    
</div></div>
                    <!-- START WIDGETS -->                    
                    <div class="row">
                        <div class="col-md-3">
                            
                            <!-- START WIDGET SLIDER -->
                            <div class="widget widget-default widget-carousel">
                                <div class="owl-carousel" id="owl-example">
                                    <div>                                    
                                        <div class="widget-title">CASH</div>                                                                        
                                        <div class="widget-subtitle" id="t4">T O D A Y</div>
                                        <div class="widget-int" id="cb1"><?php print $balance_info['cash_balance'];?></div>
                                    </div>
                                    <div>                                    
                                        <div class="widget-title">BANK</div>
                                        <div class="widget-subtitle"  id="t5">T O D A Y</div>
                                        <div class="widget-int" id="bb1"><?php print $balance_info['bank_balance'];?></div>
                                    </div>
                                    <div>                                    
                                        <div class="widget-title">MOBILE</div>
                                        <div class="widget-subtitle"  id="t6">T O D A Y</div>
                                        <div class="widget-int" id="mb1"><?php print $balance_info['mobile_balance'];?></div>
                                    </div>
                                </div>                            
                                                        
                            </div>         
                            <!-- END WIDGET SLIDER -->
                            
                        </div>
                        <div class="col-md-3">

                            <!-- START WIDGET SALES TODAY -->
                            <div class="widget widget-default widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-shopping-cart"></span>
                                </div>
                                <div class="widget-data">
                                    <div class="widget-int"><?php print (int)$sz_today_sales;?></div>
                                    <div class="widget-title">Sales today</div>
                                    <div class="widget-subtitle">Completed invoices</div>
                                </div>

                            </div>
                            <!-- END WIDGET SALES TODAY -->

                        </div>
                        <div class="col-md-3">

                            <!-- START WIDGET PURCHASES TODAY -->
                            <div class="widget widget-default widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-truck"></span>
                                </div>
                                <div class="widget-data">
                                    <div class="widget-int"><?php print (int)$sz_today_purchase;?></div>
                                    <div class="widget-title">Purchases today</div>
                                    <div class="widget-subtitle">Completed invoices</div>
                                </div>

                            </div>
                            <!-- END WIDGET PURCHASES TODAY -->

                        </div>
                        <div class="col-md-3">

                            <!-- START WIDGET CUSTOMERS -->
                            <div class="widget widget-default widget-item-icon" onclick="location.href='sales/Customer-Setup/New';">
                                <div class="widget-item-left">
                                    <span class="fa fa-users"></span>
                                </div>
                                <div class="widget-data">
                                    <div class="widget-int"><?php print (int)$sz_customer_count;?></div>
                                    <div class="widget-title">Customers</div>
                                    <div class="widget-subtitle">Registered customers</div>
                                </div>

                            </div>
                            <!-- END WIDGET CUSTOMERS -->

                        </div>
                    </div>
                    <!-- END WIDGETS -->                    
                    <div class="row">

<div class="col-md-6 form-horizontal">

<div class="form-group">

<label class="col-md-3 col-xs-12 control-label">Serial No</label>
<div class="col-md-4 col-xs-12">
   <input type="text"  class="form-control" value="" id="serial_no">
</div></div>


<div class="form-group">

<label class="col-md-3 col-xs-12 control-label"></label>
<div class="col-md-4 col-xs-12"><input type="button" onclick="find_warranty_details('Warranty Check');" class="btn btn-info block" value="SEARCH DETAILS" id="search_invoice" name="search_invoice" >
</div></div>




</div>

<div class="col-md-6">

<div class="panel panel-default">
            <div class="panel-body">
            <div class="table-responsive">
            <table class="table table-hover table-condensed table-striped table-bordered" style="white-space:nowrap;" >
<thead>
<tr>
<th>Sl</th> 
<th>Serial No</th> 
<th>Product Name</th> 
<th>Category</th> 
<th>Model</th> 
</tr>
</thead>
<tbody>
<?php 
$sl = 1;
$qry = DB::conn()->prepare("SELECT serial_no, COUNT(CASE WHEN stage = 'Receive From Customer' THEN 1 END)  as count1 ,COUNT(CASE WHEN stage = 'Return To Customer' THEN 1 END) as count2
FROM warrenty
WHERE stage IN ('Receive From Customer', 'Return To Customer', 'Previous History')
GROUP BY serial_no
HAVING 
    COUNT(CASE WHEN stage = 'Receive From Customer' THEN 1 END) > COUNT(CASE WHEN stage = 'Return To Customer' THEN 1 END)
    AND COUNT(CASE WHEN stage = 'Previous History' THEN 1 END) = 0;
");
$qry->execute();
$fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);

        foreach($fetch_list AS $fetch) {
            if($fetch['count2'] == 0 ){ 
                $product_info = SETUP::SETUP_PURCHASE_ITEM($fetch['serial_no']);

                ?>


<tr>
<td><?php print $sl++ ;?></td> 
<td><a onclick="getWarentyDetails('<?php print $fetch['serial_no'];?>');"><?php print $fetch['serial_no'] ;?></a></td> 
<td><?php print $product_info['product_name'] ;?></td> 
<td><?php print $product_info['category_name'] ;?></td> 
<td><?php print $product_info['model'] ;?></td> 
</tr>


          <?php  } ?>
        

        <?php } ?>

</tbody>
</table>
</div>
</div>

</div>
</div>

</div>

<div class="row">
    <div class="col-12 form-horizontal" id="invoice_load">

    
    </div>
   
</div> 



                    <div class="row">
                        <div class="col-md-4">
                            
                            
                            <!-- START VISITORS BLOCK -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                        <h3>R E C E I V E  | P A Y M E N T</h3>
                                        <span id="t1">T O D A Y</span>
                                    </div>
                                  
                                </div>
                                <div class="panel-body padding-0" id="c1">
                                    <div class="chart-holder" id="dashboard-donut-RECEIVEPAYMENT" style="height: 300px;"></div>
                                </div>
                            </div>
                            <!-- END VISITORS BLOCK -->
                                                    
                        </div>
                        <div class="col-md-4">
                            
                        <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                        <h3>Income Transection Donut</h3>
                                        <span id="t2">T O D A Y</span>
                                    </div>
                                  
                                </div>
                                <div class="panel-body padding-0">
                                <div id="chart-1" style="height: 300px;"><svg></svg></div>
                                </div>
                            </div>
                            <!-- END VISITORS BLOCK -->
                            
                        </div>

						<div class="col-md-4">
                     
                          <!-- START VISITORS BLOCK -->
                          <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                        <h3>Expense Transection Donut</h3>
                                        <span id="t3">T O D A Y</span>
                                    </div>
                                  
                                </div>
                                <div class="panel-body padding-0">
                                <div id="chart-2" style="height: 300px;"><svg></svg></div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    
</div>

    <!-- START SCRIPTS -->
        <!-- START PLUGINS -->
        <script type="text/javascript" src="js/plugins/jquery/jquery.min.js"></script>
        <script type="text/javascript" src="js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="js/plugins/bootstrap/bootstrap.min.js"></script>        
        <!-- END PLUGINS -->

        <!-- START THIS PAGE PLUGINS-->        
        <script type='text/javascript' src='js/plugins/icheck/icheck.min.js'></script>        
        <script type="text/javascript" src="js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script type="text/javascript" src="js/plugins/scrolltotop/scrolltopcontrol.js"></script>
        
        <script type="text/javascript" src="js/plugins/morris/raphael-min.js"></script>
        <script type="text/javascript" src="js/plugins/morris/morris.min.js"></script>       
        <script type="text/javascript" src="js/plugins/rickshaw/d3.v3.js"></script>
        <script type="text/javascript" src="js/plugins/rickshaw/rickshaw.min.js"></script>
        <script type='text/javascript' src='js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js'></script>
        <script type='text/javascript' src='js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js'></script>                
        <script type='text/javascript' src='js/plugins/bootstrap/bootstrap-datepicker.js'></script>                
        <script type="text/javascript" src="js/plugins/owl/owl.carousel.min.js"></script>                 
        
        <script type="text/javascript" src="js/plugins/moment.min.js"></script>
        <script type="text/javascript" src="js/plugins/daterangepicker/daterangepicker.js"></script>
        <!-- END THIS PAGE PLUGINS-->        

        <!-- START TEMPLATE -->
        
        
        <script type="text/javascript" src="js/plugins/nvd3/lib/d3.v3.js"></script>        
        <script type="text/javascript" src="js/plugins/nvd3/nv.d3.min.js"></script>
        <!-- END THIS PAGE PLUGINS-->        
      

        <script>
               

 /* Donut dashboard chart */
 Morris.Donut({
        element: 'dashboard-donut-RECEIVEPAYMENT',
        data: [
            {label: "RECEIVE", value: <?php print $receivepayment_info['cash_in'];?>},
            {label: "PAYMENT", value: <?php print $receivepayment_info['cash_out'];?>}
        ],
        colors: ['#33414E', '#1caf9a'],
        resize: true
    });
    /* END Donut dashboard chart */

    var nvd3Charts = function() {
	
    var myColors = ["#33414E","#8DCA35","#00BFDD","#FF702A","#DA3610",
                    "#80CDC2","#A6D969","#D9EF8B","#FFFF99","#F7EC37","#F46D43",
                    "#E08215","#D73026","#A12235","#8C510A","#14514B","#4D9220",
                    "#542688", "#4575B4", "#74ACD1", "#B8E1DE", "#FEE0B6","#FDB863",                                                
                    "#C51B7D","#DE77AE","#EDD3F2"];
    d3.scale.myColors = function() {
        return d3.scale.ordinal().range(myColors);
    };
    
var startChart1 = function() {
    //Regular pie chart example
    nv.addGraph(function() {
        var chart = nv.models.pieChart().x(function(d) {
            return d.label;
        }).y(function(d) {
            return d.value;
        }).showLabels(true).color(d3.scale.myColors().range());;

        d3.select("#chart-1 svg").datum(exampleData()).transition().duration(350).call(chart);

        return chart;
    });

    //Donut chart example
    nv.addGraph(function() {
        var chart = nv.models.pieChart().x(function(d) {
            return d.label;
        }).y(function(d) {
            return d.value;
        }).showLabels(true)//Display pie labels
        .labelThreshold(.05)//Configure the minimum slice size for labels to show up
        .labelType("percent")//Configure what type of data to show in the label. Can be "key", "value" or "percent"
        .donut(true)//Turn on Donut mode. Makes pie chart look tasty!
        .donutRatio(0.35)//Configure how big you want the donut hole size to be.
        .color(d3.scale.myColors().range());;

        d3.select("#chart-1 svg").datum(exampleData()).transition().duration(350).call(chart);

        return chart;
    });

    //Pie chart example data. Note how there is only a single array of key-value pairs.
    function exampleData() {
        return <?php print json_encode($income_transection_info['data']);?>;
    }

};


var startChart2 = function() {
    //Regular pie chart example
    nv.addGraph(function() {
        var chart = nv.models.pieChart().x(function(d) {
            return d.label;
        }).y(function(d) {
            return d.value;
        }).showLabels(true).color(d3.scale.myColors().range());;

        d3.select("#chart-2 svg").datum(exampleData()).transition().duration(350).call(chart);

        return chart;
    });

    //Donut chart example
    nv.addGraph(function() {
        var chart = nv.models.pieChart().x(function(d) {
            return d.label;
        }).y(function(d) {
            return d.value;
        }).showLabels(true)//Display pie labels
        .labelThreshold(.05)//Configure the minimum slice size for labels to show up
        .labelType("percent")//Configure what type of data to show in the label. Can be "key", "value" or "percent"
        .donut(true)//Turn on Donut mode. Makes pie chart look tasty!
        .donutRatio(0.35)//Configure how big you want the donut hole size to be.
        .color(d3.scale.myColors().range());;

        d3.select("#chart-2 svg").datum(exampleData()).transition().duration(350).call(chart);

        return chart;
    });

    //Pie chart example data. Note how there is only a single array of key-value pairs.
    function exampleData() {
        return <?php print json_encode($expense_transection_info['data']);?>;
    }

};

function stream_layers(n, m, o) {
    if (arguments.length < 3)
        o = 0;
    function bump(a) {
        var x = 1 / (.1 + Math.random()), y = 2 * Math.random() - .5, z = 10 / (.1 + Math.random());
        for (var i = 0; i < m; i++) {
            var w = (i / m - y) * z;
            a[i] += x * Math.exp(-w * w);
        }
    }

    return d3.range(n).map(function() {
        var a = [], i;
        for ( i = 0; i < m; i++)
            a[i] = o + o * Math.random();
        for ( i = 0; i < 5; i++)
            bump(a);
        return a.map(stream_index);
    });
}

function stream_index(d, i) {
    return {
        x : i,
        y : Math.max(0, d)
    };
}

return {		
    init : function() {
      
        startChart1();
        startChart2();
    }
};
}();

nvd3Charts.init();
    
    </script>