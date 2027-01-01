-- SecurityZone staging schema (reverse-engineered from the application code)
--
-- Purpose: lets a fresh install run without a production database dump.
-- Column lists come from the INSERT/UPDATE statements in the code, so every
-- write path has a home. Everything is nullable except the primary keys to be
-- forgiving on hand-entered data; money is DECIMAL(14,2), dates are DATE.
--
-- For a faithful staging copy of a live system, prefer cloning the production
-- database (see docs/STAGING.md) and use this file only for fresh installs.
--
-- __ADMIN_HASH__ is replaced by scripts/staging/bootstrap_local.sh.

CREATE DATABASE IF NOT EXISTS __DB_NAME__ CHARACTER SET utf8mb4;
USE __DB_NAME__;

-- ---------------------------------------------------------------------------
-- Security / users
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NULL,
  password VARCHAR(255) NULL,
  dypricpt_pass VARCHAR(255) NULL,
  hr_status VARCHAR(50) NULL DEFAULT 'Active',
  user_type VARCHAR(50) NULL DEFAULT 'Admin',
  brunch_id INT NULL DEFAULT 1,
  employee_id INT NULL DEFAULT 1,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS webpush_member (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_id INT NULL, flag INT NULL DEFAULT 0,
  last_date DATE NULL, last_time VARCHAR(20) NULL, ip VARCHAR(50) NULL
);

CREATE TABLE IF NOT EXISTS menu_list (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sort INT NULL DEFAULT 0,
  menu VARCHAR(150) NULL,
  parent_id INT NULL DEFAULT 0,
  menu_link VARCHAR(255) NULL,
  status VARCHAR(20) NULL DEFAULT 'Done'
);

