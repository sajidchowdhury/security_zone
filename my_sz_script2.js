var title_tag = $('#title_tag_text').val();
$('.title_name').html(title_tag); 	

function getNum(val) {
    var given_number = parseFloat(val).toFixed(2);
  if (isNaN(given_number)) {
  return 0.00;
  }
  return given_number;
  }
  
function generateSerial(){
    var timestamp = new Date().getUTCMilliseconds() 
    var timestamp2 = timestamp*10000;
    $('#serial_no').val(timestamp + timestamp2);
}



function sales_record_report(Details){
  var check_status =document.getElementById(Details).checked;

  var report_wise_code = $('#report_wise_code').val();

  if(check_status === false){
    reportType = 'Sales Record';
  }else{
    reportType = 'Sales Record With Details';
  }

  generateReport(reportType,report_wise_code)



}







function STOCK_DATA(){

  document.getElementById("laod_stock_report").innerHTML = '';
  var report_type = $('#report_type').val();
  var section = $('#section').val();

    action = 'Stock Report';

  
  if(report_type == 'FG-Category'){
    var FILED = $('#category_id').val();

  }else if(report_type == 'FG-Model'){
      var FILED = $('#model_id').val();

  }else if (report_type == 'Finished-Goods'){
    var FILED = $('#product_id').val();


  }else if (report_type == 'Supplier-Wise'){
    var FILED = $('#supplier_id').val();

  }else{
    var FILED = '';
  }


  $("#laoding").show();

  jQuery.ajax({
    
    url: 'generate_report.php',
    data: {
      report_type: report_type,
      EXTRAFILED: FILED,
      action: action,
    },
    type: "GET",
    
    success:function(result){  
             document.getElementById("laod_stock_report").innerHTML = result;

      $("#laoding").hide();
      $('#MSalary').DataTable();

  
    }

  });
}



function SearchLedgerData(){

  var report_type = $('#report_type').val();

  if(report_type == 'Account-Summary' ){
    EXTRAFILED = 'empty_filed';
    generateReport(report_type,EXTRAFILED)

  }else{

    var ac_head_id = $('#ac_head_id').val();
    if(ac_head_id == '' ){
      
      EXTRAFILED  = 'ladger_id';
      generateReport('Account-Summary',EXTRAFILED);

    }else{
 
  document.getElementById("search_data").disabled = true;   
  var ladger_id = $('#ladger_id').val();         
  var date_from = $('#date_from').val();
  var date_to = $('#date_to').val();
  var spinner = "<div class='col-md-4'></div><div class='col-md-4'><img src='report.gif'  style='height:350px;' alt='loading...' /></div><div class='col-md-4'></div>";
  $('#laod_report').html(spinner); 	
  $.ajax({
    url: "generate_report.php",
    type: "GET",
    data: {
          action: 'Account-Statement',
          date_from: date_from,
          date_to: date_to,
          ac_head_id: ac_head_id,
          ladger_id: ladger_id

    },
    cache: false,
    success: function(html){
     document.getElementById("laod_report").innerHTML = html;
     document.getElementById("search_data").disabled = false;            
  }
  });




    }
  
  }

}


function ledgerStatemntReport(Type){
  
  if(Type == 'Account-Summary' ){
    
    $('#level-name2' ).html(''); 	
    $('#level-data2'  ).html(''); 	
    $('#level-name' ).html(''); 	
    $('#level-data'  ).html(''); 	

  }else{
    
    Change_Type('report_type','level-name','level-data');

  }

}

function getLedgerWiseAc(value){

  $.ajax({
    url: "search_by_type.php",
    type: "POST",
    data: {
      SEARCH_BY: 'Account-Head',
      ladger_id: value
    },
    cache: false,
    dataType: 'json',
    success: function(dataResult){

      $('#level-name2' ).html(dataResult.level); 	
      $('#level-data2'  ).html(dataResult.value); 	
      $('select').selectpicker();

    }
  });


}


function purchase_return_record_report(){
  var report_wise_code = $('#report_wise_code').val();
  reportType = 'Purchase Return Record';
  generateReport(reportType,report_wise_code)
}



function purchase_record_report(Details){
  var check_status =document.getElementById(Details).checked;
  var report_wise_code = $('#report_wise_code').val();
    if(check_status === false){
      reportType = 'Purchase Record';
    }else{
      reportType = 'Purchase Record With Details';
    }
  generateReport(reportType,report_wise_code)
}


function purchase_return_report(Details){

  var check_status =document.getElementById(Details).checked;

  var report_wise_code = $('#report_wise_code').val();
  var related_id = $('#'+report_wise_code).val();

  if(report_wise_code == undefined){
  alert('Please select report type');
  return false ; 
  }

    if(related_id == ''){
  alert('Please select supplier');
  return false ; 
  }



if(check_status === false){
reportType = 'Purchase Return Report';
}else{
reportType = 'Purchase Return Report With Details';
}
  generateReport(reportType,report_wise_code)



}





function generateReport(REPORTNAME,EXTRAFILED){

  document.getElementById("search_data").disabled = true;            
  var date_from = $('#date_from').val();
  var date_to = $('#date_to').val();
  var report_type = $('#report_type').val();
  var EXTRAFILED = $('#'+ EXTRAFILED).val();

  var spinner = "<div class='col-md-4'></div><div class='col-md-4'><img src='report.gif'  style='height:350px;' alt='loading...' /></div><div class='col-md-4'></div>";
  $('#laod_report').html(spinner); 	
  $.ajax({
    url: "generate_report.php",
    type: "GET",
    data: {
        action: REPORTNAME,
      date_from: date_from,
      date_to: date_to,
      report_type:report_type,
      EXTRAFILED: EXTRAFILED
    },
    cache: false,
    success: function(html){
     document.getElementById("laod_report").innerHTML = html;
     document.getElementById("search_data").disabled = false;     
     $('select').selectpicker();
     $('#MSalary').DataTable();

       
  }
  });




}


