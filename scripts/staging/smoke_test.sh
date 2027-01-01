#!/usr/bin/env bash
#
# Contract regression test for SecurityZone.
#
# UI work must never change the business-logic contract: the same POST actions
# must keep returning the same responses. This script exercises that contract
# end-to-end (login -> masters -> purchase -> accounting -> pages) and prints a
# PASS/FAIL report. Run it after every UI change, against staging.
#
# Usage:
#   scripts/staging/smoke_test.sh
#   SMOKE_BASE_URL=https://staging.example.com SMOKE_USER=admin SMOKE_PASS=secret scripts/staging/smoke_test.sh
#
# It creates its own records (names carry a timestamp) and never deletes data.
#
set -u

BASE="${SMOKE_BASE_URL:-http://127.0.0.1:8088}"
USER="${SMOKE_USER:-admin}"
PASSWORD="${SMOKE_PASS:-admin123}"
TODAY="$(date +%d-%m-%Y)"
TAG="$(date +%H%M%S)"
JAR="$(mktemp)"
trap 'rm -f "$JAR"' EXIT

NPASS=0; NFAIL=0; WARNS=0
ok()   { NPASS=$((NPASS+1)); printf '  \033[1;32mPASS\033[0m %s\n' "$*"; }
bad()  { NFAIL=$((NFAIL+1)); printf '  \033[1;31mFAIL\033[0m %s\n' "$*"; [ -n "${2:-}" ] && printf '        got: %s\n' "$(printf '%s' "$2" | tr -d '\r' | head -c 300)"; }
warn() { WARNS=$((WARNS+1)); printf '  \033[1;33mWARN\033[0m %s\n' "$*"; }
section() { printf '\n\033[1m%s\033[0m\n' "$*"; }

# post <label> <expected-substring> <data...>   (expected must appear in the response)
post() {
  local label="$1" expected="$2"; shift 2
  local body; body="$(curl -s -b "$JAR" -c "$JAR" --data "$*" "$BASE/form_action.php" | tr -d '\r')"
  if printf '%s' "$body" | grep -qF -- "$expected"; then ok "$label"; else bad "$label" "$body"; fi
}
# page <label> <path>   (HTTP 200, no PHP Fatal error / Uncaught exception in the HTML)
page() {
  local label="$1" path="$2" body code
  body="$(curl -s -b "$JAR" -c "$JAR" -w '\n%{http_code}' "$BASE/$path" | tr -d '\r')"
  code="${body##*$'\n'}"; body="${body%$'\n'*}"
  if [ "$code" != "200" ]; then bad "$label" "HTTP $code"; return; fi
  if printf '%s' "$body" | grep -qE 'Fatal error|Uncaught (PDOException|Error|Exception)'; then
    bad "$label" "$(printf '%s' "$body" | grep -oE 'Uncaught [^<]{0,160}' | head -1)"
  else ok "$label"; fi
}

echo "SecurityZone smoke test against $BASE"
section "1. Login"
redirect="$(curl -s -o /dev/null -w '%{redirect_url}' -b "$JAR" -c "$JAR" \
        --data-urlencode "user_name=$USER" --data-urlencode "pwd=$PASSWORD" --data "submit=1" "$BASE/login.inc.php")"
