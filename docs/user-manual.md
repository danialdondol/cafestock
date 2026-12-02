# CaféStock — User Manual

**Version:** 0.1 (work in progress — see the verification table below)
**For:** kitchen staff and the café owner
**Last updated:** 3 December 2026
**Written by:** Fatin (Member 5)

CaféStock keeps track of the ingredients in a café kitchen: how much is left, what is running
low, and what is about to expire. It is a web application — there is nothing to install on the
computer in the kitchen, only a browser.

---

## Before you start

| You need | Notes |
| --- | --- |
| Google Chrome | The application is tested in Chrome. Others usually work, but Chrome is what we support |
| The address of the system | Your manager gives you this — for the demo it is `http://cafestock.test` |
| An account | Either one someone made for you, or you register your own (section 2) |

> **This is a training copy.** The data in it is fake and can be reset at any time. Nothing you
> break here costs anyone money.

---

## Verification status

The manual must be followed on a clean setup before it is handed in — if a step does not work,
the manual is wrong. Sections below are marked with the date they were last walked through on a
fresh `migrate:fresh --seed`. A section with no date has **not** been checked yet.

| Section | Checked on | Checked by |
| --- | --- | --- |
| 1. Logging in | | |
| 2. Registering | | |
| 3. Finding your way around | | |
| 4. Dashboard | | |
| 5. Categories | | |
| 6. Suppliers | | |
| 7. Ingredients | | |
| 8. Stock in and out | | |
| 9. Stock log | | |
| 10. Exporting a PDF | | |
| 11. Your account | | |
| 12. Logging out | | |

---

## 1. Logging in

Every page except the login and register screens needs an account. If you open a page without
logging in, CaféStock sends you to the login screen and you come back to where you were.

1. Open Chrome and type the address your manager gave you.
2. The login screen appears. Type your **email address** in the first box.
3. Type your **password** in the second box. It is hidden as you type — that is normal.
4. Click **Login**.
5. The dashboard appears (section 4). Your name is now in the top right corner.

![The CaféStock login screen with the email and password boxes](screenshots/login.png)

*Figure 1: The login screen.*

**If the password is wrong**, the message *"These credentials do not match our records"*
appears above the form, and you stay on the login screen. Nothing is locked or broken — check
the email spelling first, then the password, then ask for a reset. The message is deliberately
the same whether the email or the password was wrong, so nobody can use it to find out who has
an account.

**If you have forgotten the password**, ask the manager to change it for you, or change it
yourself once you are logged in (section 11).

Demo account for testing:

| | |
| --- | --- |
| Email | `demo@cafestock.test` |
| Password | `cafestock123` |

---

## 2. Registering a new account

Register only if nobody has made an account for you.

1. On the login screen, click **Register** underneath the form.
2. Type your **name** — this is what appears in the top right corner and on the stock records
   you create, so use the name your colleagues know you by.
3. Type your **email address**. It must not already be in use.
4. Type a **password** of at least **8 characters**, then the same password again in the
   **Confirm Password** box.
5. Click **Register**.

![The registration screen with the four fields](screenshots/register.png)

*Figure 2: The registration screen.*

You are logged in straight away and the dashboard opens.

**If the form refuses**, the reason is written under the offending box:

| Message | What to do |
| --- | --- |
| *The email has already been taken* | That email has an account. Log in instead, or ask the manager |
| *The password must be at least 8 characters* | Use a longer password |
| *The password confirmation does not match* | Type the same password in both password boxes |
| *The email field is required* | A field was left empty — the message names it |

---

## 3. Finding your way around

Everything is reachable from the bar across the top of every page.

![The top bar after logging in, with the module links on the left and the account menu on the right](screenshots/navigation.png)

*Figure 3: The navigation bar.*

| On the bar | Opens |
| --- | --- |
| **CaféStock** (the name on the left) | The main page |
| **Dashboard** | The summary screen (section 4) |
| **Ingredients** | The ingredient list (section 7) |
| **Categories** | Categories (section 5) |
| **Suppliers** | Suppliers (section 6) |
| **Stock Log** | Every stock movement (section 9) |
| Your **name** on the right | A small menu: **My Account**, **Logout** |

The same bar appears on every page, so you are never more than one click from the ingredient
list. On a narrow screen, the bar collapses into a ☰ button.

---

## 4. The dashboard

The dashboard is the first screen after logging in, and the screen the owner looks at to decide
what to reorder.

![The dashboard showing the total counts and the recent stock movements](screenshots/dashboard.png)

*Figure 4: The dashboard.*

1. Log in. You land on the dashboard.
2. Read the top row — three totals:
   - **Total ingredients** — how many different ingredients are recorded.
   - **Low stock** — how many are at or below their low-stock level.
   - **Expiring soon** — how many expire within the next seven days.
3. Below the totals is the **recent activity** list: the five most recent stock movements, with
   the ingredient, whether it came in or went out, the amount, and who recorded it.
4. Click any ingredient name in that list to open it.

The totals are live. After you record a stock out, reload the page and the number changes.

---

## 5. Categories

Every ingredient belongs to one category — Dairy, Dry Goods, Bakery, Beverages, Sweeteners in
the demo data. Categories exist so the ingredient list can be filtered and so it is obvious at a
glance what kind of thing is running out.

### 5.1 See the list

1. Click **Categories** on the top bar.
2. The list shows each category's name and how many ingredients use it.

![The category list](screenshots/category-list.png)

*Figure 5: The category list.*

### 5.2 Add a category

1. Click **Add Category** (top right of the list).
2. Type the name, for example `Frozen`.
3. Click **Save**.
4. You return to the list with a green message at the top, and the new category is in it.

The name must be unique — `Dairy` can only exist once. If you try a name that exists, the form
comes back with *"The name has already been taken"* and nothing is saved.

### 5.3 Change a category

1. Click **Edit** on the row you want to change.
2. Change the name.
3. Click **Save**.

Every ingredient in that category moves with it — nothing is disconnected, because the
ingredients point at the category, not at its name.

### 5.4 Delete a category

1. Click **Delete** on the row.
2. Confirm in the box that appears.

**A category that still has ingredients cannot be deleted.** CaféStock refuses and says so,
because deleting it would leave those ingredients belonging to nothing. Move the ingredients to
another category first, or delete the ingredients.

---

## 6. Suppliers

A supplier is who you buy an ingredient from — useful when something needs reordering and
nobody remembers the number.

1. Click **Suppliers** on the top bar.

![The supplier list](screenshots/supplier-list.png)

*Figure 6: The supplier list.*

2. The list shows each supplier's name and phone number.
3. **Add** — click **Add Supplier**, type the name and the phone number, click **Save**. The name
   must be unique; the phone number may be left empty.
4. **Edit** — click **Edit**, change the name or phone number, click **Save**. The change shows
   immediately on every ingredient supplied by them.
5. **Delete** — click **Delete** and confirm. A supplier that still supplies an ingredient
   cannot be deleted; reassign or delete that ingredient first.

---

## 7. Ingredients

This is the module you will use most. It holds one row per ingredient, with how much is left,
what it should not drop below, and when it expires.

### 7.1 See the list

1. Click **Ingredients** on the top bar.

![The ingredient list with status badges and pagination](screenshots/ingredient-list.png)

*Figure 7: The ingredient list.*

2. Each row shows the name, category, supplier, quantity and unit, expiry date, and a coloured
   status badge (section 7.2).
3. The rows are paged. Use **Next**, **Previous** or the page numbers underneath the table.

### 7.2 What the badges mean

| Badge | Colour | Meaning | What to do |
| --- | --- | --- | --- |
| **Expired** | Red | The expiry date has passed | Check the shelf and throw it out, then record a stock out |
| **Expiring soon** | Yellow | Expires within the next seven days | Use it first |
| **Low stock** | Orange | The quantity is below the level set for that ingredient | Add it to the next order |
| *(no badge)* | — | Plenty left, and not expiring soon | Nothing |

