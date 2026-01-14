# 💰 MoneyFlow - Personal Finance Manager

A modern personal finance management application built with Laravel and Livewire.

![Laravel](https://img.shields.io/badge/Laravel-12.20.0-red)
![Livewire](https://img.shields.io/badge/Livewire-3.7.3-pink)
![PHP](https://img.shields.io/badge/PHP-8.3+-blue)

## ✨ Features

- 🔐 **User Authentication** - Secure login and registration with password strength indicator
- 💵 **Transaction Management** - Add, view, and track income & expenses in real-time
- 📊 **Dashboard** - Visual overview of your financial status
- 📈 **Statistics** - Total income, expenses, and current balance
- 📄 **PDF Export** - Download transaction history as PDF
- ⚡ **Real-time Updates** - Powered by Livewire (no page reload needed)
- 👁️ **Password Toggle** - Show/hide password feature
- 📱 **Responsive Design** - Works on all devices

## 🚀 Quick Start

### Prerequisites

- PHP 8.3 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/moneyflow.git
   cd moneyflow
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Create database**
   ```bash
   # For SQLite (default)
   touch database/database.sqlite
   
   # Or configure MySQL/PostgreSQL in .env
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```
   This creates 3 demo users with sample transactions:
   - admin@moneyflow.com / password123
   - john@example.com / password123
   - jane@example.com / password123

7. **Start development server**
   ```bash
   php artisan serve
   ```

8. **Visit** `http://127.0.0.1:8000`

## 📦 Tech Stack

- **Backend:** Laravel 12.20.0
- **Frontend:** Livewire 3.7.3, Bootstrap 5.3.7
- **Database:** SQLite (default), MySQL, PostgreSQL
- **PDF Generation:** DomPDF
- **Icons:** Bootstrap Icons

## 🎯 Usage

### Register/Login
1. Create a new account or use demo credentials
2. Password must have: 8+ characters, 1 uppercase, 1 number, 1 special character

### Add Transaction
1. Go to Dashboard
2. Fill in transaction form (Type, Amount, Description)
3. Click "Add Transaction"
4. View updated balance and statistics instantly

### View All Transactions
1. Click "Transactions" in navbar
2. See paginated list of all transactions
3. Export to PDF if needed

### Export PDF
1. Go to Transactions page
2. Click "Export PDF" button
3. Download your transaction history

## 🌐 Deployment

**⚠️ Important:** This is a Laravel (PHP) application, NOT a static site.

**Cannot deploy to:** Netlify, Vercel (frontend-only hosts)

**Can deploy to:**
- ✅ Railway (Recommended - Free tier)
- ✅ Heroku
- ✅ DigitalOcean App Platform
- ✅ AWS Elastic Beanstalk
- ✅ Any VPS with PHP support

See [DEPLOYMENT.md](DEPLOYMENT.md) for detailed deployment instructions.

## 📁 Project Structure

```
moneyflow/
├── app/
│   ├── Http/Controllers/      # Controllers (minimal, mostly Livewire)
│   ├── Livewire/              # Livewire Components
│   │   ├── Auth/              # Login, Register
│   │   ├── Dashboard/         # Dashboard
│   │   └── Transaction/       # Transaction CRUD
│   └── Models/                # Eloquent Models
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   └── views/
│       ├── layouts/           # App & Guest layouts
│       └── livewire/          # Livewire views
├── routes/
│   └── web.php                # Application routes
└── public/                    # Public assets
```

## 🔧 Configuration

### Database
Edit `.env` file:
```env
DB_CONNECTION=sqlite
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=moneyflow
# DB_USERNAME=root
# DB_PASSWORD=
```

### App Settings
```env
APP_NAME=MoneyFlow
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is open-sourced software licensed under the MIT license.

## 👨‍💻 Author

Your Name - [GitHub](https://github.com/yourusername)

## 🙏 Acknowledgments

- Laravel Framework
- Livewire
- Bootstrap
- Bootstrap Icons
- DomPDF
