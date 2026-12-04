
@echo off
title BSDC To-Do List Launcher

echo =====================================
echo     BSDC TO-DO LIST LAUNCHER
echo =====================================
echo.

echo Checking XAMPP installation...

set "XAMPP_DIR="

if exist "C:\xampp\mysql\bin\mysql.exe" (
    set "XAMPP_DIR=C:\xampp"
)

if exist "D:\xampp\mysql\bin\mysql.exe" (
    set "XAMPP_DIR=D:\xampp"
)

if not defined XAMPP_DIR (
    echo ERROR: XAMPP was not found on C: or D:.
    echo Please check that XAMPP is installed.
    pause
    exit /b
)

echo XAMPP found at %XAMPP_DIR%!
echo.

echo Starting MySQL...

if not exist "%XAMPP_DIR%\mysql_start.bat" (
    echo ERROR: MySQL startup file was not found.
    pause
    exit /b
)

start "" /min "%XAMPP_DIR%\mysql_start.bat"

echo Waiting for MySQL...

set "attempts=0"

:WAIT_FOR_MYSQL
"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "SELECT 1;" >nul 2>&1

if not errorlevel 1 goto MYSQL_READY

set /a attempts+=1

if %attempts% GEQ 15 (
    echo ERROR: MySQL failed to start.
    echo Please check XAMPP for errors.
    pause
    exit /b
)

timeout /t 1 /nobreak >nul
goto WAIT_FOR_MYSQL

:MYSQL_READY
echo MySQL is running!
echo.

echo Starting Apache...

if not exist "%XAMPP_DIR%\apache_start.bat" (
    echo ERROR: Apache startup file was not found.
    pause
    exit /b
)

start "" "%XAMPP_DIR%\apache_start.bat"

echo Waiting for Apache...
timeout /t 5 /nobreak >nul

echo.
echo Opening BSDC To-Do List...

start "" "http://localhost/bsdc-to-do-list/"

echo.
echo =====================================
echo       APPLICATION STARTED
echo =====================================
echo.

pause
