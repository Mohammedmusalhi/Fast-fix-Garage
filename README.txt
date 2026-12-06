Fast Fix Garage - Task 2-3 database import

These SQL files are reconstructed from the SQL schema and test-data pages in your uploaded Task 2-3 PDF.

IMPORTANT:
1. Connect your SQL client to the Railway MySQL service.
2. Select the existing Railway database shown by MYSQLDATABASE (usually the database named 'railway').
3. Run schema.sql first, then data.sql.
4. schema.sql drops and recreates the Fast Fix Garage tables. Only run it on a fresh/empty project database; it will erase existing tables with these names.
5. Do not share MYSQLPASSWORD publicly.

Expected sample checks after import:
- loyalty_category: 3 rows
- customer: 8 rows
- vehicle: 9 rows
- invoice: 12 rows
- invoice 26-00457 should have total_due 85.050 OMR.
