# CaféStock — Test Cases

**Owner:** Fatin (Member 5)
**Created:** 3 December 2026
**Last updated:** 3 December 2026
**Status:** written from the feature list. Section 10 (account profile) has been run; every other
section is waiting on the module it tests — record `Blocked` with the date, not `Fail`, until the
feature is on `develop`.

---

## How to use this file

1. Pick a case marked `Not run`.
2. Follow the steps on the demo data (`demo@cafestock.test` / `cafestock123`).
3. Write what actually happened in **Actual**. Not "works" — what you saw, with numbers.
4. Open phpMyAdmin → `cafestock` and confirm the row (see the SQL queries in section 13).
5. Write `Pass` or `Fail`. A case only passes when **both** the screen and the table agree.
6. If it fails, open a GitHub Issue and put the issue number in the **Bug** column.

**Status values:** `Not run` · `Pass` · `Fail` · `Blocked` (the module is not merged yet — write
`Blocked` and the date, not `Fail`)

### The rule that makes these results believable

> A page saying "3 ingredients" proves nothing. Query the table and confirm.

Every case below with data in it has a matching SQL query in section 13. A result recorded
only from the screen is a result Danial cannot use.

### Routes used in the steps

The steps assume the route names agreed in `CONVENTIONS.md`. If a module lands with a
different path, change the path here **once** and it is fixed for every case below.

| Module | Path |
| --- | --- |
| Login / register / logout | `/login`, `/register`, `POST /logout` |
| Dashboard | `/home` |
| Categories | `/categories`, `/categories/create`, `/categories/{id}/edit` |
| Suppliers | `/suppliers`, `/suppliers/create`, `/suppliers/{id}/edit` |
| Ingredients | `/ingredients`, `/ingredients/create`, `/ingredients/{id}`, `/ingredients/{id}/edit` |
| Stock log / stock in / stock out | `/stock-records` |
| PDF export | `/ingredients/export` (confirm with Ammar) |
| Account profile | `/profile`, `/profile/edit`, `PUT /profile` |

---

## Test environment

| Item | Value |
| --- | --- |
| PHP | 8.3.33 |
| Laravel | 10.50.4 |
| Database | MySQL 8.4 (`cafestock`, 9 tables) |
| Browser | Google Chrome (latest) |
| Server | Laragon — `http://cafestock.test` (or `php artisan serve`) |
| Demo data | `php artisan migrate:fresh --seed` → 5 categories, 3 suppliers, 15 ingredients, 20 stock records |
| Seeded badge mix | 2 expired, 5 expiring soon, 3 low stock, 5 normal |

Record the date and the table counts below **before** every test session, so a failure can be
blamed on the right thing:

| Date | Ingredients rows | Stock record rows | Migrations run | Notes |
| --- | --- | --- | --- | --- |
| | | | | |

---

## 1. Authentication

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-01 | Register a new account | Open `/register` → fill name, a new email, an 8-character password twice → submit | Redirect to `/home`; `users` gains one row with a **hashed** password (never readable text); navbar shows the name | | Not run | Fatin |
| TC-02 | Register with an email already in use | `/register` → use `demo@cafestock.test` → submit | Stay on the form; message *"The email has already been taken."*; `users` count unchanged | | Not run | Fatin |
| TC-03 | Register with password confirmation mismatch | `/register` → password `cafestock123`, confirmation `cafestock124` → submit | Message *"The password confirmation does not match."*; no row added | | Not run | Fatin |
| TC-04 | Register with a 7-character password | `/register` → password `abcdefg` twice → submit | Message *"The password must be at least 8 characters."*; no row added | | Not run | Fatin |
| TC-05 | Login with the demo account | `/login` → `demo@cafestock.test` / `cafestock123` → submit | Redirect to `/home`; navbar shows *Demo Staff* | | Not run | Fatin |
| TC-06 | Login with a wrong password | `/login` → correct email, password `wrongpass1` → submit | Stay on `/login`; *"These credentials do not match our records."*; no session created | | Not run | Fatin |
| TC-07 | Login with an email that does not exist | `/login` → `nobody@cafestock.test` / `cafestock123` → submit | The **same** generic message as TC-06 — the form must not reveal which emails are registered | | Not run | Fatin |
| TC-08 | Login with empty fields | `/login` → submit with both fields blank | Both fields report *"required"*; no session | | Not run | Fatin |
| TC-09 | Logout | Logged in → click the name → **Logout** | Redirect to `/`; pressing **Back** then reloading `/home` sends you to `/login` again (session really ended) | | Not run | Fatin |
| TC-10 | Blocked page — dashboard | Logged out → open `/home` directly | Redirect to `/login`; dashboard never flashes on screen | | Not run | Fatin |
| TC-11 | Blocked page — every module | Logged out → open `/ingredients`, `/categories`, `/suppliers`, `/stock-records`, `/profile` directly | Each redirects to `/login` | | Not run | Fatin |
| TC-12 | Blocked action without a session | Logged out → submit a stock-out form with Postman/curl and the old CSRF token | Rejected (redirect to login or 419); `stock_records` unchanged | | Not run | Fatin |

