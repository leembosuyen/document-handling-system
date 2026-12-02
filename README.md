# Document Handling System

A web application where users can register, log in, and upload,
search, download and delete their own documents. Each user can
only see their own files.

Built as my SYP (Semester Year Project).

## Tech stack
- Laravel (PHP framework)
- Livewire (interactive pages without writing much JavaScript)
- Tailwind CSS (styling)
- MySQL (database, running through XAMPP)

## Features
- User registration and login with hashed passwords
- Logout and protected pages
- Upload documents with a title, category and description (up to 10 MB)
- Document list with search, download and delete
- Private file storage with an ownership check on downloads

## Planned features
- Real statistics on the dashboard
- Edit document details
- Category filter
- Admin role

## How to run
1. Clone the repository
2. composer install
3. Copy .env.example to .env and set your database details
4. php artisan key:generate
5. php artisan migrate
6. npm install
7. npm run dev (keep this running)
8. php artisan serve (in a second terminal)
9. Open http://127.0.0.1:8000

## Author
Your Name
