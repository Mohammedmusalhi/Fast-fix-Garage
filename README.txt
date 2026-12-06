FAST FIX GARAGE - TASKS 4, 5 AND 6

FILES
- db.php             MySQLi database connection
- header.php         Shared page header and navigation
- footer.php         Shared footer
- index.php          Home page
- add_customer.php   Task 4 customer form; category list comes from loyalty_category
- insert.php         Task 4 server-side validation and prepared INSERT
- list.php           Task 5 customer lookup and invoice list
- invoice.php        Task 5 complete invoice display
- style.css          Task 6 external stylesheet and print layout

SETUP IN XAMPP
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Make sure your existing database is named fast_fix_garage and that you have imported your own schema.sql and data.sql from Task 2/3 into MariaDB.
3. Copy this entire folder into C:\xampp\htdocs\ (or copy its contents into C:\xampp\htdocs\fast_fix_garage\).
4. If your database name/user/password is different, edit db.php.
5. Open http://localhost/fast_fix_tasks_4_6/ (or the folder name you chose) in your browser.

IMPORTANT COMPATIBILITY NOTES
- This code follows the LDM in your Task 2-3 document: customer(id_customer, customer_name, phone, address, id_category), loyalty_category(id_category, category_name, discount_pct), vehicle(id_vehicle, plate, make, model, model_year, id_customer), invoice(...), invoice_labour(...), invoice_part(...), mechanic, service, part and garage.
- Your current LDM defines id_customer as a manually supplied INT primary key, not AUTO_INCREMENT. insert.php therefore generates the next ID from MAX(id_customer) + 1. If you later change the column to AUTO_INCREMENT, update insert.php accordingly.
- The phone validation accepts an Omani 8-digit mobile number beginning with 7 or 9, optionally preceded by 968. Adjust the regular expression if your lecturer expects a different phone format.
- Invoice line amounts and totals are calculated from the historical prices/rates saved on each invoice line and the historical discount/VAT percentages saved on the invoice. The current catalogue prices and current loyalty category percentage are not used to rewrite old invoices.
- list.php lists all invoices for all vehicles owned by the selected customer, consistent with your CDM relationship CUSTOMER owns VEHICLE and VEHICLE billed on INVOICE.

TESTING
1. Open Add customer. Try a valid customer, then try the same name and phone again; the second attempt should be rejected.
2. Try a missing name, invalid phone or missing loyalty category; the server should reject the submission.
3. Open Customer invoices and search for 205317. Your sample invoice 26-00457 should appear.
4. Click 26-00457. The invoice should show Hamad Al-Balushi, Toyota Corolla 2018, plate 4521 AB, labour 48.000 OMR, parts 42.000 OMR, discount 10%, VAT 5%, and total due 85.050 OMR.
5. Search for an unknown customer ID; a friendly message should appear instead of a PHP warning.
6. Use Print invoice to print or save the invoice as PDF.

SECURITY
- All database values originating from forms are passed through MySQLi prepared statements.
- Values printed into HTML are escaped with htmlspecialchars.
- Server-side validation is performed in insert.php; HTML required attributes are only an additional convenience.
