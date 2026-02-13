# Inventory Management System

## Description
A role-based Inventory Management System built using PHP and MySQL.
The system allows admin users to manage products and staff users to view inventory data.

## Features
- User Authentication (Admin / Staff)
- Role-Based Access Control
- Add, Update, Delete Products (Admin Only)
- View Products (Admin & Staff)
- Low Stock Alert (Products with quantity < 5 highlighted)
- Bootstrap-based responsive UI

## Tech Stack
- Frontend: HTML, CSS, Bootstrap
- Backend: PHP
- Database: MySQL

## Database Tables
- users
- products

## How to Run
1. Install XAMPP
2. Start Apache & MySQL
3. Create a database named `inventory_db`
4. Import the SQL file from the `database` folder
5. Place project inside htdocs
6. Visit: http://localhost/inventory_system/

## Project Structure
- Authentication system
- Admin dashboard
- Product CRUD operations
- Low stock highlighting logic


## Screenshots
![Login](screenshots/login.png)
![Admin](screenshots/admin.png)
![Products](screenshots/products.png)
![Low Stock](screenshots/lowstock.png)
![Add Product](screenshots/addProduct.png)

## Database Setup
1. Open phpMyAdmin.
2. Create a new database named `inventory_db`.
3. Import the provided SQL file from the `database` folder.
4. Start Apache & MySQL in XAMPP.
5. Access the project at: http://localhost/inventory_system/