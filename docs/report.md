# CaféStock — Project Report

**Course:** IMS566
**Group:** 4A
**Date:** 30 november 2026

> **Note to whoever compiles this file:** every block starting with
> `> **OWNER:**` is an instruction for the team, not part of the report.
> Delete all of them before the final PDF export. Search the file for
> `OWNER` to find them all.

---

## Who writes what

| Section | Content | Owner | Needed by |
| --- | --- | --- | --- |
| a) | Introduction | **Fatin** | — |
| b) | GitHub Repository Link | Danial | — |
| c) | Entity-Relationship Diagram | Danial | — |
| d) | System Requirements | Danial | — |
| e) | User Interface Overview | Ali | — |
| f) | Features and Functionalities | Danial, Nazmi & Ammar | — |
| g) | Workflow of Form | Ammar | — |
| h) | Team Roles and Contributions | **Fatin** | — |
| i) | Contact Information | **Fatin** | — |
| j) | Conclusion and Reflection | **Fatin** | — |

Fill in the *Needed by* column in week one and send this table to the group
chat. A date beside a name is the difference between a report and a panic.

---

## a) Introduction

### a.1 Background

A café kitchen keeps a small number of ingredients — flour, milk, coffee
beans, sugar, chocolate syrup — but the amount of work that goes into
tracking them is not small. Most small cafés still record their stock in a
notebook or a spreadsheet that only one person understands. Quantities are
written down after a delivery and then half-forgotten.

Two things go wrong repeatedly. First, an ingredient runs out in the middle
of service because nobody noticed the bag at the back of the shelf was
already empty. Second, ingredients pass their expiry date and are only
discovered when they are thrown away. Both problems cost money, and both are
caused by information that exists somewhere but is not visible at the moment
someone needs it.

CaféStock was built to make that information visible. It is a small web
application that records what a café has in stock, how much is left, and
when each item expires — and shows the problems on the screen before anyone
has to go and count boxes.

### a.2 Problem Statement

The current manual approach has three weaknesses:

1. **No single source of truth.** Stock is written in a notebook, on a
   whiteboard and in one person's memory. Nobody can answer "how much milk
   do we have?" without walking to the storeroom.
2. **Expiry dates are easy to miss.** A date written on a bag is only useful
   if somebody reads it. Nothing prompts staff to check.
3. **No history of movement.** When a quantity looks wrong, there is no
   record of what went in or out, so the cause cannot be found.

### a.3 Objectives

The project aims to:

1. Provide a single place to record every ingredient with its category,
   supplier, quantity, low-stock level and expiry date.
2. Automatically flag ingredients that are expired, expiring within seven
   days, or below their low-stock level, using colour-coded status badges.
3. Record stock in and stock out transactions and update the ingredient
   quantity automatically, refusing transactions that are invalid.
4. Let staff find ingredients quickly through search and filters by name,
   category, supplier and status.
5. Summarise the current situation on a dashboard and produce a printable
   PDF copy of the stock list.

### a.4 Scope

**In scope:** user registration and login; full add, view, edit and delete
for categories, suppliers and ingredients; a stock log for stock in and
stock out; status badges; search and filtering; a dashboard with totals; and
PDF export of the stock list.

**Out of scope:** sales and point-of-sale, payment processing, supplier
ordering, multi-branch or multi-tenant support, a mobile application, and
integration with real supplier systems. CaféStock tracks ingredients, not
money and not customers.

### a.5 Target Users

The system is designed for two kinds of user in one small café: **kitchen
staff**, who record deliveries and usage during the day and need the task to
take seconds rather than minutes, and the **café owner or manager**, who
checks the dashboard and the stock list to decide what to reorder and to see
what is about to be wasted.

### a.6 Project Context

CaféStock is a university group project developed by five members, each
responsible for one part of the system. It is built with Laravel 10 and MySQL
on the server side and Bootstrap 5 for the interface, and is developed and
tested in Google Chrome. All data in the system is demonstration data.

---

## b) GitHub Repository Link

> **OWNER: Danial.** Paste the repository URL and describe the branch layout
> — `main` holds reviewed work only, `develop` is the integration branch,
> features arrive by pull request with squash-merge. Mention the folder
> structure and anything a reader needs to find the code.

---

## c) Entity-Relationship Diagram

> **OWNER: Danial.** Diagram supplied by Danial. The explanation below was
> drafted from it — confirm the wording before the final export.

![CaféStock Entity Relationship Diagram — five entities: Categories, Suppliers, Ingredients, Stock Records and Users, joined by four one-to-many relationships](screenshots/erd.png)

*Figure 1: Entity Relationship Diagram for CaféStock.*

