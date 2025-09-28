# E-commerce Project 🛒

A **full-featured E-commerce application** built with **Laravel**, **Livewire**, **Tailwind CSS**, and **Filament Admin Panel**.  
This project allows users to browse products, manage orders, and interact with a modern, dynamic shopping experience.  
Filament is used to create a powerful and user-friendly **Admin Panel** for managing products, orders, and customers.  
Payments are handled securely using **Stripe**, and emails are tested/developed using **Mailtrap**.

---

## ✨ Features

- User authentication (register, login, logout).  
- Browse, search, and view products.  
- Add products to cart and place orders.  
- Manage orders and customers (Admin Panel powered by **Filament**).  
- Create, edit, and delete products via the Admin Panel.  
- Dynamic frontend interactions with **Livewire**.  
- Secure payment processing using **Stripe**.  
- Email notifications tested via **Mailtrap**.  
- Responsive UI using **Tailwind CSS**.  

---

## 🛠️ Tech Stack

- [Laravel](https://laravel.com/) – PHP framework for backend development.  
- [Livewire](https://laravel-livewire.com/) – Build dynamic interfaces without heavy JavaScript.  
- [Filament](https://filamentphp.com/) – Admin Panel for managing backend resources.  
- [Stripe](https://stripe.com/) – Payment gateway for secure transactions.  
- [Mailtrap](https://mailtrap.io/) – Email testing and sandbox service.  
- [Tailwind CSS](https://tailwindcss.com/) – Utility-first CSS framework for styling.  
- [Alpine.js](https://alpinejs.dev/) – Minimal JavaScript framework for frontend interactivity.  
- [MySQL](https://www.mysql.com/) – Database management system.  

---

## 🚀 Getting Started

### 1. Clone the Repository
```bash
git clone https://github.com/AbdallahF44/ecommerce.git
cd ecommerce
```
### 2. Install Dependencies
Make sure Composer and Node.js are installed.
```
composer install
npm install
```
### 3. Environment Configuration
Copy the .env.example file to .env and update it with your database credentials, Stripe keys, and Mailtrap settings.
```
cp .env.example .env
php artisan key:generate
```
### 4. Database Setup
Run migrations to create tables:
```
php artisan migrate
```
(Optional) Seed the database with test data:
```
php artisan db:seed
```
### 5. Run the Application
Start the development server:
```
php artisan serve
```
Compile assets:
```
npm run dev
```

---
## 🤝 Contributing
Contributions are welcome!

1. Fork the repository.

2. Create a new branch:

```
git checkout -b feature-name
```

3. Make changes and commit:

```
git commit -m "Add some feature"
```

4. Push to your branch and open a pull request.

---

## 📜 License
This project is open-source and available under the MIT License.

---

## 👨‍💻 Author

Abdallah Fawzi AbuMustafa
GitHub: @AbdallahF44