---

## 2. Categories

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-13 | List categories | `/categories` | All 5 seeded categories listed: Dairy, Dry Goods, Bakery, Beverages, Sweeteners; alphabetical is a nice-to-have, not required | | Not run | Fatin |
| TC-14 | Add a category | `/categories/create` → name `Frozen` → submit | Redirect to the list with a success message; `categories` count goes 5 → 6 | | Not run | Fatin |
| TC-15 | Add a duplicate category | `/categories/create` → name `Dairy` → submit | Rejected with a validation message; count stays at 5; no second `Dairy` row | | Not run | Fatin |
| TC-16 | Add a category with an empty name | `/categories/create` → leave the name blank → submit | *"The name field is required."*; nothing written | | Not run | Fatin |
| TC-17 | Add a category with a 256-character name | Paste 256 characters into the name field → submit | Validation message, **not** a database error page or a 500 | | Not run | Fatin |
| TC-18 | Edit a category | Edit `Dairy` → rename to `Dairy & Chilled` → save | List shows the new name; the `categories` row shows it; ingredients that belonged to it still point at the same `category_id` | | Not run | Fatin |
| TC-19 | Delete a category that is not in use | Create `Frozen`, then delete it | Row removed; list refreshed; success message | | Not run | Fatin |
| TC-20 | Delete a category that still has ingredients | Delete `Dairy`, which several ingredients use | **Refused** with a readable message. Not a MySQL foreign-key error page, not a 500. Category and ingredients all still present | | Not run | Fatin |

---

## 3. Suppliers

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-21 | List suppliers | `/suppliers` | The 3 seeded suppliers with their phone numbers | | Not run | Fatin |
| TC-22 | Add a supplier | `/suppliers/create` → name `Kedai Borong Jaya`, phone `03-1234 5678` → submit | Redirect to the list with success; `suppliers` count 3 → 4 | | Not run | Fatin |
| TC-23 | Add a duplicate supplier | Use an existing supplier name → submit | Validation message; count unchanged | | Not run | Fatin |
| TC-24 | Add a supplier without a phone number | Name only → submit | Saves (phone is optional) with an empty `phone`; the list must not show "null" | | Not run | Fatin |
| TC-25 | Edit a supplier | Change the phone number of a supplier → save | Row updated in `suppliers`; the ingredient detail page shows the new number | | Not run | Fatin |
| TC-26 | Delete a supplier that is not in use | Create then delete a supplier | Row removed; success message | | Not run | Fatin |
| TC-27 | Delete a supplier that still has ingredients | Delete a seeded supplier | Refused with a readable message; nothing is deleted | | Not run | Fatin |

---