The badges are worked out every time the page loads, from the expiry date and the quantity. You
never set a badge yourself and nothing needs refreshing — a yellow badge turns red on its own
when the date passes.

![Three ingredient rows side by side, one for each badge colour](screenshots/badges.png)

*Figure 8: The three warning badges.*

One ingredient shows one badge. If something is both expired and low on stock, **Expired** is
shown, because it is the more urgent problem.

### 7.3 Search

1. On the ingredient list, type part of a name in the **Search** box — `milk`, not necessarily
   `Milk Powder Full Cream`.
2. Press **Enter** or click **Search**.

The list narrows to anything whose name contains what you typed, ignoring capitals.

If nothing matches, the page says so and offers a way back to the full list. It is not an error.

### 7.4 Filter

Under or beside the search box there are three dropdowns: **Category**, **Supplier** and
**Status**.

1. Choose a value in one or more dropdowns.
2. The list updates. The dropdowns can be combined with each other and with the search box.
3. The filter stays applied when you change page — page 2 shows the same filtered rows, not the
   whole list.
4. Click **Clear** (or **Reset**) to return to the full list.

### 7.5 Open one ingredient

1. Click the ingredient's name in the list.
2. The detail page shows everything recorded about it, with the same badge.

![An ingredient detail page](screenshots/ingredient-detail.png)

*Figure 9: An ingredient detail page.*

### 7.6 Add an ingredient

1. Click **Add Ingredient**.
2. Fill in the form:

![The ingredient form](screenshots/ingredient-form.png)

*Figure 10: The ingredient form.*

| Field | What to type |
| --- | --- |
| **Name** | `Butter`. It must be unique — one row per ingredient |
| **Unit** | How you count it: `kg`, `litre`, `packet`, `tin` |
| **Quantity** | How much you have now, for example `4` |
| **Low stock level** | The quantity that means "reorder". For butter with four blocks a week, `2` is sensible |
| **Expiry date** | From the packaging. Pick it with the date picker |
| **Category** | One of the existing categories |
| **Supplier** | Who you buy it from |

3. Click **Save**.
4. You return to the list with a green message, and the new ingredient is in it with the badge
   its date and quantity earn.

Everything except the two dropdowns is validated: an empty name, a negative quantity, a
non-numeric quantity or a date in the wrong format all come back as a message under the field
and nothing is saved.

### 7.7 Change an ingredient

1. On the list, click **Edit** on the row (or open the ingredient and click **Edit**).
2. Change what is wrong — a new expiry date from a fresh delivery, a corrected low-stock level.
3. Click **Save**.

> **Do not use this form to record stock arriving or leaving.** Editing the quantity here leaves
> no trace of what happened. Use **Stock In** and **Stock Out** (section 8) instead — that is
> what the stock log is for.

### 7.8 Delete an ingredient

1. Click **Delete** on the row.
2. Confirm.

An ingredient that already appears in the stock log cannot simply be deleted, because that would
erase the history of who took stock out. CaféStock refuses and tells you. If you genuinely
recorded something by mistake, ask the manager to remove it from the database.

---

## 8. Recording stock in and stock out

This is the important part: the ingredient list shows *what* is left, the stock log explains
*why* the number changed.

### 8.1 Stock in — a delivery arrived

1. Open the ingredient (click its name) or find it in the list.
2. Click **Stock In**.
3. Type the amount that arrived, for example `12` if you received twelve packets.
4. Type a reason — `Delivery`, or the invoice number. The reason is what your colleague reads
   next week when the number looks odd.
5. Click **Save**.

![The stock in form](screenshots/stock-in-form.png)

*Figure 11: Recording stock in.*

The quantity on the ingredient goes **up** by the amount, and a new line appears in the stock log
with your name and the time.

### 8.2 Stock out — something was used or thrown away

