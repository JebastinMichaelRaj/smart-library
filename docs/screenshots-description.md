# Page layouts and expected output

Signed-in pages share one layout: a dark green **sidebar** on the left (library name, role-specific links, user name and *Sign out*), a **top bar** with the page title and dark-mode button, and the content area. Below 900 px the sidebar slides in from a menu button. Messages appear as **toasts** at the bottom right.

Static captures of four pages are in `docs/samples/` and open directly in a browser (links and forms are inactive). Their dates reflect the day they were captured.

## Sign in (`login.php`)
Centered card with username and password. Empty fields are highlighted; wrong credentials show a red message.

## Dashboard (`admin/index.php`) — sample: `samples/dashboard.html`
- Four stat cards: *Total books* (copies and titles), *Books issued*, *Overdue items* (red when above zero), *Fines collected* (with this month and outstanding)
- Bar chart of loans over 14 days, and the five most borrowed titles
- Overdue list with *Return* buttons, and the ten latest activities

## Catalog, staff (`admin/books.php`) — sample: `samples/catalog-search-results.html`
Filter bar (keyword, category, author, availability, sort, archived) above a table of cover, title and author, ISBN, category, shelf, available/total badge and *Issue / Edit / Delete* buttons. Results refresh while typing. The sample searches "orwell" and shows two books.

## Add / edit book (`admin/book_form.php`)
Two-column form with cover file chooser and preview. Errors are listed at the top and beside fields.

## Authors & Categories (`admin/taxonomy.php`)
Two cards with an add box and a renameable list; *Delete* appears only for unused entries.

## Issue Book (`admin/issue.php`)
Left: member and book type-ahead fields with eligibility notes, issue date and computed due date. Right: checks and rules.

## Issue receipt (`receipt.php?type=issue&id=…`) — sample: `samples/issue-receipt.html`
Library name, number `ISS-000000`, member, book, ISBN, issue date, due date, issuing staff, daily fine reminder and *Print receipt*.

## Loans & Returns (`admin/returns.php`)
Searchable table of open loans with *On loan*, *Due today* or *Overdue Nd* badges, and *Return* and *Renew* buttons.

## Process return (`admin/return_book.php?id=…`)
Left: loan details with overdue days and fine, which update when the return date changes. Right: date, condition, notes, payment amount and method.

## Return-with-fine receipt (`receipt.php?type=return&id=…`) — sample: `samples/return-with-fine-receipt.html`
Number `RET-000000`, loan details, return date, overdue days, then fine breakdown, amount paid, balance and status. The sample is 6 days × $0.50 = $3.00, $1.00 paid, $2.00 due, **Partial**.

## Payment receipt (`receipt.php?type=payment&id=…`)
Number `PAY-000000`, payment date and method, the fine, this payment and the balance.

## Reservations (`admin/reservations.php`)
Pending holds grouped by book with queue number, *Ready for pickup* or *Waiting*, and *Issue* / *Cancel*.

## Members (`admin/members.php`, `member_form.php`, `member_view.php`)
Searchable list with loans, unpaid fines and status. The record page shows details, reasons the member is blocked, fine history, payments and loan history.

## Fines (`admin/fines.php`)
Total outstanding, filter bar, and a table with an inline payment form per fine (*Waive* for admins).

## Reports (`admin/reports.php`)
Tabs for *Issued books* and *Overdue*, date filters, *Export CSV* and *Print*. Printing hides navigation and controls.

## Staff Accounts and Settings (`admin/users.php`, `admin/settings.php`)
Admin only. Account table with reset and disable controls plus a create form; settings form with validation.

## My Library (`member/index.php`)
Cards for loans, holds and fines due; tables of current loans (*Renew*) and holds (*Cancel*).

## Member catalog (`member/catalog.php`)
Grid of book cards with cover, author, category, shelf, description, availability and *Place hold*.

## History & Fines (`member/history.php`) and My Account (`account.php`)
Outstanding balance with fine, payment and loan tables; password and contact forms.
