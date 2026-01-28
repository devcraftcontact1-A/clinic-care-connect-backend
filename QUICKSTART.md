# Clinic Backend - Quick Setup

## Prerequisites
- PHP 8.2+
- MySQL 5.7+
- Composer

## Installation

```bash
# 1. Clone/Download
cd clinic-backend

# 2. Copy env file
cp .env.example .env

# 3. Install dependencies
composer install

# 4. Generate app key
php artisan key:generate

# 5. Create database
mysql -u root -p
> CREATE DATABASE clinic_care;
> EXIT;

# 6. Run migrations & seed
php artisan migrate --seed

# 7. Start server
php artisan serve
```

Server runs at: **http://localhost:8000**

API Base URL: **http://localhost:8000/api**

## Quick Test

### Register
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Get Doctors
```bash
curl http://localhost:8000/api/doctors
```

### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

## Documentation

- See `README.md` for full documentation
- See `DEPLOYMENT.md` for deployment instructions
- See `Clinic_Care_Connect_API.postman_collection.json` for API testing

## Docker (Optional)

```bash
docker-compose up -d
docker-compose exec app php artisan migrate --seed
```

Access at: http://localhost:8000

## Emails

Configure in `.env`:
```env
MAIL_MAILER=mailtrap
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## Database Schema

- Users (name, email, password, phone, medical_history)
- Doctors (name, specialty, bio, photo_url, rating)
- Services (name, price, category, duration)
- Appointments (doctor_id, service_id, appointment_date, status)

## Support

- Read README.md for detailed API docs
- Check storage/logs/laravel.log for errors
- Verify .env configuration