CREATE TABLE IF NOT EXISTS menu_permission (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NULL, menu_id INT NULL,
  view_check VARCHAR(20) NULL, edit_check VARCHAR(20) NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS notice_bord (
  id INT AUTO_INCREMENT PRIMARY KEY,
  notice_text TEXT NULL,
  status VARCHAR(10) NULL DEFAULT 'false'
);

CREATE TABLE IF NOT EXISTS mess_box (
  id INT AUTO_INCREMENT PRIMARY KEY,
  designation_id INT NULL, seen INT NULL DEFAULT 0,
  mess_posted_by INT NULL, head_line VARCHAR(255) NULL, message TEXT NULL, link VARCHAR(255) NULL
);

-- ---------------------------------------------------------------------------
-- Company setup
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS setup_company (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NULL, short_name VARCHAR(50) NULL, address VARCHAR(255) NULL,
  phone VARCHAR(50) NULL, email VARCHAR(100) NULL, logo VARCHAR(255) NULL,
  invoice_header VARCHAR(255) NULL, invoice_footer VARCHAR(255) NULL,
  empty_invoice_header VARCHAR(255) NULL, empty_invoice_footer VARCHAR(255) NULL,
  software_start_date DATE NULL, software_end_date DATE NULL,
  lastupdate VARCHAR(255) NULL, time VARCHAR(20) NULL, status VARCHAR(20) NULL DEFAULT 'Active'
);

CREATE TABLE IF NOT EXISTS setup_brunch (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brunch VARCHAR(100) NULL, address VARCHAR(255) NULL, phone VARCHAR(50) NULL
);

CREATE TABLE IF NOT EXISTS setup_designation (
  id INT AUTO_INCREMENT PRIMARY KEY, designation VARCHAR(100) NULL
);

CREATE TABLE IF NOT EXISTS setup_department (
  id INT AUTO_INCREMENT PRIMARY KEY, department VARCHAR(100) NULL
);

CREATE TABLE IF NOT EXISTS setup_employee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, name VARCHAR(150) NULL, photo VARCHAR(255) NULL,
  joining_department INT NULL, present_department INT NULL,
  present_section VARCHAR(100) NULL, joining_section VARCHAR(100) NULL,
  designation INT NULL, joining_designation INT NULL,
  fa_name VARCHAR(150) NULL, mo_name VARCHAR(150) NULL, mob_no VARCHAR(50) NULL,
  nationality VARCHAR(50) NULL, division_id INT NULL, district_id INT NULL,
  upazila_id INT NULL, union_id INT NULL, village VARCHAR(150) NULL, house VARCHAR(150) NULL,
  nid VARCHAR(50) NULL, religion VARCHAR(50) NULL, email VARCHAR(100) NULL,
  edu_qul VARCHAR(150) NULL, previous_company VARCHAR(150) NULL,
  joining_salary DECIMAL(14,2) NULL, present_salary DECIMAL(14,2) NULL,
  house_rent DECIMAL(14,2) NULL, medical DECIMAL(14,2) NULL, da DECIMAL(14,2) NULL,
  basic DECIMAL(14,2) NULL, over_time_bill DECIMAL(14,2) NULL,
  birth_date DATE NULL, join_d DATE NULL, po_office VARCHAR(150) NULL,
  mob_bill DECIMAL(14,2) NULL, other_allowance DECIMAL(14,2) NULL,
  status VARCHAR(20) NULL DEFAULT 'Done',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS invoice_prefix (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_name VARCHAR(100) NULL, prefix VARCHAR(20) NULL
);

-- ---------------------------------------------------------------------------
-- Masters
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS setup_supplier (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, supplier_name VARCHAR(150) NULL, address VARCHAR(255) NULL,
  mobile VARCHAR(50) NULL, owner_name VARCHAR(150) NULL, email VARCHAR(100) NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL,
  lastupdate VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done'
);

CREATE TABLE IF NOT EXISTS setup_customer (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, invoice_no VARCHAR(50) NULL,
  customer_name VARCHAR(150) NULL, shop_name VARCHAR(150) NULL, mobile VARCHAR(50) NULL,
  address VARCHAR(255) NULL, email VARCHAR(100) NULL, customer_type VARCHAR(50) NULL,
  creadit_limit DECIMAL(14,2) NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL,
  lastupdate VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done'
);

CREATE TABLE IF NOT EXISTS setup_product (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, product_name VARCHAR(150) NULL, category_name VARCHAR(100) NULL,
  model VARCHAR(100) NULL, safty_stock VARCHAR(50) NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL,
  last_update VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done'
);

CREATE TABLE IF NOT EXISTS setup_raw_material_category (
  id INT AUTO_INCREMENT PRIMARY KEY, category VARCHAR(100) NULL
);

-- ---------------------------------------------------------------------------
-- Accounting
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS setup_ladger_head (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NULL, special_id INT NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS setup_ac_head (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ledger_id INT NULL, account_head VARCHAR(150) NULL, account_type VARCHAR(50) NULL,
  description VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS setup_bank (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bank_name VARCHAR(150) NULL, brunch_name VARCHAR(150) NULL,
  account_number VARCHAR(50) NULL, account_name VARCHAR(150) NULL,
  description VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS setup_mobile_banking (
  id INT AUTO_INCREMENT PRIMARY KEY,
  mobile_bank_name VARCHAR(150) NULL, mobile_number VARCHAR(50) NULL,
  description VARCHAR(255) NULL, status VARCHAR(20) NULL DEFAULT 'Done',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS account_transection (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, invoice_no VARCHAR(50) NULL,
  transection_type VARCHAR(20) NULL, transection_to VARCHAR(50) NULL,
  transection_head_id INT NULL, transection_to_id INT NULL,
  transection_by VARCHAR(50) NULL, transection_by_id INT NULL,
  ledger_id INT NULL, note TEXT NULL, transection_date DATE NULL,
  in_amount DECIMAL(14,2) NULL DEFAULT 0, out_amount DECIMAL(14,2) NULL DEFAULT 0,
  status VARCHAR(20) NULL DEFAULT 'Pending', data_inserted_from VARCHAR(100) NULL,
  date DATE NULL, time VARCHAR(20) NULL, brunch_id INT NULL DEFAULT 1,
  poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

-- ---------------------------------------------------------------------------
-- Inventory / purchase / sales
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS purchase (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, invoice_no VARCHAR(50) NULL,
  supplier_id INT NULL, supplier_bill_no VARCHAR(50) NULL,
  invoice_date DATE NULL, note TEXT NULL,
  transport_cost DECIMAL(14,2) NULL DEFAULT 0, vat_cost DECIMAL(14,2) NULL DEFAULT 0,
  transection_id INT NULL, status VARCHAR(20) NULL DEFAULT 'Pending',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS purchase_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  purchase_id INT NULL, product_id INT NULL, serial_no VARCHAR(100) NULL,
  quantity DECIMAL(14,2) NULL DEFAULT 1, purches_price DECIMAL(14,2) NULL DEFAULT 0,
  sales_price DECIMAL(14,2) NULL DEFAULT 0, warranty VARCHAR(50) NULL,
  item_type VARCHAR(50) NULL DEFAULT 'Regular', status VARCHAR(20) NULL DEFAULT 'Pending',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS purches_return (
  id INT AUTO_INCREMENT PRIMARY KEY,
  purchase_id INT NULL, product_id INT NULL, supplier_id INT NULL,
  serial_no VARCHAR(100) NULL, quantity DECIMAL(14,2) NULL, purches_price DECIMAL(14,2) NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS sales_invoice (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NULL, invoice_no VARCHAR(50) NULL,
  customer_id INT NULL, brunch_id INT NULL, discount DECIMAL(14,2) NULL DEFAULT 0,
  invoice_date DATE NULL, transport_cost DECIMAL(14,2) NULL DEFAULT 0,
  total_vat_cost DECIMAL(14,2) NULL DEFAULT 0, transection_id INT NULL,
  status VARCHAR(20) NULL DEFAULT 'Pending',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS sales_invoice_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sales_invoice_id INT NULL, product_id INT NULL, serial_no VARCHAR(100) NULL,
  quantity DECIMAL(14,2) NULL DEFAULT 1, sales_price DECIMAL(14,2) NULL DEFAULT 0,
  warrenty VARCHAR(50) NULL, brunch_id INT NULL,
  status VARCHAR(20) NULL DEFAULT 'Pending',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS quotation_invoice_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NULL, serial_no VARCHAR(100) NULL, quantity DECIMAL(14,2) NULL,
  sales_price DECIMAL(14,2) NULL, brunch_id INT NULL,
  status VARCHAR(20) NULL DEFAULT 'Pending',
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, lastupdate VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS warrenty (
  id INT AUTO_INCREMENT PRIMARY KEY,
  serial_no VARCHAR(100) NULL, stage VARCHAR(100) NULL, message TEXT NULL, note TEXT NULL,
  date DATE NULL, time VARCHAR(20) NULL, poster VARCHAR(255) NULL, last_modify VARCHAR(255) NULL
);

-- ---------------------------------------------------------------------------
-- Seed data for a fresh install
-- ---------------------------------------------------------------------------
INSERT INTO admin (id, username, password, dypricpt_pass, hr_status, user_type, brunch_id, employee_id)
VALUES (1, 'admin', '__ADMIN_HASH__', '', 'Active', 'Admin', 1, 1);

INSERT INTO setup_employee (id, code, name, designation, present_department, joining_department, join_d, status)
VALUES (1, '0001', 'System Administrator', 1, 1, 1, CURDATE(), 'Done');

INSERT INTO setup_designation (id, designation) VALUES (1, 'Manager');
INSERT INTO setup_department (id, department) VALUES (1, 'Administration');
INSERT INTO setup_brunch (id, brunch, address, phone) VALUES (1, 'Main Branch', 'Dhaka', '02');

INSERT INTO setup_company (name, short_name, address, phone, email, status)
VALUES ('SecurityZone', 'SZ', 'Dhaka', '02', 'info@example.com', 'Active');

INSERT INTO setup_ladger_head (id, name) VALUES (1, 'Cash'), (2, 'Bank'), (3, 'Mobile Banking');

INSERT INTO invoice_prefix (table_name, prefix) VALUES
('purchase', 'PUR'), ('account_transection', 'TRX'), ('sales_invoice', 'SAL'),
('setup_customer', 'CUS'), ('setup_supplier', 'SUP'), ('setup_product', 'PRD'), ('setup_employee', 'EMP');

-- Minimal sidebar so a fresh install is navigable. A production clone has the real menu.
INSERT INTO menu_list (id, sort, menu, parent_id, menu_link, status) VALUES
(1,  1, 'Dashboard',              0, 'Report/Dashboard/New',                        'Done'),
(2,  2, 'Local Purchase',         0, 'sales/Local-Purchase/New',                    'Done'),
(3,  3, 'Sales Entry',            0, 'sales/Sales-Entry/New',                       'Done'),
(4,  4, 'Supplier Setup',         0, 'sales/Supplier-Setup/New',                    'Done'),
(5,  5, 'Customer Setup',         0, 'sales/Customer-Setup/New',                    'Done'),
(6,  6, 'Product Setup',          0, 'Setup/Product-Setup/New',                     'Done'),
(7,  7, 'Customer Receive',       0, 'Account/CUSTOMER-RECEIVE/New',                'Done'),
(8,  8, 'Supplier Payment',       0, 'Account/SUPPLIER-PAYMENT/New',                'Done'),
(9,  9, 'Expense',                0, 'Account/EXPENSE/New',                         'Done'),
(10, 10, 'Income',                0, 'Account/INCOME/New',                          'Done'),
(11, 11, 'Opening Stock',         0, 'Inventory/Finished-Goods-Opening-Stock/New',  'Done'),
(12, 12, 'User Management',       0, 'Setup/User-Management/New',                   'Done'),
(13, 13, 'Bank Setup',            0, 'Account/Bank-Setup/New',                      'Done'),
(14, 14, 'Mobile Banking',        0, 'Account/Mobile-Banking/New',                  'Done'),
(15, 15, 'Employee Profile',      0, 'HRM/Employee-Profile/New',                    'Done');

INSERT INTO menu_permission (employee_id, menu_id, view_check, edit_check)
SELECT 1, id, 'Checked', 'Checked' FROM menu_list;
