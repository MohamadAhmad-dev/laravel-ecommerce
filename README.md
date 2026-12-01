# Laravel E-Commerce Website

A full-stack e-commerce web application built with Laravel, PHP, MySQL, Blade, and JavaScript.

The project allows customers to browse products, manage a shopping cart, and place orders. It also includes an admin dashboard for managing store content and products.

## Features

### Customer Features
- Browse products and view product details.
- View product images in a gallery.
- Add products to a shopping cart.
- Update product quantities and remove items from the cart.
- Checkout with shipping information.
- Place orders and automatically update product stock.
- View order history and order details.
- User authentication.

### Admin Features
- Manage products (Create, Read, Update, Delete).
- Manage product images.
- Manage categories and tags.
- Manage homepage slides.
- Manage users.

## Technologies Used

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Database:** MySQL
- **Version Control:** Git and GitHub

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/MohamadAhmad-dev/laravel-ecommerce.git
   ```

2. Navigate to the project directory:

   ```bash
   cd laravel-ecommerce
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database credentials in the `.env` file.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Install frontend dependencies:

   ```bash
   npm install
   ```

9. Build frontend assets:

   ```bash
   npm run build
   ```

10. Start the development server:

    ```bash
    php artisan serve
    ```

The application will be available at `http://127.0.0.1:8000`.

## Project Status

This project is currently under development. More features and improvements will be added over time.
