@echo off
REM Set XAMPP PHP as the primary PHP
set PATH=C:\xampp\php;%PATH%

REM Verify we're using the right PHP
echo Checking PHP version:
php -v

REM Navigate to project directory
cd /d "C:\Users\Utilisateur\OneDrive\Bureau\Cours Sup 2025\Stage\madame_tricote"

REM Start Symfony server
echo Starting Symfony server with XAMPP PHP...
symfony server:start --no-tls
