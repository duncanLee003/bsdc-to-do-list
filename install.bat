
@echo off
setlocal

title BSDC To-Do List - Installer
color 0B

echo.
echo ==========================================
echo       BSDC TO-DO LIST INSTALLER
echo ==========================================
echo.

set "REPO_URL=https://github.com/duncanLee003/bsdc-to-do-list.git"

:: Project and database details
set "PROJECT_NAME=bsdc-to-do-list"
set "DB_NAME=bsdc_to_do_list"
set "SQL_FILE=bsdc_to_do_list_db_v1.sql"



echo Checking GitHub repository URL...

if "%REPO_URL%"=="YOUR_GITHUB_REPOSITORY_URL" (
    echo.
    echo ERROR: You need to add your GitHub repository URL.
    echo.
    echo Edit install.bat and replace the placeholder.
    echo.
    pause
    exit /b 1
)

echo GitHub URL configured.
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
    echo.
    echo ERROR: XAMPP was not found on C: or D:.
    echo Please install XAMPP first.
    echo.
    pause
    exit /b 1
)

echo XAMPP installation found at %XAMPP_DIR%!
echo.



echo Checking Git installation...

where git >nul 2>&1

if errorlevel 1 (
    echo.
    echo ERROR: Git was not found.
    echo Please install Git before continuing.
    echo https://git-scm.com/downloads
    echo.
    pause
    exit /b 1
)

echo Git is installed!
echo.


set "PROJECT_DIR=%XAMPP_DIR%\htdocs\%PROJECT_NAME%"

echo Project location:
echo %PROJECT_DIR%
echo.



if exist "%PROJECT_DIR%" (
    echo ERROR: The project folder already exists.
    echo.
    echo Existing folder:
    echo %PROJECT_DIR%
    echo.
    echo To continue with a fresh installation,
    echo rename or move the existing project folder.
    echo Do not delete it unless you have a backup.
    echo.
    pause
    exit /b 1
)



echo Downloading BSDC To-Do List from GitHub...
echo.

git clone "%REPO_URL%" "%PROJECT_DIR%"

if errorlevel 1 (
    echo.
    echo ERROR: The project could not be downloaded.
    echo Check your internet connection and GitHub URL.
    echo.
    pause
    exit /b 1
)

echo.
echo Project downloaded successfully!
echo.



echo Checking database SQL file...

if not exist "%PROJECT_DIR%\db\%SQL_FILE%" (
    echo.
    echo ERROR: The database SQL file could not be found.
    echo.
    echo Expected location:
    echo %PROJECT_DIR%\db\%SQL_FILE%
    echo.
    pause
    exit /b 1
)

echo SQL file found!
echo.



echo Starting MySQL...

if not exist "%XAMPP_DIR%\mysql_start.bat" (
    echo.
    echo ERROR: MySQL startup file was not found.
    echo.
    pause
    exit /b 1
)

start "" /min "%XAMPP_DIR%\mysql_start.bat"

echo.
echo Waiting for MySQL...

set "attempts=0"

:WAIT_FOR_MYSQL

"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "SELECT 1;" >nul 2>&1

if not errorlevel 1 goto MYSQL_READY

set /a attempts+=1

if %attempts% GEQ 15 (
    echo.
    echo ERROR: MySQL failed to start.
    echo Please check XAMPP for errors.
    echo.
    pause
    exit /b 1
)

timeout /t 1 /nobreak >nul

goto WAIT_FOR_MYSQL

:MYSQL_READY

echo MySQL is running!
echo.



echo Checking whether the database already exists...

"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -N -e "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME='%DB_NAME%';" > "%TEMP%\bsdc_db_check.txt"

if errorlevel 1 (
    echo.
    echo ERROR: Could not check the database.
    echo.
    pause
    exit /b 1
)

set "DB_EXISTS="

set /p DB_EXISTS=<"%TEMP%\bsdc_db_check.txt"

del "%TEMP%\bsdc_db_check.txt"

if "%DB_EXISTS%"=="%DB_NAME%" goto DATABASE_EXISTS

goto CREATE_DATABASE



:DATABASE_EXISTS

echo.
echo Database already exists!
echo Skipping database import to protect existing data.
echo.

goto START_APACHE


:CREATE_DATABASE

echo.
echo Database does not exist.
echo Creating database...

"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE %DB_NAME%;"

if errorlevel 1 (
    echo.
    echo ERROR: Could not create the database.
    echo.
    pause
    exit /b 1
)

echo Database created successfully!
echo.

echo Importing SQL file...

"%XAMPP_DIR%\mysql\bin\mysql.exe" -u root "%DB_NAME%" < "%PROJECT_DIR%\db\%SQL_FILE%"

if errorlevel 1 (
    echo.
    echo ERROR: Database import failed.
    echo.
    pause
    exit /b 1
)

echo Database imported successfully!
echo.



:START_APACHE

echo Starting Apache...

if not exist "%XAMPP_DIR%\apache_start.bat" (
    echo.
    echo ERROR: Apache startup file was not found.
    echo.
    pause
    exit /b 1
)

start "" "%XAMPP_DIR%\apache_start.bat"

timeout /t 5 /nobreak >nul



echo.
echo ==========================================
echo       INSTALLATION COMPLETE!
echo ==========================================
echo.
echo BSDC To-Do List has been installed.
echo.
echo Application address:
echo http://localhost/bsdc-to-do-list/
echo.
echo You can now register or log in.
echo.
echo For future use, run start.bat.
echo.

start "" "http://localhost/bsdc-to-do-list/"

pause
exit /b 0
