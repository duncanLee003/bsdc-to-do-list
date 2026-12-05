::IF THE SCRIPT BREAKS, open xampp, run apache and mysql then copy and paste this link into browser "localhost/bsdc-to-do-list/"

@echo off
title BSDC To-Do List starting up


echo BSDC To-Do List starting up

echo checking if xampp is installed.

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
    echo ERROR: XAMPP wasn't found on C: or D: drive so please check if it's installed.
    pause
    exit /b
)

::continue running the rest of script when its found, % inserts location to variable
echo XAMPP found at %XAMPP_DIR%

echo starting MySQL so please dont close window

if not exist "%XAMPP_DIR%\mysql_start.bat" (
    echo ERROR: MySQL startup file wasn't found??
    pause
    exit /b
)

::start mysql batch file in a minimal window to keep it running in background
start "" /min "%XAMPP_DIR%\mysql_start.bat"



echo MYSQL is running
echo starting Apache so please dont close

if not exist "%XAMPP_DIR%\apache_start.bat" (
    echo ERROR: Apache startup file wasnt found?
    pause
    exit /b
)

::starts the apache batch file, starting apache
start "" "%XAMPP_DIR%\apache_start.bat"

echo wait for Apache
::wait for 5 secs to let it start
timeout /t 5 /nobreak >nul


echo Opening BSDC To-Do List Web Application in the default browser.

start "" "http://localhost/bsdc-to-do-list/"


pause


