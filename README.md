# CPIT 405 - Lab 10

**Student:** Abdullah Alfattani  
**Student ID:** 2338121

Assignment: https://cpit405.gitlab.io/labs/lab-10/

Implements power(base, exponent) by exponentiation by squaring, the Person / Professor class diagram, and SHOW DATABASES through PDO.

The homework is a complete auto-parts order application based on Lab 4. All parts are stored in MariaDB. Form actions point to controllers, and all database SQL/connections are in models. Product and Order models each manage one table. PHP and JavaScript files begin with the student's name and ID.

## Files

```text
2338121_abdullah-cpit405-lab-assignment3/
  views/                 PHP catalog, order management, assessment, shared views
  controllers/           Form handlers, validation, session/CSRF, view controllers
  models/                PDO connection, product and order models, assessment logic
  css/style.css
  js/                    Reserved for client-side extensions; this lab uses PHP forms
  Documents/
    db-install-statements.sql
    project-sketch.pdf
    project-description.pdf
  config.example.php
evidence/                Actual local screenshots and test results
```

## Run with XAMPP

1. Start MariaDB/MySQL in XAMPP.
2. Import `2338121_abdullah-cpit405-lab-assignment3/Documents/db-install-statements.sql` using phpMyAdmin's Import tab. The script creates the separate `cpit405_lab10` database and sample products; it does not drop existing databases or tables.
3. The sample config uses XAMPP defaults: host `127.0.0.1`, port `3306`, user `root`, empty password. For a different setup, copy `config.example.php` to `config.local.php` and edit your settings. The local config is ignored by Git.
4. From the repository root, run:

```powershell
& 'C:/xampp/php/php.exe' -S 127.0.0.1:4010 -t .
```

5. Open http://127.0.0.1:4010/ . The root redirects to the PHP project.

Alternatively, copy the project folder into `C:/xampp/htdocs/`, start Apache and visit `http://localhost/2338121_abdullah-cpit405-lab-assignment3/`.

Requires PHP 8.0+ with PDO MySQL, mbstring, and (Lab 11) SimpleXML. Tested with PHP 8.0.30 and MariaDB 10.4.32. No Composer or JavaScript package installation is required.

## How to review

- **Catalog & order:** reads real products, validates customer/vehicle input, creates an order using the server's price.
- **Manage orders:** lists database records, changes Pending/Processing/Completed status, and deletes an order.
- **Lab assessment:** demonstrates each numbered assessment requirement.

## Verification

All PHP files passed syntax validation. Real MariaDB browser tests covered order creation, persistence, status update, deletion, invalid input, CSRF rejection, escaped output and mobile layout. Lab 10's mathematical and inheritance checks passed; Lab 11's JSON/XML parsing, console output, no-reload mutations and request error checks passed. The temporary browser-test orders were removed using the application's own delete handlers. Results and screenshots are in `evidence/`.

## Submission

This repository includes the individual assessment and the homework, the SQL installation/sample data, both required PDFs, and evidence. PHP requires a PHP/MariaDB server; GitHub Pages cannot execute these files. No live public PHP deployment is claimed. Submit the repository link or the project source files according to the course submission portal.
