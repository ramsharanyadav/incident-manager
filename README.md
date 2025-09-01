# Incident Management System

A Laravel-based incident management application.

---

## Requirements

Before you begin, ensure you have the following installed on your system:

- **PHP**: ^8.2
- **Composer**: Latest version
- **Node.js**: v22.x (Latest stable)
- **npm**: v10.x (comes with Node.js)
- **MySQL**: 8.x (or compatible database)

---

## Installation

Follow these steps to set up the project on your local machine:

1. **Download the project ZIP file**  
   Download from the link provided in Email:  
   **[Download Project ZIP]**  
   Extract the ZIP to your desired folder.

2. **Install PHP dependencies**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate

3. **Set up database**
    Update your .env file with your database credentials:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=your_database
    DB_USERNAME=your_username
    DB_PASSWORD=your_password

    (If email functionality is required)
    Add your mail credentials in .env:

    MAIL_MAILER=smtp
    MAIL_HOST=smtp.mailtrap.io
    MAIL_PORT=2525
    MAIL_USERNAME=your_mail_username
    MAIL_PASSWORD=your_mail_password
    MAIL_ENCRYPTION=tls
    MAIL_FROM_ADDRESS=your@email.com
    MAIL_FROM_NAME="Incident Management System"

    ```bash
    php artisan migrate
    

4. **Build frontend assets && Start the development server**
   ```bash
    npm run dev
    php artisan serve


    Access the application at: http://localhost:8000