1. Open the ingredient.
2. Click **Stock Out**.
3. Type the amount used, and a reason — `Service`, `Wastage — expired`.
4. Click **Save**.

The quantity goes **down** by the amount, and the stock log records it.

### 8.3 When it refuses

| What you did | What you will see |
| --- | --- |
| Tried to take out more than exists | A message telling you there is not enough stock. **Nothing is changed** — the quantity stays as it was and no log line is written |
| Typed `0` | Rejected: an amount must be more than zero |
| Typed a negative number | Rejected |
| Typed letters | Rejected, with the message under the box |
| Took out exactly what was left | Allowed. The quantity becomes `0`, the ingredient turns **Low stock**, and it stays in the list so you can order more |

If a refusal does not happen — if the quantity goes negative or a log line is written for a
refused request — that is a bug. Note the ingredient name and the time, and report it.

---

## 9. The stock log

1. Click **Stock Log** on the top bar.

![The stock log, newest first, with type filters](screenshots/stock-log.png)

*Figure 12: The stock log.*

2. Every movement is listed newest first, with the ingredient, **in** or **out**, the amount, the
   reason, who recorded it and when.
3. Use the filter to see only one direction — **in** is what has been bought, **out** is what has
   been used or thrown away.
4. The log is a history. Nothing there can be edited or deleted from the screen, on purpose: a
   record of what happened is only worth having if it cannot be quietly changed.

---

## 10. Exporting the PDF

You will want a printed copy for the storeroom wall, or to show the owner without handing over a
laptop.

1. Go to **Ingredients**.
2. Click **Export PDF** (top right of the list).
3. Chrome opens the PDF in a tab, or saves it to your **Downloads** folder.
4. Check the top of the document — the date it was produced should be today's.
5. To print: press **Ctrl + P**, choose **A4**, and check the preview before printing so the
   columns are not cut off.

![The exported PDF open in Chrome](screenshots/pdf-export.png)

*Figure 13: The exported stock list.*

The PDF carries the name, category, supplier, quantity with unit, expiry date and the status of
each ingredient — the same information as the screen.

---

## 11. Your account

You can change your own name, email address and password. You cannot change anyone else's —
that is the manager's job, in the database.

### 11.1 See your account

1. Click your **name** in the top right corner.
2. Choose **My Account**.
3. Your name and email are shown.

![The account page](screenshots/profile.png)

*Figure 14: Your account page.*

### 11.2 Change your name or email

1. On the account page, click **Edit**.
2. Change the name, the email address, or both.
3. Click **Save**.
4. A green message confirms it, and your name in the top right corner changes immediately.

![The account edit form](screenshots/profile-edit.png)

*Figure 15: Changing your details or password.*

The email address must not already belong to another account. If it does, the form comes back
with *"The email has already been taken"* and nothing is saved. Saving with your own current
email unchanged is fine.

If you change your email address, **use the new one the next time you log in**, and tell the
manager so the contact list stays right.

### 11.3 Change your password

1. On the account edit form, type the new password in **New Password**.
2. Type the same password in **Confirm Password**. This catches typos — a mistyped password
   locks you out.
3. Click **Save**.
4. Log out and log in again with the new password to prove it worked.

Rules:

- At least **8 characters**. Longer is better; a short phrase is easier to remember than
  `P@ss1`.
- The two boxes must match.
- **Leave both password boxes empty to keep your current password.** Changing only your name
  will not touch your password.

If the two boxes do not match, or the password is too short, the form comes back with a message
and **nothing** is changed — your old password still works.

---

## 12. Logging out

Always log out on the kitchen computer: it is shared.

1. Click your **name** in the top right corner.
2. Click **Logout**.

You return to the main page. Pressing **Back** will not get you into the system again — the next
page you try sends you to the login screen.

---

## 13. Messages you may see, and what they mean