function Change_Type(TYPE,LEVELDIV,VALUEDIV){

  var search_type = $('#' + TYPE ).val();

  $.ajax({
    url: "search_by_type.php",
    type: "POST",
    data: {
      SEARCH_BY: search_type
    },
    cache: false,
    dataType: 'json',
    success: function(dataResult){

      $('#' + LEVELDIV ).html(dataResult.level); 	
      $('#' + VALUEDIV ).html(dataResult.value); 	
      $('select').selectpicker();

    }
  });


}
function update_return_fg_local_purches(){

    var total_item = $('#total_item').val();
    var supplier_id = $('#supplier_id').val();

    var id = $('#id').val();
  
    var return_now = $("[name^='return_now']").map(function() { return $(this).val() }).get();
    var product_id = $("[name^='product_id']").map(function() { return $(this).val() }).get();
    
    var serial_no = $("[name^='serial_no']").map(function() { return $(this).val() }).get();
    var purches_price = $("[name^='purches_price']").map(function() { return $(this).val() }).get();


    if (total_item ==  0) {
    alert("No Item Added");
    return false;
    }
    for (var no = 1; no <= total_item; no++) {
     


      if ($.trim($('#return_now' + no).val()).length == 0) {
        alert("Return QTY is 0");
        $('#return_now' + no).focus();
        return false;
      }
  
      if(  Number($.trim($('#return_now' + no).val()))  >  Number($.trim($('#actual_quantity' + no).val()))  ) {
        alert("Return Qty can not more then Ordr Qty");
        $('#return_now' + no).focus();
        return false;
    }
  
  
  }
  
  $('#action_bar').html('Working on it..... '); 	
  
  $.ajax({
    url: "form_action.php",
    type: "POST",
    data: {
      total_item: total_item,
      return_now: return_now,
      action: 'update_return_fg_local_purches',
      product_id: product_id,
      supplier_id: supplier_id,
      id: id,
      serial_no: serial_no,
      purches_price:purches_price
  
    },
    cache: false,
    success: function(dataResult){
  
    alert(dataResult);     
    location.reload();
    
    }
  });
  
  }
  


  function savesupplierReturnSameProduct(){

    var mess = document.getElementById("mess1").innerText;
    var note  = $('#note1').val();
    var stage  = $('#stage_name').val();
    var serial_no = $('#serial_no').val();
    var serial_no_new = '';
    var receive_type = '';

    $.ajax({
      type: "POST",
      url: 'function_tem.php',
      data:{
        action:'save_warrenty_mess',
        note: note,
        mess: mess,
        serial_no: serial_no,
        stage: stage,
        receive_type: receive_type,
        serial_no_new: serial_no_new
  
       
       },
      success:function(html) {
  
  alert(html);
  find_warranty_details('Warranty Check');
  
  }
    
    });
  
  
  }
  

function savesupplierReturnNewProduct(){


    var mess = document.getElementById("mess2").innerText;
    var note  = $('#note2').val();
    var stage  = $('#stage_name').val();
    var serial_no = $('#serial_no').val();
    var serial_no_new = $('#serial_no_new').val();

    var receive_type = $('#receive_type2').val();
    
  
    if (serial_no_new == '') {
      alert("Serial no cant empty");
      $('#serial_no_new').focus();
      return false;
  }
  
  
  
  
    $.ajax({
      type: "POST",
      url: 'function_tem.php',
      data:{
        action:'save_warrenty_mess_with_new_serial',
        note: note,
        mess: mess,
        serial_no: serial_no,
        stage: stage,
        receive_type: receive_type,
        serial_no_new: serial_no_new
  
       
       },
      success:function(html) {
  
  alert(html);
  find_warranty_details('Warranty Check');

  }
    
    });
  
  


}

  function savewarrentymess (){


    var note  = $('#note').val();
    var mess  = $('#mess').val();
    var stage  = $('#stage_name').val();
    var receive_type = '';
    var serial_no_new = '';
  
    
  var serial_no = $('#serial_no').val();
    $.ajax({
      type: "POST",
      url: 'function_tem.php',
      data:{
        action:'save_warrenty_mess',
        note: note,
        mess: mess,
        serial_no: serial_no,
        stage: stage,
        receive_type: receive_type,
        serial_no_new: serial_no_new
  
       
       },
      success:function(html) {
  
  alert(html);
  find_warranty_details('Warranty Check');
  
  }
    
    });
  
  
  
  }


     

  function getWarentyDetails(serial_no){

    $('#serial_no').val(serial_no);
    find_warranty_details();

  }



  function find_warranty_details(){

    var serial_no = $('#serial_no').val();
    
    if(serial_no === '' ){ document.getElementById('invoice_load').innerHTML = ''; alert('Plsease write serial no'); return false;   }
    
  
    $.ajax({
      url: "function_tem.php",
      type: "POST",
      data: {
        serial_no: serial_no,
        action: 'find_warrenty_details'
      },
      cache: false,
      dataType: 'json',
      success: function(dataResult){
        document.getElementById('invoice_load').innerHTML = dataResult.content;
        
      }
  
    });
  
  
  }


function find_purchase_invoice_by_no(){

    var INVOICENO = $('#invoice_no').val();
  
    if(INVOICENO === '' ){ alert('Plsease write invoice no'); return false; }
    
    $.ajax({
      url: "function_tem.php",
      type: "POST",
      data: {
        INVOICENO: INVOICENO,
        action: 'find_purchase_invoice_by_no'
      },
      cache: false,
      dataType: 'json',
      success: function(dataResult){
        document.getElementById('invoice_load').innerHTML = dataResult.content;
        
      }
  
    });
  
  
  }

  function modal_wihout_refresh(page_name,get_related_id,section) {

    var related_id = $('#'+get_related_id).val();

    if(related_id == '' ){ alert('can not find data for empty data'); return false;}

    $('#exampleModalCenter').modal('show')
    document.getElementById('#exampleModalCenter')
    $('#exampleModalCenter .modal-title').html(section)

    var modal = $(this);        

       $.ajax({
    type: "GET",
    url: page_name+".php",
    
    data: {
      related_id: related_id,
      section: section
    },
    cache: false,
    success: function(data) {
        console.log(data);
        document.getElementById('dash22').innerHTML = data;

        $('select').selectpicker();
    },
    error: function(err) {
        console.log(err);
    }

});
}


function delete_cart_row(REFRESH,TABLENAME,ID,PAGE_REFRESH = 'No'){

  var x = window.confirm("Are you sure to delete this data?");
if(x){
 $.ajax({
   url: "function_tem.php",
   type: "POST",
   data: {
     TABLENAME: TABLENAME,
     ID: ID,
     action: 'delete_table_row'
   },
   cache: false,
   success: function(dataResult){
  
     if(PAGE_REFRESH == 'Yes'){
       window.location.replace(REFRESH);
     }else if(PAGE_REFRESH == 'No'){
       $("#refresh_cart").load(REFRESH+'.php?related_id=New');            
     }else{
       PAGE_REFRESH ;  
     }
  

     document.getElementById('mess_box').innerHTML = '<strong style="color:red"> ' + dataResult + '</strong>';

        setTimeout(function(){
   document.getElementById('mess_box').innerHTML = '';
 }, 2000);


 
   }

 });
}

}







function addNewCustomerField(){

    var add_new_customer = $('#add_new_customer').val();

           if(add_new_customer == '+'){

            document.getElementById("customer_id").disabled = true;  
            document.getElementById('customerdiv').innerHTML   = '<input type="button" id="add_new_customer" onclick="addNewCustomerField();" class="btn btn-info" value="-">';
            document.getElementById('c1').style.display   = 'contents';

           }else{
            document.getElementById("customer_id").disabled = false;  
            document.getElementById('customerdiv').innerHTML   = '<input type="button" id="add_new_customer" onclick="addNewCustomerField();" class="btn btn-danger" value="+">';
            document.getElementById('c1').style.display   = 'none';


           }

}



