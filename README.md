# GF Culinary Helpdesk Ticket System

Simple web application for GF Culinary employees to submit, track, update, and delete helpdesk tickets using Native PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap 5.

## Features

- **Ticket List:** Displays submitted tickets in a table with Ticket ID, Subject, Category, Status, Created Date, and Action (Edit / Delete). Clicking a subject opens a detail view with the full description.
- **Create Ticket:** Validates Subject, Category (`Hardware`, `Software`, `Network`, `Others`), and Description on both client and server. Every new ticket automatically receives status `Open`, an auto-incremented Ticket ID, and the current timestamp.
- **Edit Ticket:** Updates Subject, Category, Description, and Status (`Open`, `In Progress`, `Closed`).
- **Delete Ticket:** Opens a confirmation modal displaying the ticket ID and subject before permanently deleting the record via a CSRF-protected `POST` request.
- **Search by Subject:** Filters tickets by matching text in the Subject column.
- **Status Filter:** Filters tickets by `All`, `Open`, `In Progress`, or `Closed`.
- **Status Color Indicators:** Green (`Open`), Yellow (`In Progress`), and Red (`Closed`), paired with text labels and distinct shape markers.
- **Pagination & Ticket Totals:** Displays total ticket counts, per-status counts, and paginated results (8 tickets per page) while preserving active search and status filters.
- **Responsive Layout:** Desktop 6-column table, tablet 2-column grid, and single-column stacked cards on mobile with no horizontal overflow.

## Requirements

- PHP 8.0 or newer with `pdo_mysql` extension enabled
- MySQL 5.7+ or MariaDB 10.4+ (included with XAMPP or Laragon)
- A modern web browser

## Installation Steps

### 1. Place the Project Files

Copy the project folder into your local web server root, or run it directly with PHP's built-in server:

- **XAMPP:** `C:\xampp\htdocs\Tugas_GFC`
- **Laragon:** `C:\laragon\www\Tugas_GFC`
- **Built-in PHP Server:** Keep the folder anywhere on disk.

### 2. Import the Database

1. Start **MySQL** (via XAMPP Control Panel, Laragon, or your local MySQL service).
2. Open **phpMyAdmin** (usually `http://localhost/phpmyadmin`) or a MySQL CLI client.
3. Import `database/helpdesk.sql`. This creates the `gfc_helpdesk` database, the `tickets` table, and 12 sample helpdesk tickets.

Using MySQL CLI:

```bash
mysql -u root < database/helpdesk.sql
```

### 3. Configure Database Connection

Open `config/database.php` and verify the default credentials match your local MySQL setup:

- Host: `127.0.0.1`
- Port: `3306`
- Database: `gfc_helpdesk`
- Username: `root`
- Password: `""` (empty by default for XAMPP/Laragon)

You can also override these using environment variables: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS`.

### 4. Run the Application

- **With XAMPP Apache:** Start Apache and visit `http://localhost/Tugas_GFC/`
- **With Laragon:** Visit `http://tugas_gfc.test` or `http://localhost/Tugas_GFC/`
- **With PHP Built-in Server:** Run the command below from the project root, then open `http://127.0.0.1:8080`:

```bash
php -S 127.0.0.1:8080
```

If using XAMPP's bundled PHP directly on Windows:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8080
```

## Project Structure

```text
Tugas_GFC/
├── index.php              # Main ticket list, search, status filter, pagination, and modals
├── actions/
│   ├── create.php         # Handles POST ticket creation (forces default status Open)
│   ├── update.php         # Handles POST ticket updates
│   └── delete.php         # Handles POST ticket deletion
├── config/
│   └── database.php       # PDO MySQL database connection
├── includes/
│   ├── helpers.php        # Validation, HTML escaping, CSRF tokens, flash messages, URL helpers
│   └── modals.php         # Bootstrap 5 modals (Create, Edit, Detail, Delete Confirmation)
├── assets/
│   ├── css/
│   │   └── style.css      # GF Culinary theme overrides on top of Bootstrap 5
│   └── js/
│       └── app.js         # Modal data binding, client-side validation, loading states
├── database/
│   └── helpdesk.sql       # MySQL schema and sample ticket data export
└── README.md              # Setup and usage instructions
```
