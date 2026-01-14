# MoneyFlow - Deployment Guide

## ⚠️ Important Note
This is a **Laravel (PHP) application**, NOT a static site. It cannot be deployed to Netlify.

## 🚀 Recommended Hosting Options

### Option 1: Railway (Recommended - Free Tier Available)

1. **Create Railway Account**
   - Go to [railway.app](https://railway.app)
   - Sign up with GitHub

2. **Deploy from GitHub**
   - Click "New Project"
   - Select "Deploy from GitHub repo"
   - Choose your repository
   - Railway will auto-detect Laravel and deploy

3. **Add Environment Variables**
   ```
   APP_NAME=MoneyFlow
   APP_ENV=production
   APP_KEY=base64:YOUR_KEY_HERE
   APP_DEBUG=false
   APP_URL=https://your-app.railway.app
   
   DB_CONNECTION=sqlite
   
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

4. **Generate APP_KEY**
   - In Railway terminal: `php artisan key:generate --show`
   - Copy the key and add to environment variables

5. **Add SQLite Database**
   - Railway automatically creates `database/database.sqlite`
   - Run migrations: `php artisan migrate --force`

### Option 2: Heroku

1. **Install Heroku CLI**
   ```bash
   # Windows
   choco install heroku-cli
   ```

2. **Login and Create App**
   ```bash
   heroku login
   heroku create your-app-name
   ```

3. **Add Buildpack**
   ```bash
   heroku buildpacks:set heroku/php
   ```

4. **Set Environment Variables**
   ```bash
   heroku config:set APP_NAME=MoneyFlow
   heroku config:set APP_ENV=production
   heroku config:set APP_DEBUG=false
   heroku config:set APP_KEY=$(php artisan key:generate --show)
   ```

5. **Deploy**
   ```bash
   git push heroku main
   heroku run php artisan migrate --force
   ```

### Option 3: DigitalOcean App Platform

1. Go to [DigitalOcean](https://www.digitalocean.com)
2. Create new App
3. Connect GitHub repository
4. Select "Web Service"
5. Set build command: `composer install --no-dev`
6. Set run command: `php artisan serve --host=0.0.0.0 --port=8080`
7. Add environment variables
8. Deploy

## 📝 Post-Deployment Steps

1. **Run Migrations**
   ```bash
   php artisan migrate --force
   ```

2. **Seed Database (Optional)**
   ```bash
   php artisan db:seed
   ```

3. **Clear Cache**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

## 🔐 Default Login Credentials (After Seeding)

- Email: `admin@moneyflow.com`
- Password: `password123`

## 🛠️ Local Development

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Create database
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed

# Start server
php artisan serve
```

## 📦 Tech Stack

- Laravel 12.20.0
- Livewire 3.7.3
- PHP 8.3+
- SQLite Database
- Bootstrap 5.3.7
- Bootstrap Icons

## 🌐 Features

- ✅ User Authentication (Login/Register)
- ✅ Real-time Transaction Management
- ✅ Income & Expense Tracking
- ✅ Dashboard with Statistics
- ✅ Transaction History with Pagination
- ✅ PDF Export
- ✅ Livewire Components (No Page Reload)
- ✅ Password Strength Indicator
- ✅ Toggle Password Visibility

## 📄 License

This project is open-sourced software.