function searchData(value){

    if(value == '' ){
        document.getElementById('search-listing').innerHTML = '';
    }else{
        $.ajax({
            url: "function_tem.php", 
            type: "POST",
            data: {
                value: value,
                  action: 'search_serial_wise'
            },
            cache: false,
            success: function(dataResult){
            
                document.getElementById('search-listing').innerHTML = dataResult
        
            }
            });
    }
   



}





$('body').on('keydown', '#search_serial_no', function(e) {
    if (e.which == 9) {
        e.preventDefault();
        add_cart_sale();
    }
});



function LedgerWiseData(type,ledger_id){

      
  $.ajax({
    url: "function_tem.php", 
    type: "POST",
    data: {
        ledger_id: ledger_id,
        type: type,
          action: 'ledger_wise_accounts'
    },
    cache: false,
    success: function(dataResult){
    
        document.getElementById('load_subhead').innerHTML = dataResult
        $('select').selectpicker();

    }
    });




}


function newLadgerHead(TYPE){

if(TYPE == 'YES' ){
    document.getElementById("parent_id").disabled = true;  
    document.getElementById('new_ladger_div').style.display = 'block';
    document.getElementById('section_head').style.display = 'none';
    document.getElementById('cHbutton').innerHTML = '<a onclick="newLadgerHead(\'NO\');" target="_blink" class="btn btn-danger" > <span class="fa fa-minus"> </span></a>';

}else{
    document.getElementById("parent_id").disabled = false; 
    document.getElementById('new_ladger_div').style.display = 'none';
    document.getElementById('section_head').style.display = 'block';
    document.getElementById('cHbutton').innerHTML = '<a onclick="newLadgerHead(\'YES\');" target="_blink" class="btn btn-danger" > <span class="fa fa-plus-circle"> </span></a>';

}


}




$('#create_ac_head').on('click', function() {


    var related_id = $('#related_id').val();
    var description = $('#description').val();
    var status = $('#status').val();


    if($('#parent_id').is(':disabled')){

        var parent_id = 'New_Parent';
        var ladger_head = $('#new_ladger_head').val();
        var account_head = '';
        var account_type = 'All';

        if (ladger_head ==  '') {alert("New Ladger Empty"); $('#ladger_head').focus(); return false; }

    }else{
        var parent_id = $('#parent_id').val();
        var ladger_head = '';
        var account_head = $('#account_head').val();
        var account_type = $('#account_type').val();

        if (parent_id ==  '') {alert("Ledger Head Empty"); $('#parent_id').focus(); return false; }
        if (account_head ==  '') {alert("AC Head is Empty"); $('#account_head').focus(); return false; }

    }

    
  
  $.ajax({
  url: "form_action.php", 
  type: "POST",
  data: {
        related_id: related_id,
        account_head: account_head,
        account_type: account_type,
        action: 'save_ac_head',
        description: description,
        status: status,
        ladger_head: ladger_head,
        parent_id:parent_id
  },
  cache: false,
  success: function(dataResult){
  
  alert(dataResult);
  location.reload();
  
  
  }
  });
  
    });
  
    function expense_transection(){
  
        var related_id = $('#related_id').val();
        var transection_to = $('#transection_to').val();
        var ledger_id = $('#ledger_id').val();
        var transection_head_id = $('#transection_head_id').val();
        var receive_now = getNum($('#amount').val());
        var transection_by = $('#transection_by').val();
        var transection_by_id = $('#transection_by_id').val();
        var transection_to_id = $('#transection_to_id').val();
        var note = $('#note').val();
        var code = $('#code').val();
        var data_inserted_from = $('#data_inserted_from').val();
      
       
      
        if (transection_to ==  '') {alert("Select Transection To"); $('#transection_to').focus(); return false; }
        if (transection_to_id ==  '') {alert("Select Transection To"); $('#transection_to_id').focus(); return false; }
        if (transection_head_id ==  '') {alert("Select Head"); $('#transection_head_id').focus(); return false; }
        if (transection_by ==  '') {alert("Select Transection BY"); $('#transection_by').focus(); return false; }
      
        if (amount ==  '') {alert("Amount is empty"); $('#amount').focus(); return false; }
        if (amount < 0) {alert("Amount can not nagative"); $('#amount').focus(); return false; }
      
        $.ajax({
          url: "form_action.php", 
          type: "POST",
          data: {
                related_id: related_id,
                transection_head_id: transection_head_id,
                receive_now: receive_now,
                transection_by: transection_by,
                transection_by_id: transection_by_id,
                ledger_id: ledger_id,
                transection_to: transection_to,
                transection_to_id: transection_to_id,
                note: note,
                action: 'save_expense_transection',
                code: code,
                data_inserted_from: data_inserted_from
          },
          cache: false,
          success: function(dataResult){
          
          alert(dataResult);
          location.reload();
          
          
          }
          });
      
      
      }
      
  
function transection_by_details(TYPE){


    transection_by_id = $('#get_transection_by_id').val();

    if(TYPE == ''){
      document.getElementById('transection_by_data').innerHTML = '';
    }else{
  
      $.ajax({
        url: "function_tem.php", 
        type: "POST",
        data: {
                TYPE: TYPE,
                action: 'find_transection_by_details',
                transection_by_id: transection_by_id

        },
        cache: false,
        dataType: 'json',
        success: function(dataResult){
    
          document.getElementById('transection_by_data').innerHTML = dataResult.content;

          $('select').selectpicker();
        }
      });
    }
  
  }



$('#create_bank').on('click', function() {

    var related_id = $('#related_id').val();
    var bank_name = $('#bank_name').val();
    var brunch_name = $('#brunch_name').val();
    var account_number = $('#account_number').val();
    var account_name = $('#account_name').val();
    var description = $('#description').val();
    var status = $('#status').val();


      if (bank_name ==  '') {alert("Bank Name is Empty"); $('#bank_name').focus(); return false; }
      if (brunch_name ==  '') {alert("Brunch Name Empty"); $('#brunch_name').focus(); return false; }
      if (account_number ==  '') {alert("A/c Number Empty"); $('#account_number').focus(); return false; }

      if (account_name ==  '') {alert("A/C Name empty"); $('#account_name').focus(); return false; }
    

$.ajax({
url: "form_action.php", 
type: "POST",
data: {
        related_id: related_id,
        bank_name: bank_name,
        brunch_name: brunch_name,
        action: 'save_bank',
        account_number: account_number,
        account_name: account_name,
        description: description,
        status: status
},
cache: false,
success: function(dataResult){

  alert(dataResult);
location.reload();


}
});




    });


    
  $('#create_mobile_bank').on('click', function() {

    var related_id = $('#related_id').val();
    var mobile_bank_name = $('#mobile_bank_name').val();
    var mobile_number = $('#mobile_number').val();
    var description = $('#description').val();
    var status = $('#status').val();


      if (mobile_bank_name ==  '') {alert("Bank Name is Empty"); $('#mobile_bank_name').focus(); return false; }
      if (mobile_number ==  '') {alert("Number Empty"); $('#mobile_number').focus(); return false; }


$.ajax({
url: "form_action.php", 
type: "POST",
data: {
        related_id: related_id,
        mobile_bank_name: mobile_bank_name,
        action: 'save_mobile_bank',
        description: description,
        mobile_number: mobile_number,
        status: status
},
cache: false,
success: function(dataResult){

  alert(dataResult);
location.reload();


}
});




    });


