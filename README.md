# Maseno Mama Fua - Cleaning Services Platform

Maseno Mama Fua is a web-based platform linking students and residents around Maseno University with professional cleaners.

## Features
- **Client System**: Register, Login, Book Services (House Cleaning, Laundry, Deep Cleaning).
- **Payment Integration**: M-Pesa STK Push (Lipa na M-Pesa Online) with automatic commission splitting.
- **Admin Panel**: Manage cleaners, view bookings, track earnings (10% platform / 90% cleaner).
- **Secure**: Password hashing, input sanitization, minimal dependencies.

## Setup Instructions

### 1. Requirements
- XAMPP / WAMP / LAMP stack (Apache, MySQL, PHP).
- PHP 7.4 or higher.
- MySQL Database.

### 2. Installation
1.  Clone or copy the files to your web server root (e.g., `C:\xampp\htdocs\maseno_mama_fua`).
2.  Create a MySQL database named `maseno_mama_fua`.
3.  Import the SQL schema from `database.sql` into the created database.
4.  Configure `config/config.php` or `.env` if necessary.
    - Default DB User: `root`
    - Default DB Pass: `(empty)`

### 3. M-Pesa Configuration
1.  Open `.env` file.
2.  Update `MPESA_CONSUMER_KEY` and `MPESA_CONSUMER_SECRET` with your Daraja App credentials.
3.  Ensure `MPESA_CALLBACK_URL` is publicly accessible (use Ngrok for localhost testing).

### 4. Default Admin Credentials
- **Username**: `ADMIN`
- **Password**: `admin` (Note: Ensure the password hash in the database matches your hashing algorithm. The provided SQL assumes a placeholder or you might need to register an admin manually via code if the hash doesn't match standard `password_hash('admin')`).
    - *Tip*: If login fails, check `includes/auth.php` line 52. You can temporarily disable hash check or insert a known hash in DB.

## Usage

### Public
- Access `http://localhost/maseno_mama_fua/public/` to view services.
- Register as a client and book a cleaner.

### Admin
- Access `http://localhost/maseno_mama_fua/admin/login.php`.
- Add cleaners (Photo, ID, Phone).
- Monitor bookings.

## File Structure
- `/public`: Client facing pages (index, register, login, book).
- `/admin`: Admin facing pages.
- `/api`: M-Pesa endpoints.
- `/config`: Configuration files.
- `/includes`: Helper classes and functions.
- `/uploads`: Cleaner profile images.