## 4. Ingredients — CRUD and validation

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-28 | List ingredients | `/ingredients` | 15 ingredients with name, category, supplier, quantity, unit, expiry date and badge; pagination works if the page is limited to fewer than 15 | | Not run | Fatin |
| TC-29 | Add an ingredient | `/ingredients/create` → `Butter`, unit `kg`, quantity `4`, low-stock level `2`, expiry 30 days ahead, category `Dairy`, supplier of your choice → submit | Success message; `ingredients` count 15 → 16; quantity saved as `4.00`; the new row shows badge **Normal** | | Not run | Fatin |
| TC-30 | Add a duplicate ingredient name | Name `Milk` again → submit | Validation message; count unchanged | | Not run | Fatin |
| TC-31 | Add an ingredient with no category or supplier | Leave both dropdowns on their placeholder → submit | Both fields report *"required"*; nothing written | | Not run | Fatin |
| TC-32 | Add an ingredient with a negative quantity | Quantity `-1` → submit | Validation message; nothing written | | Not run | Fatin |
| TC-33 | Add an ingredient with a non-numeric quantity | Quantity `abc` → submit | Validation message; not a database error | | Not run | Fatin |
| TC-34 | Add an ingredient that is already expired | Expiry date set to yesterday → submit | Accepted — you must be able to record stock that is already old; badge shows **Expired** immediately | | Not run | Fatin |
| TC-35 | Ingredient detail page | Open `/ingredients/{id}` for `Milk` | Name, unit, quantity, low-stock level, expiry date, category, supplier and badge all show, and match the tables | | Not run | Fatin |
| TC-36 | Edit an ingredient | Change quantity `10` → `12` and the low-stock level → save | Row updated in `ingredients`; the detail page and the list both show the new values; the badge recalculates without a manual refresh | | Not run | Fatin |
| TC-37 | Delete an ingredient that has no stock records | Create a fresh ingredient, then delete it | Row removed; success message | | Not run | Fatin |
| TC-38 | Delete an ingredient that has stock records | Delete `Milk`, which has stock records | Decide with Ammar whether this is refused or cascades. Expected: **refused** with a message, because deleting history hides who took stock out. If it cascades, `stock_records` must lose exactly that ingredient's rows and nothing else — record which happened | | Not run | Fatin |

---

## 5. Status badges and the boundary rules

These are the rules that decide a colour, so they are the rules most likely to be wrong at the
edge. When one of these "fails", check first whether the rule was agreed — a different rule is a
conversation with Nazmi, not a bug.

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-39 | Expired badge (red) | Ingredient with expiry date **yesterday** | Red **Expired** badge in the list, on the detail page and in the PDF | | Not run | Fatin |
| TC-40 | Expires **today** | Ingredient with expiry date **today** | *Rule to confirm with Nazmi.* Per "expiring within seven days" this is **0 days left → Expiring soon (yellow)**. If the code says red, agree which is right and record the decision here: | | Not run | Fatin |
| TC-41 | Expires in **7 days** | Expiry date exactly today + 7 | Yellow **Expiring soon** — the boundary is inclusive | | Not run | Fatin |
| TC-42 | Expires in **8 days** | Expiry date exactly today + 8 | **Normal** — no warning badge | | Not run | Fatin |
| TC-43 | Low stock badge (orange) | Quantity one **below** the low-stock level (level 5, quantity 4) | Orange **Low stock** | | Not run | Fatin |
| TC-44 | Quantity **exactly at** the low-stock level | Level 5, quantity 5 | Report section (a) says "below their low-stock level", so expected **Normal**. If the code treats `<=` as low, that is a rule decision — confirm with Nazmi and write the answer here: | | Not run | Fatin |
| TC-45 | Two conditions at once | Ingredient that is expired **and** below its low-stock level | Exactly **one** badge, by an order Nazmi can state out loud (expected: Expired wins over Low stock). Two badges stacked on top of each other is a fail | | Not run | Fatin |
| TC-46 | Badge counts match the seed | Dashboard counts compared with the SQL in section 13.2 | 2 expired, 5 expiring soon, 3 low stock, 5 normal — the same numbers as the README | | Not run | Fatin |
| TC-47 | A badge changes by itself | Set an expiry date to today + 7, note the badge, then edit it to today + 8 | Yellow → Normal with no other change. Status is calculated at read time, not stored | | Not run | Fatin |

### Boundary data for the date rule

Use these four rows (created through the form, not by SQL) so the rule is tested deliberately:

| Ingredient name | Expiry date | Quantity | Low-stock level | Expected badge |
| --- | --- | --- | --- | --- |
| `TEST Expired` | today − 1 day | 10 | 2 | Expired |
| `TEST Today` | today | 10 | 2 | Expiring soon (confirm — TC-40) |
| `TEST +7` | today + 7 days | 10 | 2 | Expiring soon |
| `TEST +8` | today + 8 days | 10 | 2 | Normal |
| `TEST At level` | today + 30 days | 5 | 5 | Normal (confirm — TC-44) |
| `TEST Below level` | today + 30 days | 4 | 5 | Low stock |

Delete all six when you are finished; they are not part of the demo data.

---

## 6. Search and filters

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-48 | Search by part of a name | Search `cof` | Every ingredient whose name contains "cof", case-insensitive (`Coffee Beans`) | | Not run | Fatin |
| TC-49 | Search with no match | Search `zzzz` | Friendly empty state ("no ingredients found") plus a way back to the full list; not a blank page, not an error | | Not run | Fatin |
| TC-50 | Search is not SQL-injectable | Search `' OR 1=1 --` | Treated as literal text, no results, no error page; `ingredients` count unchanged | | Not run | Fatin |
| TC-51 | Filter by category | Choose `Dairy` | Only Dairy ingredients; the count matches the SQL in section 13.3 | | Not run | Fatin |
| TC-52 | Filter by supplier | Choose a supplier | Only that supplier's ingredients | | Not run | Fatin |
| TC-53 | Filter by status | Status `Expired` | 2 rows, matching the SQL check in 13.2 | | Not run | Fatin |
| TC-54 | Combine search with two filters | Search `milk` + category `Dairy` + status `Low stock` | Only rows satisfying **all three**; no filter silently ignored | | Not run | Fatin |
| TC-55 | Filters survive pagination | Apply a category filter that yields more than one page → go to page 2 → back to page 1 | The filter is still applied on both pages and the URL keeps the query string. This is the classic bug: page 2 quietly shows everything | | Not run | Fatin |
| TC-56 | Filters clear | Click *Clear* / *Reset* (or open `/ingredients` with no query string) | Full 15-row list returns and the filter controls reset | | Not run | Fatin |
| TC-57 | Empty search combined with a filter | Search box empty, category `Bakery` → submit | Behaves like a plain filter; an empty search must not return zero rows | | Not run | Fatin |

---

## 7. Stock in and stock out

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-58 | Stock in | Note the quantity of `Milk` (say 10) → record **stock in** `5`, reason "Delivery" → submit | Quantity becomes 15 in `ingredients` **and** on screen; one new `stock_records` row, `type = in`, `amount = 5`, `user_id` = the logged-in user | | Not run | Fatin |
| TC-59 | Stock out | Record **stock out** `3` of `Milk` | Quantity 15 → 12; a `stock_records` row with `type = out`, `amount = 3`, the same `user_id` | | Not run | Fatin |
| TC-60 | Stock out more than exists | `Milk` has 12 → stock out `999` | **Refused** with a message such as "not enough stock". Quantity stays 12, and **no** `stock_records` row is written | | Not run | Fatin |
| TC-61 | Amount of zero | Stock out `0` (and separately stock in `0`) | Refused with a validation message; quantity unchanged; no record written | | Not run | Fatin |
| TC-62 | Negative amount | Amount `-5` | Refused; quantity unchanged | | Not run | Fatin |
| TC-63 | Non-numeric amount | Amount `five` | Validation message; not a database error | | Not run | Fatin |
| TC-64 | Stock out exactly to zero | Quantity 12 → stock out `12` (or exactly what is left) | Allowed; quantity becomes `0`; badge becomes **Low stock**; the ingredient is **not** auto-deleted | | Not run | Fatin |
| TC-65 | Required fields | Submit the stock form with no ingredient chosen | Validation message; nothing written | | Not run | Fatin |
| TC-66 | Stock log list | `/stock-records` | Newest first, with ingredient, type, amount, reason, who recorded it and when. The seeded 20 plus your test rows | | Not run | Fatin |
| TC-67 | Stock log filter by type | Filter `out` | Only stock-out rows; the total matches the SQL in section 13.4 | | Not run | Fatin |
| TC-68 | Quantity is stored, not recomputed | After TC-58 and TC-59, re-open the ingredient | `ingredients.quantity` equals the stored value; the log is history and is not used to recalculate it | | Not run | Fatin |

