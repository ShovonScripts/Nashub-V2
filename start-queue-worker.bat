@echo off
REM NasHub Queue Worker — Start script for Windows (XAMPP)
REM Run this in a terminal window to process queued jobs (emails, etc.)
REM Leave the terminal open — closing it stops the worker.

echo Starting NasHub queue worker...
echo Processing jobs from: database queue
echo.
echo Press Ctrl+C to stop the worker.
echo.

php artisan queue:work --sleep=3 --tries=3 --max-time=3600

pause
