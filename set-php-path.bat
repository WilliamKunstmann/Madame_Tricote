@echo off
REM Permanently set XAMPP PHP first in PATH before Symfony starts
setx PATH "C:\xampp\php;%PATH%" /M

echo.
echo ============================================
echo XAMPP PHP has been set as default for this system.
echo Please restart your terminal and run: symfony server:start --no-tls
echo ============================================
pause