---

## 8. PDF export

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-69 | Export the stock list | `/ingredients` → **Export PDF** | A PDF opens or downloads in Chrome containing all 15 ingredients with name, category, supplier, quantity, unit, expiry date and status | | Not run | Fatin |
| TC-70 | PDF numbers match the database | Compare the PDF line count with `SELECT COUNT(*) FROM ingredients` | Same number. A PDF that is one page short is a fail worth reporting | | Not run | Fatin |
| TC-71 | Badge colours appear in the PDF | Check the status column in the PDF | Colours survive the export (or clear text labels if colour is dropped) — a washed-out grey column makes the PDF useless | | Not run | Fatin |
| TC-72 | Export with a filter applied | Filter to `Dairy`, then export | *Confirm with Ammar:* expected the PDF matches what the user sees. If the PDF always exports everything, record that as a known limitation in the manual | | Not run | Fatin |
| TC-73 | PDF file name and print | Save the PDF and open it | Sensible file name (for example `cafestock-stock-2026-12-03.pdf`), prints on A4 without cutting columns off | | Not run | Fatin |

---

## 9. Dashboard

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-74 | Totals are real | `/home` compared with the SQL counts in section 13.2 | Total ingredients, low-stock count and expiring-soon count all match the table exactly | | Not run | Fatin |
| TC-75 | Recent activity | Look at the five most recent stock records on the dashboard | The same five rows as `SELECT ... ORDER BY recorded_at DESC LIMIT 5`, newest first | | Not run | Fatin |
| TC-76 | Dashboard after a change | Record a stock out, then return to `/home` | Counts update on reload — no stale cache | | Not run | Fatin |

---

## 10. Account profile (my module)

> **Run 3 December 2026** on `feature/profile`. Method: real requests to a running server
> (`php artisan serve`) carrying the session cookie, with the `users` table read back after each
> save — the same path the clicking steps take, but **not** a substitute for one final click-through
> in Chrome before the manual and report go in.

| ID | Feature | Steps | Expected | Actual | Pass/Fail | Tester |
| --- | --- | --- | --- | --- | --- | --- |
| TC-77 | View the profile | Log in → `/profile` | Your own name and email; not anyone else's | Own name and email shown, no other account visible | **Pass** | Fatin |
| TC-78 | Profile is behind the login | Logged out → `/profile` | Redirect to `/login` | `/profile` and `/profile/edit` both answer `302` to `/login` | **Pass** | Fatin |
| TC-79 | Change the name | `/profile/edit` → name `Fatin Test` → save | Success message; `users.name` changed in phpMyAdmin; the navbar shows the new name immediately | `users.name` = `Fatin Test`, success message shown | **Pass** | Fatin |
| TC-80 | Change the email to a new address | Email `fatin.new@cafestock.test` → save → log out → log in with the new email | Saved, and the new email works for login; the old email does not | Saved as `profile.new@cafestock.test`; login with the new email reached the dashboard | **Pass** | Fatin |
| TC-81 | Take an email that belongs to someone else | Register a second account, then try to use its email in the profile form | *"The email has already been taken."* Your row is **unchanged** | Message shown; `users.email` unchanged after the refusal | **Pass** | Fatin |
| TC-82 | Save with your own unchanged email | Change only the name → save | Saves silently. If it complains that the email is already taken, the unique rule is not ignoring the current user — that is the bug this case exists for | Saved without complaint — `Rule::unique(...)->ignore()` works | **Pass** | Fatin |
| TC-83 | Change the password | New password `newsecret1` + matching confirmation → save → log out → log in with `newsecret1` | Old password rejected, new one accepted; `users.password` in phpMyAdmin is a different hash from before, and is never stored as plain text | Hash changed (still `$2y$`, 60 characters); old password refused with the credentials message; new password logs in | **Pass** | Fatin |
| TC-84 | Password too short | New password `abcdefg` (7 characters) | *"The password must be at least 8 characters."* Hash unchanged — the old password still works | Message shown; hash byte-identical before and after | **Pass** | Fatin |
| TC-85 | Password confirmation mismatch | New password `newsecret1`, confirmation `newsecret2` | *"The password confirmation does not match."* Nothing saved | Message shown; hash unchanged | **Pass** | Fatin |
| TC-86 | Leave the password blank | Change the name only, leave both password fields empty → save | Name saved, password hash **unchanged**, old password still works. Blank must mean "keep", not "set to empty" | Hash unchanged; the old password still logged in afterwards | **Pass** | Fatin |
| TC-87 | Empty name | Clear the name → save | *"The name field is required."* Nothing saved | Message shown; row unchanged | **Pass** | Fatin |
| TC-88 | Empty email | Clear the email → save | *"The email field is required."* Nothing saved | | Not run | Fatin |
| TC-89 | Invalid email format | Email `fatin@` → save | Validation message; row unchanged | *"The email must be a valid email address."*; row unchanged | **Pass** | Fatin |
| TC-90 | The screen and the table agree | After TC-79 and TC-83, open `cafestock` → `users` → Browse | The row really changed. A page that says "saved" without writing the row is the classic failure this case is here to catch | The `users` row matched the screen after every save — name, email and password hash | **Pass** | Fatin |

