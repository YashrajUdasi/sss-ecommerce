@echo off
echo Dropping existing database...
"C:\xampp\mysql\bin\mysql.exe" -u root -e "DROP DATABASE IF EXISTS nexgen_store;"
echo Importing fresh database...
"C:\xampp\mysql\bin\mysql.exe" -u root < "C:\xampp\htdocs\SSS\database.sql"
echo Done! Database imported successfully.
pause
