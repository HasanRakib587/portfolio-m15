# Laravel Assignment Project Module 15

This Laravel project demonstrates a simple end-to-end workflow including Blade templating, database migrations, form submission with session handling, and file uploads with cookies.

---

# 📺 Demo

You can watch a full walkthrough of the project here:  
[👉 Project Showcase Video](https://youtu.be/bl5CDG1AS6Q)

## 🚀 Installation & Setup

1. **Clone or create project**

```bash
   composer create-project laravel/laravel laravel-assignment
```

2. **Configure environment**
   Open the .env file and update database credentials:

```bash
APP_NAME="LaravelAssignment_15"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_m15
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false
```

3. **Generate key**

```bash
php artisan key:generate
```

4. **Run migrations**

```bash
php artisan migrate
```

5. **Create storage symlink (for file uploads)**

```bash
php artisan storage:link

```

6. **Serve application**

```bash
php artisan serve
```

Now open http://127.0.0.1:8000

# 📂 Project Structure

### Blade Layouts & Partials

The provided Bootstrap template has been converted into reusable Blade files.
A master layout (resources/views/layouts/master.blade.php) defines the base HTML structure, with partials for the header and footer.
Individual pages extend this master layout to maintain consistency.

### Migrations & Database

The database schema is created through Laravel migrations.
Running php artisan migrate will generate all required tables, including the sessions table for database-backed sessions.

### Form & Submission Flow

A form is available at /form. It accepts:

-   Name
-   Email
-   Message
-   Optional file upload

#### On submission:

-   Data is validated
-   Input is saved into the session
-   Uploaded file is stored under storage/app/public/uploads
-   A cookie (file_uploaded=true) is set when a file is uploaded
-   User is redirected to a confirmation page displaying the submitted data

### Session & Security

Session storage is configured to use the database.
The confirmation page is only accessible after a form submission, ensuring direct access is restricted.

### File Handling & Download

Files are saved inside storage/app/public/uploads.
A secure download route (/form/file/download) ensures files are served with a Content-Disposition: attachment; header, forcing the browser to download instead of opening inline.

# 🔑 Routes

| Route                 | Method | Description                    |
| --------------------- | ------ | ------------------------------ |
| `/form`               | GET    | Show form                      |
| `/form/submit`        | POST   | Handle submission and redirect |
| `/form/completed`     | GET    | Display confirmation page      |
| `/form/file/download` | GET    | Secure file download           |

# 📸 Usage Walkthrough

1. Navigate to /form
2. Fill out the form fields and optionally upload a file
3. Submit the form
4. A success message appears
5. The submitted data is shown
6. If a file is uploaded, a cookie is set and a secure download link is available
   Try to access /form/completed directly without submission → you’ll be redirected back to the form

# ⚡ Notes

-   Uploaded files are stored in storage/app/public/uploads and accessible via / storage/... after running php artisan storage:link.

-   Session data is stored in the sessions table inside the database.

-   The confirmation page always retrieves submitted data from the session, never directly from the request, ensuring proper flow.

-   Cookies can be viewed under Application → Cookies in browser dev tools.

# ✅ Features Implemented

-   Blade templating with master layout and partials
-   Database schema using migrations
-   Form handling with validation
-   Session-based data persistence
-   Flash success messages
-   File upload & storage integration
-   Cookie handling on successful upload
-   Secure download route