function putonsearchbar(plccement){
    var get_serial_or_model = $('#'+plccement).val();

    document.getElementById('search_serial_no').value = get_serial_or_model;
    getserialDetails('All Field');
}




function add_cart_sale(){

    var related_id = $('#related_sales_id').val();
    var related_sales_item_id = $('#related_sales_item_id').val();

    var search_serial_no = $('#search_serial_no').val();
    var quantity = getNum($('#quantity').val());
    var sales_price = getNum($('#sales_price').val());
    var stock_in_pcs = getNum($('#stock_in_pcs').val());
    var warrenty = $('#warrenty').val();
    var product_id = $('#product_id').val();

    
    if(search_serial_no == '' ){ alert('serial no cant empty'); return false;  }
    if(quantity == 0.00  ){alert('quantity cant zero'); return false; }
    if(sales_price == 0.00  ){alert('sales price cant zero'); return false; }
    if(+quantity >  +stock_in_pcs  ){alert('Not in stock'); return false; }
    $("#add_cart_sale").attr("disabled", "disabled");

    $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          search_serial_no: search_serial_no,
          related_id: related_id,
          related_sales_item_id:related_sales_item_id,
          sales_price: sales_price,
          quantity: quantity,
          warrenty: warrenty,
          product_id:product_id,
          action: 'add_cart_sales_invocie'
        },
        cache: false,
        success: function(dataResult){

          
            $("#refresh_cart").load('cart_sales_entry.php?related_id=' + related_id);
          document.getElementById('mess_box').innerHTML = '<strong style="color:green"> ' + dataResult + '</strong>';

          setTimeout(function(){
            document.getElementById('mess_box').innerHTML = '';
         }, 1000);

         
         setTimeout(function (){
            var cart_sub_total = $('#cart_sub_total').val();
            $('#sub_total').val(cart_sub_total);
            $("#add_cart_sale").removeAttr("disabled");
            $("#search_serial_no").removeAttr("disabled");

            calculation_of_three_number('sub_total','total_transport_cost','total_vat_cost','invoice_total');
            calculation_of_two_number('DIFFREANCE','invoice_total','discount','invoice_payable');
            calculation_of_two_number('SUMATION','invoice_payable','amount_due','Total_due');
          }, 1000); 

           $('#related_sales_item_id').val('New');
           $('#stock_in_pcs').val(0.00);
           $('#sales_price').val(0.00);
           $('#show_purchase_price').val(0.00);
           $('#get_purchase_price').val(0.00);
           $('#search_serial_no').val('');

        }

      });

}


function getserialDetails(FIELD){

    var search_serial_no = $('#search_serial_no').val();
    xhr = $.ajax({
        url: 'function_tem.php',
        type: 'post',
        data: {
            search_serial_no: search_serial_no,
            action: 'SEARCH_SERIAL'
          },
        dataType: 'json',
        success: function(json) {

          if(FIELD == 'EDIT_SALE' ){
            $('#get_purchase_price').val(json.purchase_price);
            $('#stock_in_pcs').val(json.stock);
            $('#product_id').val(json.product_id);
          }else{
            $('#search_serial_no').val(json.search_data);
            $('#search-listing').html(json.mess);
            $('#get_purchase_price').val(json.purchase_price);
            $('#sales_price').val(json.sales_price);
            $('#each_item_total').val(json.sales_price*1);
            $('#stock_in_pcs').val(json.stock);
            $('#product_id').val(json.product_id);
            $("#warrenty").val(json.warranty).change(); 
          }
           

        },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
        }
    });

}

$('#search_serial_no').on('keypress',function(e){

    if(e.which == 13) {
        getserialDetails('All Field');
    }
})

function showPurchasePrice(){
    var get_purchase_price = $('#get_purchase_price').val();
    var checkBox = document.getElementById("checkValue");

      if(checkBox.checked == true){
        document.getElementById('show_purchase_price').value = get_purchase_price;
      }else{
        document.getElementById('show_purchase_price').value = '********';
      }
    
  }



$('#modal_large').on('show.bs.modal', function(event) {

    var button = $(event.relatedTarget) // Button that triggered the modal
    var section = button.data('whatever1') // Extract info from data-* attributes
    var page_name = button.data('whatever2') // Extract info from data-* attributes
    var related_id = button.data('whatever3') // Extract info from data-* attributes
    $('#modal_large .modal-title').html(section)
  
    var modal = $(this);
    $.ajax({
        type: "GET",
        url: page_name+".php",
        
        data: {
          related_id: related_id,
          section: section
        },
        cache: false,
        success: function(data) {
            console.log(data);
            modal.find('.dash').html(data);
            $('select').selectpicker();
        },
        error: function(err) {
            console.log(err);
        }
  
    });
  });

