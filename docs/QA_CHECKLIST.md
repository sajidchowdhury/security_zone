# QA click-through checklist

Walk the relevant sections in a browser after every UI change, on the staging
copy. The smoke test (`scripts/staging/smoke_test.sh`) proves the business logic
still works; this checklist proves the screens still *work for a human*.

Mark a row `[x]` in your PR description when you have verified it.

---

## After every UI change (2 minutes)

- [ ] Page fits at 1366px and 1920px without horizontal scrolling
- [ ] Every input still shows the label that belongs to it
- [ ] Tab key moves through the form in a sensible order; focused field is visible
- [ ] Required-field errors appear next to the field, not only as a pop-up
- [ ] Success / error feedback is visible without scrolling
- [ ] Print view (invoice copy / challan) still fits one page width
- [ ] Nothing overlaps the sidebar when the window is narrow

## Login & session

- [ ] `login/New` renders; wrong password shows the error message and stays on login
- [ ] Correct login lands on the dashboard with the user's name in the sidebar
- [ ] Sidebar shows only the menus this user has permission for
- [ ] Log out returns to login; pressing Back does not reopen the app

## Setup masters

- [ ] Supplier Setup: create → list shows it with mobile; edit → form is pre-filled
- [ ] Customer Setup: create (Retail and Wholesale) → appears in list
- [ ] Product Setup: create → appears in the list; the product now appears in
      **Local-Purchase → Select Product** and **Sales Entry**
- [ ] Employee Profile: create with all required fields; missing NID / mobile is rejected
- [ ] User Management: create a user, block and un-block them
- [ ] Bank / Mobile Banking / Account Head: create one of each

## Purchase

- [ ] Local-Purchase/New: Select Product shows product + category + model
- [ ] Selecting a product fills last purchase price / sales price / warranty
- [ ] Add Cart without serial number is rejected with a message
- [ ] Add Cart: item appears in the cart with line total; subtotal updates
- [ ] Transport / VAT change the invoice total live
- [ ] Select Supplier shows `mobile - name`; Previous Due updates for that supplier
- [ ] Complete Purchase with Pay Now = 0: success, invoice copy opens, cart empties
- [ ] Complete Purchase with Pay Now > 0: success; the payment appears in Supplier Payment history
- [ ] Complete Purchase without supplier or bill number is rejected
- [ ] Editing an existing purchase (`sales/Local-Purchase/<id>`) loads its items and supplier

## Sales

- [ ] Sales Entry: search a serial number that is in stock → price and stock show
- [ ] Add to cart; subtotal, discount, transport and VAT calculate correctly
- [ ] New customer can be created inline from the sales screen
- [ ] Complete sale with and without payment; challan copy prints

## Inventory

- [ ] Opening Stock: add item → Final Data → stock report shows it
- [ ] FG Stock Report shows correct quantities after the purchase and sale above

## Accounting

- [ ] Expense: cash expense saves; **Bank without account** is rejected with a clear message
- [ ] Supplier Payment: pay the supplier created above → supplier due decreases
- [ ] Customer Receive: receive from a customer → customer due decreases
- [ ] Income: save an income entry
- [ ] Cash / bank / mobile balances on the dashboard reflect the entries above

## Reports

- [ ] Sales Record, Purchase Record, Stock Report, Profit & Loss all render for today's date range
- [ ] Supplier Due / Customer Due reports list the parties created above
- [ ] Ledger Statement renders for a ledger head

## Health

- [ ] `system_check.php` shows **All checks passed** (or a known, accepted list)

---

## Sign-off template

```
UI change: <branch / PR>
Smoke test: PASS (N/N)
Checklist sections walked: <section names>
Screenshots: <links>
Open issues: <none / list>
```