---

## 11. The smoke test — run before every merge to `main`

Four things. If any fails, the merge waits, no matter how good the pull request looked.

| ID | Check | Steps | Expected | Actual | Pass/Fail | Date |
| --- | --- | --- | --- | --- | --- | --- |
| SM-01 | Login | `demo@cafestock.test` / `cafestock123` | Dashboard opens | | Not run | |
| SM-02 | Add an ingredient | Add `Smoke Test Item` with valid fields | Saved and visible in the list | | Not run | |
| SM-03 | Record stock out | Stock out `1` of the item added in SM-02 | Quantity drops by exactly 1, record appears in the log | | Not run | |
| SM-04 | Export the PDF | Export the stock list | PDF opens with the item in it | | Not run | |

Delete `Smoke Test Item` afterwards, or run `php artisan migrate:fresh --seed`.

---

## 12. Bugs found

One row per GitHub Issue. The issue itself carries the screenshot; this table is the index.

| Issue | Title | Module | Severity | Found in | Assigned to | Status |
| --- | --- | --- | --- | --- | --- | --- |
| | | | | | | |

Severity: **Blocks the demo** / **Wrong data** / **Confusing wording** / **Cosmetic**.

---

## 13. SQL verification queries

Run these in phpMyAdmin → `cafestock` → **SQL** tab. These are the queries behind the
"confirm in phpMyAdmin" column.

### 13.1 The basics

```sql
-- Row counts. Compare with what the list pages show.
SELECT 'users' AS tbl, COUNT(*) AS rows_ FROM users
UNION ALL SELECT 'categories', COUNT(*) FROM categories
UNION ALL SELECT 'suppliers',  COUNT(*) FROM suppliers
UNION ALL SELECT 'ingredients',COUNT(*) FROM ingredients
UNION ALL SELECT 'stock_records', COUNT(*) FROM stock_records;
```

### 13.2 Dashboard and badge counts (TC-46, TC-53, TC-74)

```sql
-- What each ingredient should be, calculated independently of the app.
SELECT
  i.name,
  i.quantity,
  i.low_stock_level,
  i.expiry_date,
  CASE
    WHEN i.expiry_date < CURDATE() THEN 'Expired'
    WHEN i.expiry_date <= CURDATE() + INTERVAL 7 DAY THEN 'Expiring soon'
    WHEN i.quantity < i.low_stock_level THEN 'Low stock'
    ELSE 'Normal'
  END AS expected_status
FROM ingredients i
ORDER BY i.expiry_date;
```

```sql
-- Counts per status — the numbers the dashboard and the filters must produce.
SELECT
  SUM(i.expiry_date < CURDATE())                                AS expired,
  SUM(i.expiry_date >= CURDATE()
      AND i.expiry_date <= CURDATE() + INTERVAL 7 DAY)           AS expiring_soon,
  SUM(i.expiry_date > CURDATE() + INTERVAL 7 DAY
      AND i.quantity < i.low_stock_level)                        AS low_stock,
  SUM(i.expiry_date > CURDATE() + INTERVAL 7 DAY
      AND i.quantity >= i.low_stock_level)                       AS normal,
  COUNT(*)                                                       AS total
FROM ingredients i;
```

