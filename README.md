# Pokhara University Student Management

A responsive PHP student-management dashboard prototype for Pokhara University. It includes separate overview, student, department, program, report, enrollment, and settings views.

## Features

- Search, filter, and paginate the sample student directory
- Add a student to the current browser session
- View faculty and program-specific student rosters
- Approve or decline sample enrollment applications
- Export student, program, and summary reports as CSV
- Save academic-session and notification preferences in the browser

## Run locally

Install PHP, open a terminal in this folder, and run:

```powershell
php -S localhost:8000
```

Then open <http://localhost:8000>.

## Demo data

This is a front-end prototype. Student records and enrollment decisions use sample data and are not saved to a database; changes to those records reset when the page reloads. Settings are saved in the current browser only.