# a failed login redirects to login/<error>; success redirects to the dashboard
case "$redirect" in
  */login/*) bad "login as $USER" "rejected -> $redirect" ;;
  *)         ok "login as $USER" ;;
esac
page "session works (dashboard loads)" "Report/Dashboard/New"

section "2. Schema health"
body="$(curl -s -b "$JAR" "$BASE/system_check.php" | tr -d '\r')"
if printf '%s' "$body" | grep -q 'All checks passed'; then ok "system_check: all checks passed"
else warn "system_check reports problems: $(printf '%s' "$body" | grep -oE '<b>[0-9]+ problem' | grep -oE '[0-9]+') item(s) - open system_check.php"; fi

section "3. Masters"
post "create supplier"            "Insert Success" "action=save_supplier&related_id=new_id&supplier_name=Smoke Supplier $TAG&address=Dhaka&mobile=0171$TAG&owner_name=Tester&email=smoke@example.com"
post "create product"             "Insert Success" "action=save_product&related_id=new_id&product_name=Smoke Product $TAG&category_name=Test&model=SM-$TAG&safty_stock=1&product_code=PRD$TAG"
post "create customer"            "Insert Success" "action=save_customer&related_id=new_id&customer_type=Retail&customer_name=Smoke Customer $TAG&mobile=0181$TAG&address=Dhaka&email=&shop_name=Smoke Shop $TAG&creadit_limit=1000"

section "4. Purchase (Local-Purchase/New)"
post "add item to cart"           '"mess":"Insert Success"' "action=add_local_purches&related_id=new_id&related_product_id=new_id&product_id=1&quantity=2&purches_price=100&sales_price=150&serial_no=SM$TAG-1&warranty=1_Year"
post "complete purchase, pay 0"   '"mess":"Insert Success"' "action=final_local_purches&supplier_id=1&related_id=new_id&supplier_bill_no=BILL-$TAG-1&total_vat_cost=0&pay_supplier=0&total_transport_cost=0&invoice_date=$TODAY"
post "add item to cart (2)"       '"mess":"Insert Success"' "action=add_local_purches&related_id=new_id&related_product_id=new_id&product_id=1&quantity=1&purches_price=100&sales_price=150&serial_no=SM$TAG-2&warranty=None"
post "complete purchase, pay 500" '"mess":"Insert Success"' "action=final_local_purches&supplier_id=1&related_id=new_id&supplier_bill_no=BILL-$TAG-2&total_vat_cost=10&pay_supplier=500&total_transport_cost=25&invoice_date=$TODAY"
post "reject purchase w/o supplier" '"mess":"Server error' "action=final_local_purches&supplier_id=&related_id=new_id&supplier_bill_no=&total_vat_cost=0&pay_supplier=0&total_transport_cost=0&invoice_date=$TODAY"

section "5. Accounting (Customer Receive / Supplier Payment / Expense / Income)"
post "expense, cash"              "Insert Success" "action=save_expense_transection&related_id=new_id&transection_head_id=1&receive_now=300&transection_by=Cash&transection_by_id=&transection_to=Supplier&transection_to_id=1&note=smoke&data_inserted_from=EXPENSE&ledger_id=1"
post "expense, bank w/o account is rejected" "payment account" "action=save_expense_transection&related_id=new_id&transection_head_id=1&receive_now=300&transection_by=Bank&transection_by_id=&transection_to=Supplier&transection_to_id=1&note=smoke&data_inserted_from=SUPPLIER-PAYMENT&ledger_id=2"
post "customer receive, cash"     "Insert Success" "action=save_customer_transection&related_id=new_id&transection_head_id=1&receive=250&discount=0&transection_by=Cash&transection_to=Customer&transection_to_id=1&note=smoke&ledger_id=1"
post "income, cash"               "Insert Success" "action=save_income_transection&related_id=new_id&tr_type=INCOME&transection_head_id=1&receive_now=90&transection_by=Cash&transection_to=Customer&transection_to_id=1&note=smoke&ledger_id=1"

section "6. Pages render without PHP errors"
for p in "sales/Local-Purchase/New" "Setup/Product-Setup/New" "sales/Supplier-Setup/New" "sales/Customer-Setup/New" \
         "sales/Sales-Entry/New" "Account/CUSTOMER-RECEIVE/New" "Account/SUPPLIER-PAYMENT/New" "Account/EXPENSE/New" \
         "Account/INCOME/New" "Inventory/Finished-Goods-Opening-Stock/New" "Report/FG-Stock-Report/New" "Setup/User-Management/New"; do
  page "$p" "$p"
done

section "Result"
echo "  passed: $NPASS   failed: $NFAIL   warnings: $WARNS"
echo
if [ "$NFAIL" -gt 0 ]; then
  printf "  \033[1;31mBusiness-logic contract is broken - fix before merging.\033[0m\n"
  exit 1
fi
printf "  \033[1;32mBusiness-logic contract intact.\033[0m\n"
