RAILWAY FIX FOR FAST FIX GARAGE

1. Upload Dockerfile to the ROOT of the existing GitHub repository (same level as index.php).
2. Replace the existing db.php with the db.php in this folder.
3. Commit both changes to the main branch. Railway should automatically rebuild using the Dockerfile.
4. In the same Railway project, add a MySQL database: Project canvas -> + Add -> Database -> MySQL.
5. In the Fast-fix-Garage PHP service, open Variables and add references to the MySQL service variables:
   MYSQLHOST     = ${{MySQL.MYSQLHOST}}
   MYSQLPORT     = ${{MySQL.MYSQLPORT}}
   MYSQLUSER     = ${{MySQL.MYSQLUSER}}
   MYSQLPASSWORD = ${{MySQL.MYSQLPASSWORD}}
   MYSQLDATABASE = ${{MySQL.MYSQLDATABASE}}
   Replace "MySQL" in the references with the exact name of your database service if it is named differently.
6. Redeploy if it does not redeploy automatically.

IMPORTANT: A new Railway MySQL database starts empty. Import your existing project schema and data into it before testing customer and invoice pages. Do not paste database passwords into GitHub or share them in screenshots.

The reported error is caused by missing PHP mysqli extension. The Dockerfile installs mysqli and pdo_mysql. The updated db.php uses Railway's MYSQL* variables rather than localhost when deployed.
