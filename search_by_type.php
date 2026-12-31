<?php
include_once('function_query.php');
$conn = DB::conn();



if ($_POST['SEARCH_BY'] == 'All' ){
    $CONTENT = '<input type="hidden" value="All_Data" id="report_wise_code" name="report_wise_code">';
    $CONTENT .= '<input type="hidden" value="All" id="All_Data" name="All_Data">';

    print json_encode(array ('level' => '','value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'Raw-Category'){

        $CONTENT = '<select class="form-control select" id="category_id" name = "category_id"  data-live-search="true">
        <option value="">Select One</option>';

            $qry = DB::conn()->prepare("SELECT * FROM `setup_raw_material_category` ORDER BY `id` ASC");
            $qry->execute();
            $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
            foreach ($fetch_list as $fetch) {

                $CONTENT .= '<option  value="'.$fetch['id'].'">' .$fetch['category']. '</option>';

            }
            $CONTENT .= '</select>';
            print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Raw-Material'){



$xml_raw_material_list = simplexml_load_file("xml_raw_material_list.xml");

$CONTENT = '<input type="hidden" value="product_id" id="report_wise_code">
<select class="form-control select" id="product_id" name = "product_id"  data-live-search="true">
<option value="">Select One</option>';

foreach ( $xml_raw_material_list->ROW as  $value ) {


        $CONTENT .= '<option  value="'.$value['id'].'">'.$value['product_category'] .':::'. $value['product_name'].'</option>';

    }
    $CONTENT .= '</select>';



print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));


        }else if ($_POST['SEARCH_BY'] == 'Finished-Goods'){



    // Product list is read live from the database instead of the xml cache file.
    $product_list_qry = DB::conn()->prepare("SELECT `id`, `product_name`, `category_name`, `model` FROM `setup_product` ORDER BY `id` ASC");
    $product_list_qry->execute();
    $product_list = $product_list_qry->fetchAll(PDO::FETCH_ASSOC);

    $CONTENT = '<input type="hidden" value="product_id" id="report_wise_code">
    <select class="form-control select" id="product_id" name = "product_id"  data-live-search="true">
    <option value="">Select One</option>';

foreach ( $product_list as  $value ) {


            $CONTENT .= '<option  value="'.$value['id'].'">'.$value['category_name'] .':::'. $value['product_name'].'</option>';

        }
        $CONTENT .= '</select>';



    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'Receive-Account'){


    $CONTENT = '<input type="hidden" value="account_head_id" id="report_wise_code"><select class="form-control select" id="account_head_id" name = "account_head_id"  data-live-search="true">
    <option value="">Select One</option>';

        $qry = DB::conn()->prepare("SELECT * FROM `setup_ac_head` where `account_type` = 'INCOME' ORDER BY `id` ASC");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch) {

            $CONTENT .= '<option  value="'.$fetch['id'].'">' .$fetch['account_head']. '</option>';

        }
        $CONTENT .= '</select>';
        print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'Payment-Account'){


    $CONTENT = '<input type="hidden" value="account_head_id" id="report_wise_code"><select class="form-control select" id="account_head_id" name = "account_head_id"  data-live-search="true">
    <option value="">Select One</option>';

        $qry = DB::conn()->prepare("SELECT * FROM `setup_ac_head` where `account_type` = 'EXPENSE' ORDER BY `id` ASC");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch) {

            $CONTENT .= '<option  value="'.$fetch['id'].'">' .$fetch['account_head']. '</option>';

        }
        $CONTENT .= '</select>';
        print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'FG-Category'){

    $CONTENT = '<input type="hidden" value="category_id" id="report_wise_code"><select class="form-control select" id="category_id" name = "category_id"  data-live-search="true">
    <option value="">Select One</option>';

        $qry = DB::conn()->prepare("SELECT `category_name` FROM `setup_product`
            WHERE `category_name` IS NOT NULL AND `category_name` <> ''
            GROUP BY `category_name` ORDER BY MIN(`id`) ASC");
        $qry->execute();
        $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
        foreach ($fetch_list as $fetch) {

            $CONTENT .= '<option  value="'.$fetch['category_name'].'">' .$fetch['category_name']. '</option>';

        }
        $CONTENT .= '</select>';
        print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

    }else if ($_POST['SEARCH_BY'] == 'FG-Model'){

        $CONTENT = '<input type="hidden" value="model_id" id="report_wise_code"><select class="form-control select" id="model_id" name = "model_id"  data-live-search="true">
        <option value="">Select One</option>';

            $qry = DB::conn()->prepare("SELECT `model` FROM `setup_product`
                WHERE `model` IS NOT NULL AND `model` <> ''
                GROUP BY `model` ORDER BY MIN(`id`) ASC");
            $qry->execute();
            $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
            foreach ($fetch_list as $fetch) {

                $CONTENT .= '<option  value="'.$fetch['model'].'">' .$fetch['model']. '</option>';

            }
            $CONTENT .= '</select>';
            print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'Customer-Wise'){

    $xml_customer_list = simplexml_load_file("xml_customerList.xml");
    $CONTENT = '<input type="hidden" value="customer_id" id="report_wise_code">
    <select class="form-control select" id="customer_id" name = "customer_id"  data-live-search="true">
    <option value="">Select One</option>';

foreach ( $xml_customer_list->ROW as  $value ) {


            $CONTENT .= '<option  value="'.$value['id'].'">'.$value['mobile'].' ::: ' .$value['customer_name']. '</option>';

        }
        $CONTENT .= '</select>';



    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Wholesale-Customer'){
    $xml_customer_list = simplexml_load_file("xml_customerList.xml");

    $CONTENT = '<select class="form-control select" id="customer_id" name = "customer_id"  data-live-search="true">
    <option value="">Select One</option>';

foreach ( $xml_customer_list->ROW as  $value ) {

    if($value['customer_type'] == 'Wholesale'){
        $CONTENT .= '<option  value="'.$value['id'].'">'.$value['mobile'].' ::: ' .$value['customer_name']. '</option>';
    }
        }
        $CONTENT .= '</select>';



    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Supplier-Wise'){


    $CONTENT = ' <input type="hidden" value="supplier_id" id="report_wise_code"><select id="supplier_id" name="supplier_id"  class="form-control select" data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT * FROM `setup_supplier`  ");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {

        $CONTENT .= '<option  value="'.$fetch['id'].'">'.$fetch['mobile'] . '-' . $fetch['supplier_name'].'
    </option>';
    }

    $CONTENT .= '</select>';

    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));


}else if ($_POST['SEARCH_BY'] == 'Retail-Customer'){

    $xml_customer_list = simplexml_load_file("xml_customerList.xml");

    $CONTENT = '<select class="form-control select" id="customer_id" name = "customer_id"  data-live-search="true">
    <option value="">Select One</option>';

foreach ( $xml_customer_list->ROW as  $value ) {


    if($value['customer_type'] == 'Retail'){
        $CONTENT .= '<option  value="'.$value['id'].'">'.$value['mobile'].' ::: ' .$value['customer_name']. '</option>';
    }
        }
        $CONTENT .= '</select>';

    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));




}else if ($_POST['SEARCH_BY'] == 'By-Sales-Person' || $_POST['SEARCH_BY'] == 'By-Sales-By' || $_POST['SEARCH_BY'] == 'Employee-Wise' || $_POST['SEARCH_BY'] == 'Payment-Record'){

    $CONTENT = '<input type="hidden" value="user_id" id="report_wise_code"><select class="form-control select" id="user_id" name = "user_id"  data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT `employee_id`,`id` FROM `admin` ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {
        $info_employee = SETUP::SETUP_EMPLOYEEY($fetch['employee_id']);

        $CONTENT .= '<option  value="'.$fetch['id'].'"> '.$info_employee['employee_code'].' '.$info_employee['name'].'</option>';

    }
        $CONTENT .= '</select>';

    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Department-Wise'){

    $CONTENT = '<input type="hidden" value="department_id" id="report_wise_code"><select class="form-control select" id="department_id" name = "department_id"  data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT *  FROM `setup_department` ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {

        $CONTENT .= '<option  value="'.$fetch['id'].'"> '.$fetch['department'].' </option>';

    }
        $CONTENT .= '</select>';

    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));



}else if ($_POST['SEARCH_BY'] == 'Brunch-Wise'){

    $CONTENT = '<input type="hidden" value="brunch_id" id="report_wise_code"><select class="form-control select" id="brunch_id" name = "brunch_id"  data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT *  FROM `setup_brunch` ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {

        $CONTENT .= '<option  value="'.$fetch['id'].'"> '.$fetch['brunch'].' </option>';

    }
        $CONTENT .= '</select>';

    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));





}else if ($_POST['SEARCH_BY'] == 'By-Sales-Invoice'){

    $CONTENT = '<input type="hidden" value="sales_invoice_id" id="report_wise_code">
    <input class="form-control" id="sales_invoice_id" name = "sales_invoice_id" value="" type="text">';


    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Account-Head'){

    $CONTENT = '<select   class="form-control select" id="ac_head_id" name = "ac_head_id"  data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT *  FROM `setup_ac_head` where `ledger_id` = '".$_POST['ladger_id']."' ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {

        $CONTENT .= '<option  value="'.$fetch['id'].'"> '.$fetch['account_head'].' </option>';

    }
        $CONTENT .= '</select>';



    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'Account-Statement'){

    $CONTENT = '<input type="hidden" value="ladger_id" id="report_wise_code"><select onchange="getLedgerWiseAc(this.value);"  class="form-control select" id="ladger_id" name = "ladger_id"  data-live-search="true">
    <option value="">Select One</option>';

    $qry = DB::conn()->prepare("SELECT *  FROM `setup_ladger_head` ORDER BY `id` ASC");
    $qry->execute();
    $fetch_list = $qry->fetchAll(PDO::FETCH_ASSOC);
    foreach ($fetch_list as $fetch) {

        $CONTENT .= '<option  value="'.$fetch['id'].'"> '.$fetch['name'].' </option>';

    }
        $CONTENT .= '</select>';

    print json_encode(array ('level' => 'Ledger Head','value' => $CONTENT));

}else if ($_POST['SEARCH_BY'] == 'By-Purchase-Invoice'){


    $CONTENT = '<input type="hidden" value="purchase_invoice_id" id="report_wise_code">
    <input class="form-control" id="purchase_invoice_id" name = "purchase_invoice_id" value="" type="text">';


    print json_encode(array ('level' => $_POST['SEARCH_BY'],'value' => $CONTENT));


}else{
    $CONTENT = '<input type="" value="" id="report_wise_code">';

    print json_encode(array ('level' => '','value' => ''));

    }