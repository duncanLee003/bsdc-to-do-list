
@echo off
title BSDC To-Do List starting up


echo BSDC To-Do List starting up

echo Checking if xampp is installed..

::set variable empty for now
set "XAMPP_DIR="    

::checks if xampp is installed on C or D drive, if so store in variable

if exist "C:\xampp\mysql\bin\mysql.exe" (
    set "XAMPP_DIR=C:\xampp"
)

if exist "D:\xampp\mysql\bin\mysql.exe" (
    set "XAMPP_DIR=D:\xampp"
)

::if not, show error and closes
if not defined XAMPP_DIR (
    echo ERROR: XAMPP wasn't found on C: or D: so please check if it's installed.
    pause
    exit /b
)

::continue running the rest of script when its found, % inserts location to variable
echo XAMPP found at %XAMPP_DIR%


echo Starting MySQL.. Please don't close window

if not exist "%XAMPP_DIR%\mysql_start.bat" (
    echo ERROR: MySQL startup file wasn't found.
    pause
    exit /b
)

::start mysql batch file in a minimal window to keep it running in background
start "" /min "%XAMPP_DIR%\mysql_start.bat"



::-------dont delete this bit, helps to wait on slower devices like my laptop and stops a forever loop after 15 attempts ;_;

echo Waiting for MySQL... Please don't close window
set "attempts=0"

::runs a test, maybe set root password but not? 
:WAIT_FOR_MYSQL
"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "SELECT 1;" >nul 2>&1

::proceed to next step when connection has been successful
if not errorlevel 1 goto MYSQL_READY

set /a attempts+=1

::checks for 15 times, if it fails it shows error

if %attempts% GEQ 15 (
    echo ERROR: MySQL failed to start.
    echo Please check XAMPP for errors.
    pause
    exit /b
)

timeout /t 1 /nobreak >nul
goto WAIT_FOR_MYSQL

::-----





:MYSQL_READY
echo MySQL is running!


echo Starting Apache... Please don't close window

if not exist "%XAMPP_DIR%\apache_start.bat" (
    echo ERROR: Apache startup file wasn't found.
    pause
    exit /b
)

::starts the apache batch file, starting apache
start "" "%XAMPP_DIR%\apache_start.bat"

echo Waiting for Apache... Please don't close window
::wait for 5 secs to let it start
timeout /t 5 /nobreak >nul


echo Opening BSDC To-Do List Web Application in the default browser.

start "" "http://localhost/bsdc-to-do-list/"

::tired

pause