function DatewiseDashbord(LIMIT){
  document.getElementById('dashboard-donut-RECEIVEPAYMENT').innerHTML = '';
  document.getElementById('t1').innerHTML = LIMIT;
  document.getElementById('t2').innerHTML = LIMIT;
  document.getElementById('t3').innerHTML = LIMIT;
  document.getElementById('t4').innerHTML = LIMIT;
  document.getElementById('t5').innerHTML = LIMIT;
  document.getElementById('t6').innerHTML = LIMIT;

  $.ajax({
    url: "function_tem.php",
    type: "POST",
    data: {
      LIMIT: LIMIT,
      action: 'dash_bord_data'
    },
    dataType: 'json',
    cache: false,
    success: function(dataResult){

      document.getElementById('cb1').innerHTML = dataResult.cash_balance;
      document.getElementById('bb1').innerHTML = dataResult.bank_balance;
      document.getElementById('mb1').innerHTML = dataResult.mobile_balance;


      Morris.Donut({
        element: 'dashboard-donut-RECEIVEPAYMENT',
        data: [
            {label: "RECEIVE", value: dataResult.receivepayment_cash_in },
            {label: "PAYMENT", value: dataResult.receivepayment_cash_out }
        ],
        colors: ['#33414E', '#1caf9a'],
        resize: true
    });


    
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
          return dataResult.income_transection;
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
        return dataResult.expense_transection;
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

    }
  });



}


  function fatch_customer_info(customer_id){

    $.ajax({
      url: "function_tem.php",
      type: "POST",
      data: {
        customer_id: customer_id,
        action: 'get_customer_info'
      },
      dataType: 'json',
      cache: false,
      success: function(dataResult){


        document.getElementById('mobile').value = dataResult.mobile ;
        document.getElementById('address').value = dataResult.address ;
        document.getElementById('amount_due').value = dataResult.customer_due ;
        
        setTimeout(function (){
        calculation_of_two_number('SUMATION','invoice_payable','amount_due','Total_due');
        }, 1000); 


      }
    });

   // findTransectionDue(customer_id,'Customer');

}


 function CustomerTransaction(){
  
   
      var related_id = $('#related_id').val();
      var transection_head_id = $('#transection_head_id').val();
      var receive = getNum($('#receive').val());
      var discount = getNum($('#discount').val());

      var transection_by = $('#transection_by').val();
      var transection_by_id = $('#transection_by_id').val();
      var transection_to_id = $('#transection_to_id').val();
      var transection_to = $('#transection_to').val();
      var ledger_id = $('#ledger_id').val();
      var note = $('#note').val();
      var code = $('#code').val();
  
  
      if (transection_to_id ==  '') {alert("Select Transection To"); $('#transection_to_id').focus(); return false; }
      if (transection_head_id ==  '') {alert("Select Head"); $('#transection_head_id').focus(); return false; }
      if (transection_by ==  '') {alert("Select Transection BY"); $('#transection_by').focus(); return false; }
  
   
  
      $.ajax({
        url: "form_action.php", 
        type: "POST",
        data: {
              related_id: related_id,
              transection_head_id: transection_head_id,
              discount: discount,
              receive: receive,
              transection_by: transection_by,
              transection_by_id: transection_by_id,
              transection_to: transection_to,
              ledger_id: ledger_id,
              transection_to_id: transection_to_id,
              note: note,
              action: 'save_customer_transection',
              code: code
            
            
            },
        cache: false,
        success: function(dataResult){
        
        alert(dataResult);
        location.reload();
        
        
        }
        });
  
  
  
  
    }
  

  
    function income_transection(){
  
   
      var related_id = $('#related_id').val();
      var tr_type = $('#tr_type').val();
      var transection_head_id = $('#transection_head_id').val();
      var receive_now = getNum($('#amount').val());
      var transection_by = $('#transection_by').val();
      var transection_by_id = $('#transection_by_id').val();
      var transection_to_id = $('#transection_to_id').val();
      var transection_to = $('#transection_to').val();
      var ledger_id = $('#ledger_id').val();
      var note = $('#note').val();
      var code = $('#code').val();
  
  
      if (transection_to_id ==  '') {alert("Select Transection To"); $('#transection_to_id').focus(); return false; }
      if (transection_head_id ==  '') {alert("Select Head"); $('#transection_head_id').focus(); return false; }
      if (transection_by ==  '') {alert("Select Transection BY"); $('#transection_by').focus(); return false; }
  
      if (amount ==  '') {alert("Amount is empty"); $('#amount').focus(); return false; }
      if (amount < 0) {alert("Amount can not nagative"); $('#amount').focus(); return false; }
  
      $.ajax({
        url: "form_action.php", 
        type: "POST",
        data: {
              related_id: related_id,
              tr_type: tr_type,
              transection_head_id: transection_head_id,
              receive_now: receive_now,
              transection_by: transection_by,
              transection_by_id: transection_by_id,
              transection_to: transection_to,
              ledger_id: ledger_id,
              transection_to_id: transection_to_id,
              note: note,
              action: 'save_income_transection',
              code: code
            
            
            },
        cache: false,
        success: function(dataResult){
        
        alert(dataResult);
        location.reload();
        
        
        }
        });
  
  
  
  
    }
  
  


  
$('#final_local_purches').on('click', function() {

    var count_cart = $('#count_cart').val();
    var supplier_id = $('#supplier_id').val(); 
    var invoice_date = $('#invoice_date').val(); 
    var related_id = $('#related_id').val(); 

    var supplier_bill_no = $('#supplier_bill_no').val(); 
    var total_transport_cost = getNum($('#total_transport_cost').val());
    var total_vat_cost = getNum($('#total_vat_cost').val());
    var pay_supplier = getNum($('#pay_supplier_now').val());

  
    if(supplier_id == '' ){ alert('Select a Supplier'); return false ; }else{}
    if(count_cart == 0  ){ alert('No Item Added'); return false ; }else{}
    if(supplier_bill_no == '' ){ alert('Bill no is empty'); return false ; }else{}

       $("#final_local_purches").attr("disabled", "disabled");
       $("#add_local_purches").attr("disabled", "disabled");


        $.ajax({
          url: "form_action.php",
          type: "POST",
          data: {
            action: 'final_local_purches',
            supplier_id: supplier_id,
            related_id: related_id,
            supplier_bill_no: supplier_bill_no,
            total_vat_cost: total_vat_cost,
            pay_supplier: pay_supplier,
            total_transport_cost: total_transport_cost,
            invoice_date: invoice_date
            
          },
          dataType: 'json',
          cache: false,
          success: function(dataResult){

             alert(dataResult.mess);
             $("#final_local_purches").removeAttr("disabled");
             $("#add_local_purches").removeAttr("disabled");                    
            window.open("purchase_invoice_copy.php?id=" +dataResult.last_id );
            window.location.replace("sales/Local-Purchase/New");

             
          }
        });
   
    
 
    });

function updateCartData(){


  cart2 = [];

  var total_item = $('#count_cart').val();
  var sales_invoice_id = $('#sales_invoice_id').val();

  if (total_item ==  0) { alert("No Item Added"); return false; }

  for (var i = 1; i <= total_item; i++) {
    var element2 = {};

    var salesId = $('#salesId' + [i]).val();
    var salesPrice = getNum($('#salesPrice' + [i]).val());

       if (salesPrice < 0  ) {
      alert('cant not nagative');
      return false;
  }

    element2.salesId = salesId;
    element2.salesPrice = salesPrice;
    cart2.push({ element2: element2 });
}

console.log(JSON.stringify(cart2));
$.ajax({
  url: "form_action.php",
  type: "POST",
  data: {
    today_data: JSON.stringify(cart2),
    total_item: total_item,
    action: 'update_sales_cart_data'
  },
  cache: false,
  success: function(dataResult){

  alert(dataResult);     
  $("#refresh_cart").load('cart_sales_entry.php?related_id='+sales_invoice_id );
  
  }
});

  
}




function edit_purches(id,product_id,serial_no,sales_price,warranty,purches_price,quantity){


    $('#related_product_id').val(id);
    $("#product_id").val(product_id).change(); 
    $('#serial_no').val(serial_no);
    $("#serial_no").attr("disabled", "disabled");
    $('#sales_price').val(sales_price);
    $("#warranty").val(warranty).change();
    $('#purches_price').val(purches_price);
    $('#quantity').val(quantity);
  
  } 
  



$('#add_local_purches').on('click', function() {

  
    var related_id = $('#related_id').val();
    var related_product_id = $('#related_product_id').val();
    var product_id = $('#product_id').val();
    var serial_no = $('#serial_no').val();
    var warranty = $('#warranty').val();
    var purches_price = getNum($('#purches_price').val());
    var sales_price = getNum($('#sales_price').val());
    var quantity = getNum($('#quantity').val());


    if(product_id == '' ){ alert('Product cant blank');return false;}else{}
    if(quantity == '' ){ alert('Quantity cant blank');return false;}else{}
    if(serial_no == '' ){ alert('Serial cant blank');return false;}else{}

    if(purches_price == '' ){ alert('Purchase Price cant blank');return false;}else{}

    if(sales_price == '' ){ alert('Sales Price cant blank');return false;}else{}

    $("#add_local_purches").attr("disabled", "disabled");


    $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          related_id: related_id,
          related_product_id: related_product_id,
          product_id: product_id,
          quantity: quantity,
          purches_price: purches_price,
          action: 'add_local_purches',
          sales_price: sales_price,
          serial_no:serial_no,
          warranty: warranty
        },
        dataType: 'json',
        cache: false,
        success: function(dataResult){

          document.getElementById('mess_box').innerHTML = '<strong style="color:green"> ' + dataResult.mess + '</strong>';

          $("#add_local_purches").removeAttr("disabled");
          $('#quantity').val('');
          $("#refresh_cart").load('cart_local_purches.php?related_id='+related_id );
        

          setTimeout(function (){
            document.getElementById('mess_box').innerHTML = '';
            var cart_sub_total = $('#cart_sub_total').val();
            $('#related_product_id').val('new_id');
            $('#serial_no').val('');
            $('#quantity').val(1);

            $("#add_cart_sale").removeAttr("disabled");
            purchase_sub_total();
            calculation_of_three_number('sub_total','total_transport_cost','total_vat_cost','invoice_total');
          }, 1000); 

        
        }
      });
   
    });



function fatch_supplier_due(SUPPLIERID){

    $.ajax({
      url: "function_tem.php",
      type: "POST",
      data: {
        SUPPLIERID: SUPPLIERID,
        action: 'get_supplier_due'
      },
      dataType: 'json',
      cache: false,
      success: function(dataResult){
        document.getElementById('amount_due').value = dataResult.supplier_due ;

      }
    });

  }

  
  $('#serial_no').on('keypress',function(e){

    if(e.which == 13) {
      document.getElementById("add_local_purches").click();

    }
})


  function getLastPurchaseData(value){
if(value == '' ){

  document.getElementById('purches_price').value = 0.00 ;
  document.getElementById('sales_price').value = 0.00 ;
  document.getElementById('warranty').value = '' ;
  $("#warranty").val('').change(); 


}else{
  $.ajax({
    url: "function_tem.php",
    type: "POST",
    data: {
      value: value,
      action: 'get_last_purchase_data'
          },
          dataType: 'json',
          cache: false,
    success: function(dataResult){

      document.getElementById('purches_price').value = dataResult.p_price ;
      document.getElementById('sales_price').value = dataResult.s_price ;
      $("#warranty").val(dataResult.warranty).change(); 
      $('#serial_no').focus();

    }
  });
}
    


  }



$('#save_supplier').on('click', function() {
    $("#save_supplier").attr("disabled", "disabled");
    var related_id = $('#related_id').val();
    var supplier_name = $('#supplier_name').val();
    var address = $('#address').val();
    var mobile = $('#mobile').val();
    var owner_name = $('#owner_name').val();
    var email = $('#email').val();

    if(supplier_name!=""  ){

    
      
      $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          supplier_name: supplier_name,
          address: address,
          mobile: mobile,
          owner_name: owner_name,
          email: email,
          action: 'save_supplier',
          related_id: related_id
        },
        cache: false,
        success: function(dataResult){
          if(dataResult == 'Update Success' || dataResult == 'Insert Success'){
            
            $("#success").show();
            $('#success').html(dataResult); 	
            location.reload(); 
          }else{
            $("#save_supplier").removeAttr("disabled");
            $('#myform').find('input:text').val('');
            $("#success").show();
            $('#success').html(dataResult); 	
            location.reload();
          }
            
        }
      });
      }
      else{
        alert('Please fill all the field !');
        $("#save_supplier").removeAttr("disabled");
      }
   
    });


$('#save_customer').on('click', function() {
   

    var related_id = $('#related_id').val();
    var customer_type=document.querySelector('input[name="switch-radio1"]:checked').value;
    var customer_name = $('#customer_name').val();
    var address = $('#address').val();
    var mobile = $('#mobile').val();
    var email = $('#email').val();
    var shop_name = $('#shop_name').val();

    var creadit_limit = getNum($('#creadit_limit').val());
  

if(mobile == '' ){ document.getElementById('mess_box_mobile').innerHTML = '<b class="text-danger"> Mobile number can not Blank</b>'; return false; }
if(shop_name == '' ){ document.getElementById('mess_box_shop_name').innerHTML = '<b class="text-danger"> Shop Name number can not Blank</b>'; return false; }
if(customer_name == '' ){ document.getElementById('mess_box_customer_name').innerHTML = '<b class="text-danger"> Customer Name number can not Blank</b>'; return false; }
if(creadit_limit == '' || creadit_limit ==  0 || creadit_limit < 0  ){ document.getElementById('mess_box_creadit_limit').innerHTML = '<b class="text-danger"> Credit Limit can not empty or nagative</b>'; return false; }


$("#save_customer").attr("disabled", "disabled");


    
      
      $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          customer_name: customer_name,
          address: address,
          mobile: mobile,
          email: email,
          customer_type: customer_type,
          action: 'save_customer',
          related_id: related_id,
          creadit_limit : creadit_limit ,
          shop_name:shop_name
        },
        cache: false,
        success: function(dataResult){
          if(dataResult == 'Update Success' || dataResult == 'Insert Success'){
            
            $("#success").show();
            $('#success').html(dataResult); 	
            window.location.replace("sales/Customer-Setup/New");
        
          }else{
            $("#save_customer").removeAttr("disabled");
            $('#mobile').val('');
            $("#success").show();
            $('#success').html(dataResult); 	
          }
            
        }
      });



  });



  $('#final_writeoff').on('click', function() {
    $("#final_writeoff").attr("disabled", "disabled");

    var count_cart = $('#count_cart').val();

    
    
    if(count_cart > 0  ){
      $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          action: 'final_writeoff'
        },
        cache: false,
        dataType: 'json',
        success: function(dataResult){

            alert(dataResult.mess);
            $("#add_cart_writeoff").removeAttr("disabled");
            $("#final_writeoff").removeAttr("disabled");                    
           window.open("purchase_invoice_copy.php?id=" +dataResult.last_id );
           location.reload();
        }
      });
      }
      else{
        alert('No product added');
        $("#final_writeoff").removeAttr("disabled");
      }
    });


    $('#final_sales').on('click', function() {


        var customer_id = $('#customer_id').val();
        var invoice_date = $('#invoice_date').val();
        var count_cart = $('#count_cart').val();
        var discount = getNum($('#discount').val());
        var transport_cost = getNum($('#total_transport_cost').val());
        var total_vat_cost = getNum($('#total_vat_cost').val());
        var receive_now = getNum($('#receive_now').val());
   
        var new_customerName = $('#new_customerName').val();
        var mobile = $('#mobile').val();
        var address = $('#address').val();

        var related_sales_id = $('#related_sales_id').val();

        if(count_cart == 0 || count_cart < 0  ){ alert('cart is empty'); return false;  }
        if(invoice_date == '' ){alert('Date is empty'); return false; }

        if($('#customer_id').is(':disabled')){
       
            if(new_customerName == '' ){alert('Customer Name cant empty'); return false; }
            if(mobile == '' ){alert('Mobile cant empty'); return false; }
            if(address == '' ){alert('Address cant empty'); return false; }
             
            var is_it_new_customer = 'YES';

        }else{
            if(customer_id == '' ){alert('Select a Customer'); return false; }
            var is_it_new_customer = 'NO';
        }

        $("#final_sales").attr("disabled", "disabled");

        $.ajax({
          url: "form_action.php",
          type: "POST",
          data: {
            customer_id: customer_id,
            discount: discount,
            transport_cost: transport_cost,
            total_vat_cost: total_vat_cost,
            receive_now: receive_now,
            invoice_date: invoice_date,
            new_customerName:new_customerName,
            mobile: mobile,
            is_it_new_customer:is_it_new_customer,
            related_sales_id: related_sales_id,
            address: address,
            action: 'final_sales_invocie'
          },
          cache: false,
          dataType: 'json',
          success: function(dataResult){

              if(dataResult.reload == 1 ){
                   $("#final_sales").removeAttr("disabled");
            window.open("Sales-Challan-Copy.php?id=" +dataResult.last_id );
            location.reload();
              }
           
          
          }

        });



      });


  $('#add_cart_writeoff').on('click', function() {
    $("#add_cart_writeoff").attr("disabled", "disabled");

    
    var related_id = $('#related_id').val();
    var product_id = $('#product_id').val();
    var quantity = getNum($('#quantity').val());
    var serial_no = $('#serial_no').val();
    var purches_price = getNum($('#purches_price').val());
    var sales_price = getNum($('#sales_price').val());
    var warranty = $('#warranty').val();

    
    if(product_id!="" && quantity!=""  && serial_no!="" ){
      $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          product_id: product_id,
          quantity: quantity,
          purches_price: purches_price,
          sales_price: sales_price,
          warranty: warranty,
          related_id: related_id,
          serial_no: serial_no,
          action: 'add_cart_writeoff'
        },
        dataType: 'json',
        cache: false,
        success: function(dataResult){

            document.getElementById('mess_box').innerHTML = '<strong style="color:green"> ' + dataResult.mess + '</strong>';

            $("#add_cart_writeoff").removeAttr("disabled");
            $('#serial_no').val('');
            $("#refresh_cart").load('opening-stock-cart.php');
          
            setTimeout(function(){
              document.getElementById('mess_box').innerHTML = '';
           }, 2000);

        
        }
      });
      }
      else{
        alert('Please fill all the field !');
        $("#add_cart_writeoff").removeAttr("disabled");
      }
    });




    function purchase_calculation (){

      calculation_of_three_number('sub_total','total_transport_cost','total_vat_cost','invoice_total');
      calculation_of_two_number('SUMATION','amount_due','invoice_total','gross_total')
    }


    function calculation_of_two_number(TYPE,NUMBER1,NUMBER2,RESULT_ID){


        var NUMBER1 = getNum($('#' + NUMBER1).val());
        var NUMBER2 = getNum($('#' + NUMBER2).val());
        
        if(TYPE == 'DIFFREANCE'){
          document.getElementById(RESULT_ID).value = getNum(NUMBER1-NUMBER2) ;
          document.getElementById(RESULT_ID).innerHTML = getNum(NUMBER1-NUMBER2) ;
    
        }else if(TYPE == 'MULTIFICATION'){
          document.getElementById(RESULT_ID).value = getNum(NUMBER1*NUMBER2) ;
          document.getElementById(RESULT_ID).innerHTML = getNum(NUMBER1*NUMBER2) ;
    
        }else if(TYPE == 'DIVISION'){
          document.getElementById(RESULT_ID).value = getNum(NUMBER1/NUMBER2) ;
          document.getElementById(RESULT_ID).innerHTML = getNum(NUMBER1/NUMBER2) ;

        }else if(TYPE == 'SUMATION'){

          document.getElementById(RESULT_ID).value = getNum(+NUMBER1 + +NUMBER2) ;
          document.getElementById(RESULT_ID).innerHTML = getNum(+NUMBER1 + +NUMBER2) ;
    
        }else{
          document.getElementById(RESULT_ID).value = '';
          document.getElementById(RESULT_ID).innerHTML = '';
    
        }
    
        
        
                }


    function calculation_of_three_number(NUMBER1,NUMBER2,NUMBER3,RESULT_ID){


        var NUMBER1 = getNum($('#' + NUMBER1).val());
        var NUMBER2 = getNum($('#' + NUMBER2).val());
        var NUMBER3 = getNum($('#' + NUMBER3).val());
  
      
        document.getElementById(RESULT_ID).value = (+NUMBER1 + +NUMBER2 + +NUMBER3) ;
        
        
                }


    function purchase_sub_total(){
      
        var cart_sub_total = getNum($('#cart_sub_total').val());
        document.getElementById('sub_total').value = cart_sub_total;
      
        }



$('#save_product').on('click', function() {

  
      $("#save_product").attr("disabled", "disabled");


      var related_id = $('#related_id').val();
      var product_name = $('#product_name').val();
      var category_name = $('#category_name').val();
      var model = $('#model').val();
      var safty_stock = $('#safty_stock').val();
      var product_code = $('#product_code').val();

      
      if(product_name!="" && category_name!=""   ){

      
        $.ajax({
          url: "form_action.php",
          type: "POST",
          data: {
            product_name: product_name,
            category_name: category_name,
            model: model,
            action: 'save_product',
            related_id: related_id,
            safty_stock: safty_stock,
            product_code: product_code


          },
          cache: false,
          success: function(dataResult){
             alert('Product Saved');
             window.location.replace("Setup/Product-Setup/New");
          
          }
        });
        }
        else{
          alert('Please fill all the field !');
          $("#save_product").removeAttr("disabled");
        }
      });
  

function calTada(){

    var present_salary = getNum($('#present_salary').val());
    var basic = 0.5*present_salary;
    var medical = 0.16*basic;
    var house_rent = 0.34*basic;
    var over_time_bill = 0.5*basic;
  
  
    document.getElementById("basic").value=basic;
    document.getElementById("medical").value=medical;
    document.getElementById("house_rent").value=house_rent;
    document.getElementById("over_time_bill").value=over_time_bill;
  
  
  
  }



