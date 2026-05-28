# Product Management System

Product Management System is a Laravel-based web application with role-based access control using Spatie Laravel Permission.

The system supports Admin, Manager, and Customer roles. Admin and Manager users can manage products and categories. Customers can register, login, and view products from the frontend.

## Features

- User registration
- User login and logout
- Role-based access control
- Admin, Manager, and Customer roles
- Product management
- Category management
- Product image upload
- Crop image before upload using Cropper.js
- Laravel storage for uploaded images
- Frontend product listing
- Product detail page
- Form Request validation
- Eloquent relationships
- Clean MVC structure

## Roles and Permissions

### Admin

Admin has full access.

Admin can:

- Access dashboard
- Create categories
- Edit categories
- Delete categories
- Add products
- Edit products
- Delete products
- View users
- Edit users
- Assign roles

### Manager

Manager can manage products and categories.

Manager can:

- Access dashboard
- Create categories
- Edit categories
- Delete categories
- Add products
- Edit products
- View product list

Manager cannot:

- Delete products
- Manage users

### Customer

Customer can use the frontend.

Customer can:

- Register
- Login
- View product listings
- View product details

Customer cannot:

- Access admin dashboard
- Add products
- Edit products
- Delete products
- Manage categories
- Manage users

## Requirements

Make sure your system has:

- PHP 8.2 or above
- Composer
- MySQL
- Laravel supported server environment

## Installation

Clone the repository:
