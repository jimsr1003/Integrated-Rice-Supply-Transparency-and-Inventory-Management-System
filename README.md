Rice MS — PHP port

Quick steps to import the supplied SQL and run locally on XAMPP:

1. Place this project under `C:\xampp\htdocs\RICE_MS`.
2. Start Apache + MySQL from XAMPP control panel.
3. Import the SQL dump using phpMyAdmin or run the included script:

   php scripts/import_sql.php

   If running the script fails, ensure DB credentials in `includes/db.php` match your XAMPP values.

4. Visit http://localhost/RICE_MS/ and log in using seeded accounts:
   - admin@example.com (admin) — password: demo123
   - supplier@example.com, farmer@example.com — password: demo123

Notes:
- Database settings use `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables if set; otherwise defaults match common XAMPP setups.
- If you prefer phpMyAdmin, import `database_dump.sql` directly.
