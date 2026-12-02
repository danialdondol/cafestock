# CaféStock — AI Usage Log

**Owner:** Fatin (Member 5)
**Created:** 3 December 2026
**Updated:** 3 December 2026

The project brief asks for an honest record of how much of this project was written with AI
assistance. Not to police anyone — to make sure the work is understood by the person who signs
their name to it. A pull request nobody can explain is a liability at the demo.

---

## The target

**Roughly 60% human, 40% AI**, counted per pull request, not per line of code.

| Band | Reading |
| --- | --- |
| 0–25% | Fine. The AI helped with a snippet or a message |
| 25–50% | On target — this is where the project should sit |
| 50–70% | Acceptable if the person can explain every part of it |
| 70%+ | Discuss it. Not an accusation: is this something you could rebuild from memory? |

The number that matters is not the percentage. It is the question **"can you explain this line?"**
If the answer is no, the merge waits, whatever the tally says.

---

## How to count a pull request

1. Open the pull request on GitHub.
2. Read the **AI assistance used** section of the template. The author ticks one box and writes
   what the AI did — *"drafted the ProfileController validation"*, *"suggested the SQL for the
   filter"*, *"nothing, wrote it myself"*.
3. Estimate the share of the code in that PR the box describes. Round to the nearest 10%.
4. Add one row to the weekly table below.
5. If the box is empty, ask the author in the group chat. Do not guess and do not leave it blank —
   an empty box in the final table looks worse than an honest 50%.

**What counts as AI use:** pasted code, generated scaffolding, a rewritten paragraph, a SQL
query you ran as given, a bug fix you would not have found alone.

**What does not:** reading a documentation page, searching Stack Overflow, asking a classmate,
following a tutorial, using the IDE's autocomplete for a variable name.

---

## Weekly tally

One line per week. The percentage is the average of that week's pull requests, weighted by PR
size only if it changes the answer.

| Week starting | PRs merged | PRs with AI use | Average AI share | Note |
| --- | --- | --- | --- | --- |
| 23 Nov 2026 | 5 | | | Project scaffold, README, conventions, PR template |
| 30 Nov 2026 | 2 | | | Migrations and demo seeder; docs skeleton and introduction |
| 7 Dec 2026 | | | | |
| 14 Dec 2026 | | | | |
| 21 Dec 2026 | | | | |
| **Project total** | | | | |

---

## Pull request register

Prefilled from the commits currently on `develop` and on open branches. **Blank cells are to be
filled from the GitHub pull request, not from memory.** One row per PR; if two commits arrived in
one squash-merged PR, they share the row.

| # | Date | Member | PR / branch | What it does | AI used? | AI share | Can they explain it? |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | 23 Nov | Danial | `develop` | Laravel 10 scaffold, initial commit | | | |
| 2 | 23 Nov | Danial | — | PR template and `CONVENTIONS.md` | | | |
| 3 | 23 Nov | Danial | — | Replace the README with a setup guide | | | |
| 4 | 30 Nov | Danial | — | Remove the stale `password_resets` migration | | | |
| 5 | 30 Nov | Danial | — | Correct requirements: PHP 8.3, Chrome | | | |
| 6 | 30 Nov | Danial | — | Four migrations: categories, suppliers, ingredients, stock records | | | |
| 7 | 30 Nov | Danial | — | Demo seeder: 5 categories, 3 suppliers, 15 ingredients, 20 stock records | | | |
| 8 | 30 Nov | Danial | — | Reassign modules between members | | | |
| 9 | 2 Dec | Danial | — | Add the front-end asset build step to the setup guide | | | |
| 10 | 3 Dec | Fatin | `docs/foundation` | Docs folder, report skeleton, introduction (a) | | | |
| 11 | 3 Dec | Fatin | `docs/foundation` | ERD figure and section (c) explanation | | | |
| 12 | 3 Dec | Fatin | `docs/foundation` | `test-cases.md`, `user-manual.md`, this log | | | |
| 13 | | Fatin | `feature/profile` | Account profile page: show, edit, update | | | |
| 14 | | Ali | — | Layout, navbar, badges, dashboard | | | |
| 15 | | Nazmi | — | Ingredients CRUD, search, filters, status rule | | | |
| 16 | | Ammar | — | Suppliers, stock in/out, stock log, PDF export | | | |

> Rows 1–12 are in the git history already. Rows 13–16 are the modules still in progress — add
> the date and the PR number when they merge.

---

## Per member

Filled in at the end of the project from the register above. The percentages are the share of
that member's merged code, not the share of their working hours.

| Member | Area | Merged PRs | Average AI share | Comment |
| --- | --- | --- | --- | --- |
| 1. Danial | Backend lead, database, authentication, categories | | | |
| 2. Ali | Interface, layout, badges, dashboard | | | |
| 3. Nazmi | Ingredients, search, filters, status rule | | | |
| 4. Ammar | Suppliers, stock movement, PDF | | | |
| 5. Fatin | Docs, tests, profile page, slides | | | |

---

## Notes for the report

The report does not need a table of percentages per person. One short paragraph is enough, and it
should say three things:

1. What AI was used for — drafting, explaining errors, suggesting validation rules, writing the
   first version of a test table.
2. What it was **not** allowed to decide — business rules (the seven-day window, the low-stock
   boundary, what happens when a category is still in use), and test results. Those came from
   the team and from the database.
3. What it cost — the first draft of `ProfileController` had to be corrected twice, and the test
   table needed real rows deleted before it could be trusted. A paragraph saying AI saved
   everything and one saying it was useless are both untrue; the honest version is more useful
   and reads better.

Keep the prompts themselves in the shared note as the project guide asks — they are the evidence
behind the numbers above.
