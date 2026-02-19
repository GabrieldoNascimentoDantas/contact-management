# Contact Management - Laravel 10

A CRUD web application built with Laravel 10 for managing contacts.

## Features

- List all contacts (public access)
- Create new contact (authenticated only)
- View contact details (standalone page)
- Edit existing contact
- Soft delete contacts
- Restore deleted contacts
- Authentication with Laravel Breeze
- Feature tests for form validation

-----

## Contact Entity

Each contact contains:

- ID
- Name (minimum 5 characters)
- Contact (exactly 9 digits)
- Email (valid and unique)

Both **email** and **contact number** must be unique.

-----

## Authentication

- Public users can view the contacts list.
- Creating, editing and deleting contacts requires authentication.

Test admin credentials:
Email: admin@admin.com
Password: 12345678

## Tests

Feature tests were implemented to validate:

- Name minumum lenght 
- Contact must contain exaclty 9 digits
- Email must be valid
- Email must be unique 
- Validation on update

Run tests with: php artisan test

-----


## Requirements 

- PHP 8.1 
- Composer
- MySQL or MariaDB
- Node.js & NPM (for Breeze)

## Steps 

1. Clone the repository :
- git clone https://github.com/GabrieldoNascimentoDantas/contact-management.git

2. Enter the project folder:
- cd contact-management

3. Install dependencies: 
- composer install
- npm install 
- npm run dev 

4. Copy environment file:
- cp env.example .env

5. Generate application key:
- php artisan key:generate

6. Configure database in '.env'

7. Run migrations:
- php artisan migrate 

8. Seed database if implemented:
- php artisan db:seed

9. Start Server:
- php artisan serve

## Note: This project was developed in a pre-configured Laravel 10 environment as part of a technical assessment.
