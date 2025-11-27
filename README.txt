Role-based PHP app (SQLite) instructions

How to run:
1. Ensure PHP 7.4+ is installed.
2. Extract the zip to a folder exposed by your web server, or use PHP built-in:
   php -S localhost:8000 -t /path/to/role_app
3. Visit http://localhost:8000 in your browser.

Pre-seeded users:
- dataentry / pass123 / Data Entry
- director / pass123 / Director
- officer / pass123 / Officer
- add_director / pass123 / Additional Director
- asst_director / pass123 / Assistant Director
- finance / pass123 / Finance Officer

Notes:
- Uploaded files are stored in the uploads/ directory.
- Database is data/app.db (SQLite).
