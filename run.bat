@echo off
REM =====================================================
REM  Double-click this file to start the website.
REM  (Start MySQL from the XAMPP Control Panel first.)
REM  Change the path below if XAMPP is installed somewhere else.
REM =====================================================
cd /d "%~dp0"
start "" http://localhost:8000/login.php
"C:\xampp\php\php.exe" -S localhost:8000
pause
