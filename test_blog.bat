@echo off
echo Testing blog page...
curl -s http://localhost:8000/blog > blog_test.html
echo Blog page saved to blog_test.html
echo Checking for errors...
findstr /C:"SQLSTATE" blog_test.html
if %ERRORLEVEL% EQU 0 (
    echo ERROR: Database error found!
) else (
    echo SUCCESS: No database errors found
)
echo.
echo Checking for blog content...
findstr /C:"Tin tức" blog_test.html
if %ERRORLEVEL% EQU 0 (
    echo SUCCESS: Blog content found
) else (
    echo WARNING: No blog content found
)