$('#save_employee_data').on('click', function() {

    var related_id = $('#related_id').val();
    var name =$('#name').val();
    var joining_department = $('#joining_department').val();
    var present_department = $('#present_department').val();
    var present_section = $('#present_section').val();
    var joining_section = $('#joining_section').val();
    var designation = $('#designation').val();
    var joining_designation = $('#joining_designation').val();
    var fa_name = $('#fa_name').val();
    var mo_name = $('#mo_name').val();
    var mob_no = $('#mob_no').val();
    var nationality = $('#nationality').val();
    var division_id = $('#division_id').val();
    var district_id = $('#district_id').val();
    var upazila_id = $('#upazilla_id').val();
    var union_id = $('#union_id').val();
  
    var village = $('#village').val();
    var house = $('#house').val();
    var nid = $('#nid').val();
    var religion = $('#religion').val();
    var email = $('#email').val();
    var edu_qul = $('#edu_qul').val();
    var previous_company = $('#previous_company').val();
    var joining_salary = $('#joining_salary').val();
    var present_salary = $('#present_salary').val();
    var house_rent = $('#house_rent').val();
    var da = $('#da').val();
    var basic = $('#basic').val();
    var over_time_bill = $('#over_time_bill').val();
    var join_d = $('#join_d').val();
    var status = $('#status').val();
    var medical = $('#medical').val();
    var po_office = $('#po_office').val();
    var birth_date = $('#birth_date').val();
  
    
    var emergency_contact = $('#emergency_contact').val();
    var conf_d = $('#conf_d').val();
    var generate_salary_sheet = $('#generate_salary_sheet').val();
   
    if( name == ""){ alert('Name cant not empty'); return false ;}
    if( joining_department == ""){ alert('joining department cant not empty'); return false ;}
    if( present_department == ""){ alert('Present department cant not empty'); return false ;}
    if( mob_no == ""){ alert('Mobile cant not empty'); return false ;}
    if( joining_designation == ""){ alert('joining designation cant not empty'); return false ;}
    if( designation == ""){ alert('Present designation cant not empty'); return false ;}
    if( nid == ""){ alert('NID cant not empty'); return false ;}
    if( emergency_contact == ""){ alert('emergency contact cant not empty'); return false ;}
    if( medical == ""){ alert('medical cant not empty'); return false ;}
    if( house_rent == ""){ alert('House Rent cant not empty'); return false ;}
    if( basic == ""){ alert('night hold cant not empty'); return false ;}
    if( ta == ""){ alert('T.A cant not empty'); return false ;}
    if( da == ""){ alert('D.A cant not empty'); return false ;}
    if( joining_salary == ""){ alert('joining salary cant not empty'); return false ;}
    if( present_salary == ""){ alert('present salary cant not empty'); return false ;}
  
  
   
    $.ajax({
                url: "form_action.php",
                type: "POST",
                data: { 
            
                  action: 'save_employee_data',
                  related_id : related_id ,
                  birth_date: birth_date,
                  name : name ,
                  division_id: division_id,
                  district_id: district_id,
                  upazila_id: upazila_id,
                  union_id: union_id,
                  joining_department : joining_department ,
                  present_department : present_department ,
                  present_section : present_section ,
                  joining_section : joining_section ,
                  designation : designation ,
                  joining_designation : joining_designation ,
                  fa_name : fa_name ,
                  mo_name : mo_name ,
                  mob_no : mob_no ,
                  nationality : nationality ,
                  village : village ,
                  po_office : po_office ,
                  house : house ,
                  nid : nid ,
                  religion : religion ,
                  email : email ,
                  edu_qul : edu_qul ,
                  previous_company : previous_company ,
                  joining_salary : joining_salary ,
                  present_salary : present_salary ,
                  house_rent : house_rent ,
                  medical : medical ,
                  da : da ,
                  basic : basic ,
                  over_time_bill : over_time_bill ,
                  join_d : join_d ,
                  status : status ,
                  emergency_contact: emergency_contact,
                  conf_d: conf_d,
                  generate_salary_sheet: generate_salary_sheet
  
                },
                cache: false,
                success: function(dataResult){
                  alert(dataResult);
                    $("#save_employee_data").removeAttr("disabled");
      
                  window.location.replace("HRM/Employee-Profile/New");
                
                  
                  
                }
              });
  
            });
          

function block_user(ADMINID){



    var check_status =document.getElementById('user_block').checked;
    var emp_name = $('#emp_name').val();
  
    if(check_status === true){
      mess = 'Unblock';
    }else{
      mess = 'Block';
  
    }
    var x = window.confirm("Are you sure to " + mess + " this user?");
    if(x){
    $.ajax({
      url: "function_tem.php",
      type: "POST",
      data: {
        ADMINID: ADMINID,
        check_status: check_status,
        mess: mess,
        emp_name: emp_name,
        action: 'BLOCK_USER'
      },
      cache: false,
      success: function(html){
        alert(html);      
        location.reload();
      }
  
    });
    }
  
  }



function give_access(MENU_ID){

    var employee_id = $('#employee_id').val();
   
  
    if(document.getElementById("view_check_" + MENU_ID ).checked){
      var view_check = 'Checked';
      }else{
        var view_check = '';
      }
        $.ajax({
        url: "function_tem.php",
        type: "POST",
        data: {
          MENU_ID: MENU_ID,
          employee_id: employee_id,
          view_check: view_check,
          action: 'give_access_to_user'
        },
        cache: false,
        success: function(dataResult){
          alert(dataResult); 
          window.location.replace("Setup/User-Management/" + employee_id );
  
        }
    
      });
  
  }
  



$('#create_user').on('click', function() {


    $("#create_user").attr("disabled", "disabled");
    var related_id = $('#related_id').val();
  
    var user_name = $('#username').val();
  
    var user_password = $('#user_password').val();
  var employee_id = $('#employee_id').val();
  var brunch_id =$('#brunch_id').val();
  var user_type =$('#user_type').val();
  
  
  
    if(user_name!="" && user_password!="" ){
      $.ajax({
        url: "form_action.php",
        type: "POST",
        data: {
          user_name: user_name,
          user_password: user_password,
          action: 'create_user',
          related_id: related_id,
          employee_id: employee_id,
          brunch_id: brunch_id,
          user_type: user_type
        },
        cache: false,
        success: function(dataResult){
            $("#create_user").removeAttr("disabled");	
            if(dataResult == '1'){
                alert('User Create Success');
                window.location.replace("Setup/User-Management/" + employee_id );
  
            }else if(dataResult == '2'){
              alert('User Update Success');
              window.location.replace("Setup/User-Management/" + employee_id );
            }else{
  alert(dataResult);
            }
          
        }
      });
      }
      else{
        alert('Please fill all the field !');
        $("#create_user").removeAttr("disabled");
  
      }
    });
  
    function get_employee_details(ID){

        $.ajax({
          url: "function_tem.php",
          type: "POST",
          data: {
            ID: ID,
            action: 'fatch_employee_details'
          },
          cache: false,
          success: function(dataResult){
            $('#load_emailoyee_details').html(dataResult); 	
          }
      
        });
      }