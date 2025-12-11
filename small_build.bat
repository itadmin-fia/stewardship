@echo off

setlocal

REM Get the current date string
set "currentDate=%date%"

REM Extract year, month, and day based on common US date format (MM/DD/YYYY)
REM Adjust the substring positions if your system's date format is different
for /f "tokens=1-3 delims=/" %%a in ("%currentDate%") do (
    set "month=%%a"
    set "day=%%b"
    set "year=%%c"
)

REM Ensure month and day have leading zeros if single-digit
if "%month:~0,1%"==" " set "month=0%month:~1%"
if "%day:~0,1%"==" " set "day=0%day:~1%"

REM Construct the YYYYMMDD format
set "formattedDate=%year%%month%%day%"

:: Define the original file name and its extension
set "zipArchiveName=stewardship-%formattedDate%-sm.zip"

:: Move the file
move ".env" "..\"
if exist "..\.env" (
    echo .env moved to parent directory.
) else (
    echo Error: Could not move .env. Exiting.
    goto :eof
)

:: Move the vendor directory
move "vendor" "..\vendor"
if exist "..\vendor" (
    echo vendor moved to parent directory.
) else (
    echo Error: Could not move vendor. Exiting.
    goto :eof
)

:: Move the node_modules directory
move "node_modules" "..\node_modules"
if exist "..\node_modules" (
    echo node_modules moved to parent directory.
) else (
    echo Error: Could not move node_modules. Exiting.
    goto :eof
)

if exist "..\%zipArchiveName%" (
    DEL "..\%zipArchiveName%"
    echo Cleaned file "%zipArchiveName%".
)

:: Zip the renamed file
:: Replace "C:\Program Files\7-Zip\7z.exe" with the actual path to 7z.exe if not in PATH
"C:\Program Files\7-Zip\7z.exe" a -tzip "..\%zipArchiveName%" "..\stewardship"

if exist "..\%zipArchiveName%" (
    echo Stewardship successfully zipped into "%zipArchiveName%".
) else (
    echo Error: Could not create zip archive "%zipArchiveName%".
)

move "..\.env" .
if exist ".env" (
    echo .env moved to current directory.
) else (
    echo Error: Could not move .env. Exiting.
    goto :eof
)

:: Move the vendor directory
move "..\vendor" "vendor"
if exist "vendor" (
    echo vendor moved to current directory.
) else (
    echo Error: Could not move vendor. Exiting.
    goto :eof
)

:: Move the node_modules directory
move "..\node_modules" "node_modules"
if exist "node_modules" (
    echo node_modules moved to current directory.
) else (
    echo Error: Could not move node_modules. Exiting.
    goto :eof
)

pause