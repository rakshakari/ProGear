# 🏆 ProGear – Sports Equipment E-Commerce Website

**Gear Up. Push Limits. Play Beyond.**

ProGear is a sports equipment e-commerce web application designed to provide customers with a convenient online shopping experience. Users can explore sports products, create accounts, manage shopping carts and place orders, while administrators can manage products, customers and orders through an admin dashboard.

## 📌 Project Overview

ProGear aims to make purchasing sports equipment easier through a user-friendly online platform with product management, customer authentication and order processing features.

## ✨ Features

### Customer Features
- User registration and login
- Browse available sports equipment
- View product details and prices
- Add products to shopping cart
- Manage cart quantities
- Place orders
- View FAQs and contact information

### Admin Features
- Secure administrator login
- Admin dashboard
- Add, edit and delete products
- Manage customer information
- View and manage customer orders
- Update order statuses
- Manage FAQs

## 🛠️ Technologies Used

| Category | Technologies |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | WAMP Server |
| Database Management | phpMyAdmin |
| Development Environment | Visual Studio Code |
| Version Control | Git and GitHub |

## 📂 Project Structure

```text
ProGear/
│
├── admin/
├── backend/
├── css/
├── js/
├── images/
├── data/
├── database/
│   ├── schema.sql
│   └── migrations.sql
│
├── index.php
├── db.php
├── .gitignore
└── README.md
```

*Additional folders and files may exist in the project.*

## ⚙️ Installation and Setup

### Prerequisites

- WAMP Server
- PHP
- MySQL
- phpMyAdmin
- Web browser

### Step 1: Clone the Repository

```bash
git clone https://github.com/rakshakari/ProGear.git
```

### Step 2: Move the Project

Move the downloaded `ProGear` folder into:

```text
C:\wamp64\www\
```

### Step 3: Start WAMP

1. Open WAMP Server.
2. Wait until the WAMP icon turns green.
3. Ensure Apache and MySQL services are running.

### Step 4: Create the Database

1. Open phpMyAdmin.
2. Create a database named `progear`.
3. Import the `database/schema.sql` file.

### Step 5: Configure Database Connection

Configure your local `db.php` file with your own MySQL credentials.

**Important:** Database credentials must remain private and should never be uploaded to GitHub.

### Step 6: Run the Website

Open your browser and visit:

```text
http://localhost/ProGear/
```

## 🔐 Security Notes

- Database credentials are excluded from the public repository.
- Private database exports are not included.
- Customer and order information must remain private.
- Administrator credentials should never be committed to GitHub.

## 🚀 Future Improvements

- Online payment gateway integration
- Product reviews and ratings
- Advanced product filtering
- Order tracking
- Responsive design improvements
- Email notifications

## 👩‍💻 Developer

**Rakshakari**

GitHub: [@rakshakari](https://github.com/rakshakari)

---

⭐ Thank you for visiting ProGear!