@echo off
cd /d C:\Users\pthe9314\Downloads\Technical Assignment\Technical Assignment\TechnicalAssignment
php artisan queue:work redis --queue=orders --tries=3 --timeout=90
