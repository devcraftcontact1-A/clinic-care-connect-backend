# Clinic Care Connect - Backend Deployment Guide

## Quick Start (Development)

```bash
# 1. Install dependencies
composer install

# 2. Copy environment
cp .env.example .env

# 3. Generate key
php artisan key:generate

# 4. Setup database
php artisan migrate --seed

# 5. Run server
php artisan serve
```

API available at: `http://localhost:8000/api`

---

## Production Deployment

### Option 1: Render.com (Recommended)

#### Step 1: Prepare Your Code
```bash
git add .
git commit -m "Ready for deployment"
git push origin main
```

#### Step 2: Create Render Account
- Go to https://render.com
- Sign up with GitHub

#### Step 3: Create Web Service
1. Click "New +" → "Web Service"
2. Connect your GitHub repository
3. Configure:
   - **Name**: clinic-care-connect-api
   - **Environment**: Docker
   - **Build Command**: `composer install && php artisan migrate --force`
   - **Start Command**: `php -S 0.0.0.0:10000 -t public`

#### Step 4: Add Environment Variables
In Render dashboard, add:
```
APP_NAME=ClinicCareConnect
APP_ENV=production
APP_KEY=base64:YOUR_KEY (generate with php artisan key:generate)
APP_DEBUG=false
APP_URL=https://your-app.onrender.com

DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=clinic_care
DB_USERNAME=admin
DB_PASSWORD=secure_password

MAIL_MAILER=mailtrap
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

#### Step 5: Add MySQL Database
1. Create MySQL database (use Railway or other service)
2. Copy connection details to Render environment variables

#### Step 6: Deploy
- Push to GitHub
- Render auto-deploys

---

### Option 2: Railway.app

#### Step 1: Install Railway CLI
```bash
npm i -g @railway/cli
```

#### Step 2: Setup Project
```bash
railway init
```

#### Step 3: Add MySQL
```bash
railway add --plugin mysql
```

#### Step 4: Set Variables
```bash
railway variables
```

Add:
```
APP_KEY=base64:YOUR_KEY
MAIL_USERNAME=your_mailtrap
MAIL_PASSWORD=your_mailtrap_password
```

#### Step 5: Deploy
```bash
railway up
```

---

### Option 3: Traditional VPS (DigitalOcean, Linode, etc.)

#### Prerequisites
```bash
# SSH into server
ssh root@your_server_ip

# Install PHP & Dependencies
apt update
apt install -y php8.2 php8.2-mysql php8.2-mbstring \
  php8.2-xml php8.2-curl mysql-server nginx

# Install Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

#### Deploy Laravel
```bash
# Clone repository
cd /var/www
git clone your_repo_url clinic-backend
cd clinic-backend

# Install
composer install --no-dev --optimize-autoloader

# Setup
cp .env.example .env
php artisan key:generate

# Configure .env with production values

# Database
php artisan migrate --force
php artisan db:seed --force

# Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Nginx Configuration
Create `/etc/nginx/sites-available/clinic-api`:

```nginx
server {
    listen 80;
    server_name your_domain.com;
    root /var/www/clinic-backend/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable:
```bash
ln -s /etc/nginx/sites-available/clinic-api /etc/nginx/sites-enabled/
nginx -t
systemctl restart nginx
```

#### SSL Certificate (Let's Encrypt)
```bash
apt install certbot python3-certbot-nginx
certbot --nginx -d your_domain.com
```

---

## Database Setup

### Create Database
```sql
CREATE DATABASE clinic_care CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'clinic_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON clinic_care.* TO 'clinic_user'@'localhost';
FLUSH PRIVILEGES;
```

### Run Migrations
```bash
php artisan migrate --force
```

### Seed Data
```bash
php artisan db:seed --force
```

---

## Email Configuration (Mailtrap)

1. Create account at https://mailtrap.io
2. Get SMTP credentials
3. Add to `.env`:
```env
MAIL_MAILER=mailtrap
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@cliniccare.com
MAIL_FROM_NAME="Clinic Care Connect"
```

### Test Email
```bash
php artisan tinker
Mail::raw('Test email', function($message) {
  $message->to('test@example.com')->subject('Test');
});
```

---

## Post-Deployment Checklist

- [ ] Database migrations ran successfully
- [ ] Seeders populated sample data
- [ ] Environment variables set correctly
- [ ] Email notifications working
- [ ] CORS configured for frontend
- [ ] API endpoints responding correctly
- [ ] SSL certificate installed (production)
- [ ] Error logging configured
- [ ] Backups scheduled

---

## Monitoring & Maintenance

### View Logs
```bash
# Local
tail -f storage/logs/laravel.log

# Render
# View in dashboard under "Logs"
```

### Database Backup
```bash
mysqldump -u root -p clinic_care > backup.sql
```

### Update Dependencies
```bash
composer update --no-dev
php artisan migrate
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## Troubleshooting

### 500 Error
- Check `storage/logs/laravel.log`
- Ensure `.env` values are correct
- Run `php artisan config:cache`

### Database Connection Failed
- Verify host, username, password
- Ensure database exists
- Run `php artisan migrate`

### Email Not Sending
- Check Mailtrap credentials
- Verify MAIL_FROM_ADDRESS is valid
- Check `storage/logs/laravel.log`

### CORS Issues
- Add frontend URL to `config/cors.php`
- Restart server

---

## Frontend Connection

Set React environment variables:

```env
VITE_REACT_APP_API_URL=https://your-app.onrender.com/api
```

Use in React:
```javascript
const api = axios.create({
  baseURL: import.meta.env.VITE_REACT_APP_API_URL,
});

// Token management
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});
```

---

## Security Best Practices

1. ✅ Use HTTPS only (SSL certificate)
2. ✅ Set `APP_DEBUG=false` in production
3. ✅ Use strong database passwords
4. ✅ Regularly update dependencies: `composer update`
5. ✅ Enable rate limiting
6. ✅ Use environment variables for secrets
7. ✅ Regular database backups
8. ✅ Monitor error logs

---

## Support

For deployment help:
- Render Docs: https://render.com/docs
- Railway Docs: https://docs.railway.app
- Laravel Deployment: https://laravel.com/docs/deployment

Happy deploying! 🚀