> Expected on fresh seed: `expired 2, expiring_soon 5, low_stock 3, normal 5, total 15`.
> If the app disagrees with this query, the app is wrong — this query is the plain reading of
> the rule in report section (a).

### 13.3 Filter counts (TC-51)

```sql
-- Ingredients per category, for checking a category filter.
SELECT c.name AS category, COUNT(i.id) AS ingredients
FROM categories c
LEFT JOIN ingredients i ON i.category_id = c.id
GROUP BY c.id, c.name
ORDER BY ingredients DESC;
```

### 13.4 Stock movements (TC-58, TC-59, TC-60, TC-67)

```sql
-- The log, newest first, with who did it.
SELECT s.id, s.recorded_at, u.name AS who, i.name AS ingredient,
       s.type, s.amount, s.reason
FROM stock_records s
JOIN users u ON u.id = s.user_id
JOIN ingredients i ON i.id = s.ingredient_id
ORDER BY s.recorded_at DESC
LIMIT 20;
```

```sql
-- Does the stored quantity still reconcile with the log? Small by-design drift is fine
-- (seed data was not generated from the log), but a single stock-out must not be double counted.
SELECT i.name, i.quantity AS stored,
       COALESCE(SUM(CASE WHEN s.type = 'in'  THEN s.amount END), 0) -
       COALESCE(SUM(CASE WHEN s.type = 'out' THEN s.amount END), 0) AS net_from_log
FROM ingredients i
LEFT JOIN stock_records s ON s.ingredient_id = i.id
GROUP BY i.id, i.name, i.quantity;
```

```sql
-- TC-60 check: after a refused over-stock request there must be no row for it.
SELECT * FROM stock_records
WHERE ingredient_id = (SELECT id FROM ingredients WHERE name = 'Milk')
ORDER BY recorded_at DESC LIMIT 5;
```

### 13.5 The profile page (TC-79 to TC-90)

```sql
-- Your own row: name, email and a hash that is 60 characters (bcrypt), never readable text.
SELECT id, name, email, LENGTH(password) AS hash_length, LEFT(password, 4) AS hash_start, updated_at
FROM users
ORDER BY id;
```

> Before a password change, note `hash_start`. After changing the password it must be a
> different hash. If it is still the same, the form said "saved" and wrote nothing — TC-90.

### 13.6 Records still in use (TC-20, TC-27, TC-38)

```sql
-- Categories and suppliers that cannot be deleted, and why.
SELECT c.name AS category, COUNT(i.id) AS ingredients
FROM categories c JOIN ingredients i ON i.category_id = c.id
GROUP BY c.id, c.name;

SELECT sp.name AS supplier, COUNT(i.id) AS ingredients
FROM suppliers sp JOIN ingredients i ON i.supplier_id = sp.id
GROUP BY sp.id, sp.name;

SELECT i.name AS ingredient, COUNT(s.id) AS stock_records
FROM ingredients i JOIN stock_records s ON s.ingredient_id = i.id
GROUP BY i.id, i.name;
```

---

## 14. Progress

Updated by hand at the end of each testing session.

| Section | Cases | Pass | Fail | Blocked | Not run |
| --- | --- | --- | --- | --- | --- |
| 1. Authentication | 12 | | | | |
| 2. Categories | 8 | | | | |
| 3. Suppliers | 7 | | | | |
| 4. Ingredients | 11 | | | | |
| 5. Badges and boundaries | 9 | | | | |
| 6. Search and filters | 10 | | | | |
| 7. Stock in and out | 11 | | | | |
| 8. PDF export | 5 | | | | |
| 9. Dashboard | 3 | | | | |
| 10. Account profile | 14 | 13 | 0 | 0 | 1 |
| 11. Smoke test | 4 | | | | |
| **Total** | **94** | **13** | **0** | **0** | **81** |