| Message | Reason | What to do |
| --- | --- | --- |
| *These credentials do not match our records* | Email or password wrong | Check both, then ask for a reset |
| *The email has already been taken* | The address is used by another account | Log in, or use a different address |
| *The name field is required* | A required box was empty | Fill it in |
| *The password must be at least 8 characters* | Password too short | Use at least 8 |
| *The password confirmation does not match* | The two password boxes differ | Retype both |
| *Not enough stock to take out that amount* | The stock-out is larger than the quantity | Count what is on the shelf and correct the quantity with **Stock In** if you find more |
| *This category is still used by ingredients* | You tried to delete something in use | Move or delete the ingredients first |
| *The page has expired* | The form was left open too long | Go back, reload, and do it again |
| Nothing happens when I click Save | Usually a field the browser rejected on its own | Look for a message under the field |

---

## 14. If something looks wrong

| Problem | First thing to try |
| --- | --- |
| The page is unstyled, black text on white | The front-end build is missing on this machine — see the README, step 4 |
| A number on the screen is not what you counted on the shelf | Correct it with a stock in or stock out, with the reason `Stock count correction`. Do not edit the quantity silently |
| Your change is not there after saving | Reload the page (Ctrl + R). If it is still missing, it was not saved — report it |
| You are sent back to the login screen | The session timed out, or the browser was restarted. Log in again |
| The page shows a long technical error | Take a screenshot and send it to Fatin with the time, the page and what you clicked |

---

## 15. Words used in this manual

| Word | Meaning |
| --- | --- |
| **Ingredient** | One thing you keep in stock, for example *Milk Powder* |
| **Quantity** | How much of an ingredient you have now, in its unit |
| **Unit** | How an ingredient is counted — kg, litre, packet, tin |
| **Low-stock level** | The quantity, set per ingredient, that means "order more" |
| **Status badge** | The coloured label saying Expired, Expiring soon or Low stock |
| **Stock in** | A delivery arriving; the quantity goes up |
| **Stock out** | Something used or thrown away; the quantity goes down |
| **Stock record / stock log** | The history of every in and out, with who and when |
| **Category** | A group of similar ingredients, for example Dairy |
| **Supplier** | Who you buy an ingredient from |

---

## Appendix — screenshot checklist

Screenshots are saved in `docs/screenshots/` with the file names below. Clear names only —
never `Screenshot (14).png`. Take or retake each one **after** the interface consistency pass and
when no personal data or real names are on screen.

| Figure | File | Page | Taken |
| --- | --- | --- | --- |
| 1 | `login.png` | Login | |
| 2 | `register.png` | Register | |
| 3 | `navigation.png` | Any page, top bar | |
| 4 | `dashboard.png` | Dashboard | |
| 5 | `category-list.png` | Category list | |
| 6 | `supplier-list.png` | Supplier list | |
| 7 | `ingredient-list.png` | Ingredient list | |
| 8 | `badges.png` | One row per badge colour (may be a crop of three rows) | |
| 9 | `ingredient-detail.png` | Ingredient detail | |
| 10 | `ingredient-form.png` | Ingredient create form | |
| 11 | `stock-in-form.png` | Stock in form | |
| 12 | `stock-log.png` | Stock log | |
| 13 | `pdf-export.png` | The exported PDF open in Chrome | |
| 14 | `profile.png` | Account page | |
| 15 | `profile-edit.png` | Account edit form | |

Also needed for the report, not for this manual: `erd.png` (already in place),
`category-form.png`, `supplier-form.png`, `stock-out-form.png`, `login-error.png`,
`empty-search.png`, `delete-confirm.png`.

---

## What is still missing from this manual

Honest list, so nothing is quietly assumed done:

- Sections 5 to 10 describe modules that are not merged into `develop` yet (as of 3 December
  2026). The steps follow `CONVENTIONS.md` and the README; they must be walked through on a clean
  setup once the module lands, and corrected where the real screens differ.
- The screenshots do not exist yet — that is the appendix checklist.
- The message table in section 13 must be compared against the real validation messages; the
  wording there is what the rules imply, not what the code says word for word.
