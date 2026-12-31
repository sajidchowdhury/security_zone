<?php
/**
 * System Check - one-page health report for the database schema.
 *
 * The repository ships without a database schema, so deployments built by hand
 * can silently miss tables / columns / invoice_prefix rows and the affected
 * screens just return HTTP 500. Open /system_check.php while logged in to see
 * exactly what is missing on this server.
 */

include('auth.php');
include('connect_me.php');

header('Content-Type: text/html; charset=utf-8');

$problems = 0;
$pdo = DB::conn();

function ok($label){ echo '<div style="padding:3px 0;color:#1b5e20">&#10003; '.htmlspecialchars($label).'</div>'; }
function bad($label, $hint = ''){ global $problems; $problems++; echo '<div style="padding:3px 0;color:#b71c1c">&#10007; <b>'.htmlspecialchars($label).'</b>'.($hint !== '' ? ' &mdash; '.htmlspecialchars($hint) : '').'</div>'; }

$table_check   = $pdo->prepare("SELECT COUNT(*) FROM information_schema.TABLES  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?");
$column_check  = $pdo->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>System Check</title>
    <link rel="stylesheet" type="text/css" href="css/theme-default.css"/>
</head>
<body style="background:#eeeeee">
<div style="max-width:900px;margin:30px auto;background:#fff;padding:25px;border-radius:6px;font-family:Arial,Helvetica,sans-serif;font-size:13px">
    <h2 style="margin-top:0">SecurityZone &mdash; System Check</h2>
    <p style="color:#555">Everything listed below must be green. Red items are what makes save buttons return HTTP 500.</p>

    <h3>1. Database connection</h3>
<?php
if ($pdo === null) {
    bad('Cannot connect to MySQL', 'Check that dbconfig.json exists next to index.php and holds server / dbname / user / pass');
} else {
    ok('Connected to database "'.htmlspecialchars($pdo->query('SELECT DATABASE()')->fetchColumn()).'" (server version '.htmlspecialchars($pdo->getAttribute(PDO::ATTR_SERVER_VERSION)).')');
}
?>

    <h3>2. Required tables</h3>
<?php
$required_tables = array(
    'account_transection','admin','invoice_prefix','menu_list','menu_permission','mess_box','notice_bord',
    'purchase','purchase_item','purches_return','quotation_invoice_item','sales_invoice','sales_invoice_item',
    'setup_ac_head','setup_bank','setup_brunch','setup_company','setup_customer','setup_department',
    'setup_designation','setup_employee','setup_ladger_head','setup_mobile_banking','setup_product',
    'setup_raw_material_category','setup_supplier','warrenty','webpush_member'
);
foreach ($required_tables as $t) {
    $table_check->execute(array($t));
    if ($table_check->fetchColumn() > 0) { ok('table `'.$t.'`'); }
    else { bad('table `'.$t.'` is missing', 'CREATE TABLE `'.$t.'` (...) - copy its definition from a working install'); }
}
?>

    <h3>3. Key columns on the busy tables</h3>
<?php
$required_columns = array(
    'account_transection' => array('code','invoice_no','transection_type','ledger_id','transection_head_id','transection_to','transection_to_id','transection_by','transection_by_id','note','status','transection_date','in_amount','out_amount','data_inserted_from','date','time','poster','brunch_id','lastupdate'),
    'purchase'            => array('code','invoice_no','status','supplier_id','supplier_bill_no','vat_cost','transport_cost','invoice_date','transection_id','date','time','poster','lastupdate'),
    'purchase_item'       => array('product_id','serial_no','quantity','purches_price','sales_price','warranty','status','purchase_id','item_type','date','time','poster','lastupdate'),
    'sales_invoice'       => array('code','invoice_no','customer_id','brunch_id','discount','invoice_date','transport_cost','total_vat_cost','transection_id','status'),
    'admin'               => array('username','password','hr_status','employee_id','brunch_id','user_type'),
    'invoice_prefix'      => array('table_name','prefix'),
    'setup_product'       => array('code','product_name','category_name','model','safty_stock','status'),
    'setup_supplier'      => array('code','supplier_name','address','mobile','owner_name','email','status'),
);
foreach ($required_columns as $table => $columns) {
    foreach ($columns as $c) {
        $column_check->execute(array($table, $c));
        if ($column_check->fetchColumn() > 0) { ok('`'.$table.'`.`'.$c.'`'); }
        else { bad('`'.$table.'`.`'.$c.'` is missing', "ALTER TABLE `".$table."` ADD COLUMN `".$c."` VARCHAR(50) NULL"); }
    }
}
?>

    <h3>4. invoice_prefix rows (used to generate codes / invoice numbers)</h3>
<?php
$required_prefixes = array('purchase','account_transection','sales_invoice','setup_customer','setup_supplier','setup_product','setup_employee');
$prefix_qry = $pdo->prepare("SELECT COUNT(*) FROM `invoice_prefix` WHERE `table_name` = ?");
foreach ($required_prefixes as $t) {
    $prefix_qry->execute(array($t));
    if ($prefix_qry->fetchColumn() > 0) { ok('invoice_prefix row for `'.$t.'`'); }
    else { bad('invoice_prefix row for `'.$t.'` is missing', "INSERT INTO `invoice_prefix` (`table_name`,`prefix`) SELECT '".$t."', 'CODE' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `invoice_prefix` WHERE `table_name` = '".$t."');"); }
}
?>

    <h3>Result</h3>
<?php
if ($problems === 0) {
    echo '<div style="padding:10px;background:#e8f5e9;color:#1b5e20;border-radius:4px"><b>All checks passed.</b> The schema matches what the application expects.</div>';
} else {
    echo '<div style="padding:10px;background:#ffebee;color:#b71c1c;border-radius:4px"><b>'.(int)$problems.' problem(s) found.</b> Fix the red items above, then re-open this page. Save buttons will keep returning HTTP 500 while any of them is red.</div>';
}
?>
</div>
</body>
</html>
