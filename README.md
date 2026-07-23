# Book Store - User Authentication System

This project includes a complete user authentication system with login and registration functionality for the Book Store website.

## Features

- User Registration with password hashing
- User Login with session management
- Secure password storage using PHP's password_hash()
- Automatic table creation if users table doesn't exist
- Environment variable support for Vercel deployment
- Logout functionality

## Files Added/Modified

### Backend Files
- `login.php` - Handles user login authentication
- `register.php` - Handles user registration
- `logout.php` - Handles user logout and session destruction
- `database.sql` - SQL script to create users table

### Modified Files
- `login.html` - Updated form action to point to login.php
- `register.html` - Updated form action to point to register.php
- `admin-panel/admin-panel/db.php` - Updated to support environment variables

### Configuration Files
- `vercel.json` - Vercel deployment configuration for PHP
- `.env.example` - Example environment variables

## Database Setup

### Option 1: Automatic Creation
The PHP scripts will automatically create the users table if it doesn't exist on first run.

### Option 2: Manual Setup
Run the SQL script in your database:
```bash
mysql -u your_user -p your_database < database.sql
```

Or manually execute:
```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Local Development

1. **Set up your local database**
   - Create a MySQL database named `admin-panel` (or your preferred name)
   - Update `admin-panel/admin-panel/db.php` with your local database credentials

2. **Run a local PHP server**
   ```bash
   php -S localhost:8000
   ```

3. **Access the application**
   - Open `http://localhost:8000/login.html` in your browser
   - Open `http://localhost:8000/register.html` to register

## Vercel Deployment

### Prerequisites
- Vercel account
- MySQL database (recommended: PlanetScale, Neon, or any MySQL-compatible database)

### Deployment Steps

1. **Install Vercel CLI**
   ```bash
   npm install -g vercel
   ```

2. **Set environment variables in Vercel**
   - Go to your Vercel project settings
   - Add the following environment variables:
     - `DB_HOST` - Your database host
     - `DB_USER` - Your database username
     - `DB_PASSWORD` - Your database password
     - `DB_NAME` - Your database name

3. **Deploy to Vercel**
   ```bash
   vercel
   ```

4. **Or connect your Git repository**
   - Push your code to GitHub/GitLab/Bitbucket
   - Import the repository in Vercel
   - Set environment variables in project settings
   - Deploy

### Important Notes for Vercel

- Vercel supports PHP through the `@vercel/php` runtime
- The `vercel.json` file configures PHP handling
- Make sure your database allows external connections from Vercel's IP ranges
- Use connection pooling if using PlanetScale or similar services

## Security Features

- Passwords are hashed using PHP's `password_hash()` (bcrypt)
- SQL injection protection using `mysqli_real_escape_string()`
- Session management for authenticated users
- Input validation on all forms

## Usage

### Registration
1. Navigate to `register.html`
2. Fill in the form with:
   - Full Name
   - Email Address
   - Username
   - Password
3. Submit the form
4. You'll be automatically logged in and redirected to the home page

### Login
1. Navigate to `login.html`
2. Enter your username and password
3. Submit the form
4. You'll be redirected to the home page if credentials are correct

### Logout
1. Navigate to `logout.php`
2. You'll be redirected to the login page

## Troubleshooting

### Connection Issues
- Check your database credentials in `db.php`
- Ensure your database server is running
- Verify environment variables are set correctly on Vercel

### Registration Errors
- Ensure username and email are unique
- Check database permissions
- Verify the users table exists

### Login Issues
- Verify your username and password are correct
- Check session configuration in php.ini
- Ensure cookies are enabled in your browser

## Database Schema

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Support

For issues or questions, please check:
- Vercel PHP documentation: https://vercel.com/docs/concepts/functions/serverless-functions/runtimes/php
- MySQL documentation for your specific database provider