CaféStock stores its data in five tables. **Categories** (id, name) and
**Suppliers** (id, name, phone) are simple reference tables that exist so an
ingredient can be grouped and traced back to whoever supplied it.
**Ingredients** (id, name, unit, quantity, low_stock_level, expiry_date,
category_id, supplier_id) is the centre of the diagram: every ingredient
belongs to exactly one category and one supplier, which is why both columns
are foreign keys pointing into those tables. **Stock Records** (id,
ingredient_id, user_id, type, amount, reason, recorded_at) holds one row per
movement of stock, and **Users** (id, name, email, password) holds the
accounts that may log in.

The four relationships are all one-to-many. One category contains many
ingredients, but each ingredient has a single category; the same holds for
suppliers. One ingredient collects many stock records, forming a history
rather than a snapshot. One user can create many stock records, which is what
makes it possible to see who took an item out of the store. The framework's
own supporting tables — migrations, password reset tokens and failed jobs —
are omitted, since they hold no application data.

Two design decisions are worth stating. First, the ingredient's **current
quantity is stored on the ingredients table**, while stock records are
history: recording a movement updates the quantity rather than recomputing it
from the log, which keeps the list page fast. Second, **status is not stored
anywhere**. Expired, expiring soon, low stock and normal are calculated at
read time from `expiry_date` compared with today, and `quantity` compared
with `low_stock_level`. This matters because a badge has to change by itself
as days pass, without anything being written to the database. The
low-stock level is kept per ingredient rather than as one global number,
because a bag of flour and a bottle of syrup are not reordered at the same
threshold.

---

## d) System Requirements

> **OWNER: Danial.** Two tables: hardware (laptop specification) and software
> (PHP version, Composer, MySQL, Laragon, browser). State the PHP version
> exactly — the project is pinned to 8.3 and will not run on 8.4. Add the
> installation steps or point to the README.

---

## e) User Interface Overview

> **OWNER: Ali.** Walk through the screens in the order a user meets them:
> login, register, dashboard, ingredient list, forms, stock log. A screenshot
> for each, with a caption and two or three sentences on what the screen is
> for and why it is laid out that way.

---

## f) Features and Functionalities

> **OWNERS: Danial (categories), Nazmi (ingredients, search, status badges),
> Ammar (suppliers, stock log, PDF). One sub-heading per module. Under each:
> what the user can do, what validation applies, and any business rule.
> Say explicitly who wrote which sub-heading.**
>
> Status badges go under Ingredients — Nazmi decides the status, Ali only
> draws the colour.

---

## g) Workflow of Form

> **OWNER: Ammar.** The path of one form submission from click to database
> and back: form → route → validation → controller → model → database →
> redirect with a success or error message. Use the ingredient create form as
> the worked example, and a flow diagram plus one or two code excerpts.

---

## h) Team Roles and Contributions

> **OWNER: Fatin.** Ask each member for two or three bullets describing what
> they actually built. Do not summarise other people's work from memory.

| Member | Role | Contributions |
| --- | --- | --- |
| 1. Danial | Backend lead and project manager | Repository and branch protection; database design and all four migrations; demo seeder; authentication; categories module; PR reviews |
| 2. Ali | Interface and navigation | Wireframes and brand style; shared layout; navbar and footer; reusable partials; status badges; dashboard; shared edit and delete interactions |
| 3. Nazmi | Ingredients | Full CRUD; the status rule; search and filters; validation |
| 4. Ammar | Suppliers | Full CRUD; stock in and out; automatic quantity update; stock log and filters; PDF export; workflow diagrams |
| 5. Fatin | Documentation and testing | Report; user manual; slides; test cases and bug reports; account profile page; screenshots; AI usage log |

---

## i) Contact Information

> **OWNER: Fatin.** Agree with the team on one support channel before writing
> this — an email address, a WhatsApp number or a class representative.
> Inventing a personal phone number that nobody monitors is worse than
> naming a shared address.

| Purpose | Contact |
| --- | --- |
| Technical support | ______________________ |
| Bug reports and feedback | ______________________ |
| Project repository | https://github.com/danialdondol/cafestock |

---

## j) Conclusion and Reflection

> **OWNER: Fatin.** The conclusion summarises what was built and whether the
> objectives in section (a) were met. The reflection is five short paragraphs,
> one per member, collected in the group chat — not written by you. They are
> supposed to sound like five different people, because they are.

### j.1 Conclusion

(to be written at the end of the project)

### j.2 Individual Reflections

**Danial** — (collected from Danial)

**Ali** — (collected from Ali)

**Nazmi** — (collected from Nazmi)

**Ammar** — (collected from Ammar)

**Fatin** — (your own)
