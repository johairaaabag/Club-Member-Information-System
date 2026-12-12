# Club Member Information System

A basic PHP + MySQL (PDO) CRUD system for a recreation club's member records (contact details, interest group, and membership level). Records are stored in one MySQL table and can be created, listed, viewed, edited, and deleted.

## Requirements

Local PHP server with PDO MySQL support and a MySQL database (for example, XAMPP with Apache and MySQL running).

## Database

Database name: `club_member_db`
Main table: `members`

## Setup

1. Place the `club-member-system` folder in the local web server's document root (for XAMPP: `C:\xampp\htdocs\`).
2. Import `database.sql` (for example, open `http://localhost/phpmyadmin/`, choose **Import**, select `database.sql`, then click **Import** / **Go**). The file drops and recreates the `members` table, so re-importing always restores the three sample records.
3. Set local credentials and the database name in `config.php`. The defaults are host `127.0.0.1`, database `club_member_db`, username `root`, and an empty password; change them only if your local MySQL setup is different.
4. Open the local URL below.

## Local URL

http://localhost/club-member-system/index.php

## Features

Create, list, view, edit, delete, and case-specific validation.

## Validation Rules (create and edit)

- All five fields are required; values containing only spaces are rejected.
- Member Number: maximum 30 characters. Full Name, Email Address, Interest Group: maximum 100 characters.
- Email Address is checked in PHP with `filter_var($email, FILTER_VALIDATE_EMAIL)`.
- Membership Level is a dropdown (1, 2, 3, or 4) and is checked again in PHP; any other value is rejected.

## Files

- `config.php` — database settings, the PDO connection (`$pdo`), shared layout and validation helpers (CSS is embedded here)
- `index.php` — lists records with Add New, View, Edit, and Delete links
- `create.php` — empty form on GET; validates and inserts on POST
- `view.php` — shows all fields of one record
- `edit.php` — filled form on GET; validates and updates only the selected ID on POST
- `delete.php` — confirmation on GET; deletes only after a POST confirmation
- `database.sql` — database, table, and three fictional sample records
- `README.md` — this file

## Sample Records

- MEM-001 — Angela Flores — angela@gmail.com — Photography — 1
- MEM-002 — Marga Reyes — morgan@gmail.com — Hiking — 2
- MEM-003 — Casey Lim — casey@gmail.com — Chess — 3

## Suggested Checks

1. Create the sample member (MEM-001) and confirm it appears in the list and detail page.
2. Edit the email and membership level; confirm the same record ID is updated.
3. Submit `not-an-email` or membership level `5`; confirm PHP rejects the input.
4. Open Delete and click Cancel; the record remains. Confirm Delete and the record disappears from the list.
