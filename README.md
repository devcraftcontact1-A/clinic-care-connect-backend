# Clinic Care Connect - Backend API

A complete Laravel 10 backend for a clinic booking system with appointment management, doctor profiles, and service listings.

## Features

✅ **Authentication & Authorization**
- User registration and login using Laravel Sanctum
- Secure password hashing
- Protected API routes
- Token-based authentication

✅ **Core Functionality**
- Doctor management (CRUD)
- Service listings and categories
- Appointment booking and management
- Available time slots
- User profiles and medical history

✅ **Email Notifications**
- Appointment confirmations via Mailtrap
- Email verification

✅ **Security**
- CORS configuration
- Input validation
- Authorization checks
- SQL injection prevention

✅ **Database**
- MySQL with migrations
- Eloquent ORM
- Relationships and constraints
- Sample data seeders

## Prerequisites

- PHP 8.2+
- Composer
- MySQL 5.7+
- Node.js (optional, for frontend)

## Installation

### 1. Clone and Setup

```bash
cd clinic-backend
cp .env.example .env
composer install
```

### 2. Configure Environment

Edit `.env` file:

```env
APP_NAME=ClinicCareConnect
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_care
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=mailtrap
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Setup Database

```bash
# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### 5. Start Development Server

```bash
php artisan serve
```

Server runs at `http://localhost:8000`

## API Endpoints

### Authentication

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/auth/register` | No | Register new user |
| POST | `/api/auth/login` | No | Login user |
| POST | `/api/auth/logout` | Yes | Logout user |
| GET | `/api/auth/profile` | Yes | Get user profile |
| PUT | `/api/auth/profile` | Yes | Update user profile |

### Doctors

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/doctors` | No | List all doctors |
| GET | `/api/doctors/{id}` | No | Get doctor details |
| POST | `/api/doctors` | Yes* | Create doctor |
| PUT | `/api/doctors/{id}` | Yes* | Update doctor |
| DELETE | `/api/doctors/{id}` | Yes* | Delete doctor |

*Admin only

### Services

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/services` | No | List all services |
| GET | `/api/services/{id}` | No | Get service details |
| POST | `/api/services` | Yes* | Create service |
| PUT | `/api/services/{id}` | Yes* | Update service |
| DELETE | `/api/services/{id}` | Yes* | Delete service |

*Admin only

### Appointments

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/api/appointments` | Yes | Get user appointments |
| POST | `/api/appointments` | Yes | Book appointment |
| GET | `/api/appointments/{id}` | Yes | Get appointment details |
| PUT | `/api/appointments/{id}` | Yes | Update appointment |
| POST | `/api/appointments/{id}/cancel` | Yes | Cancel appointment |
| GET | `/api/appointments/available-slots` | No | Get available slots |
| POST | `/api/appointments/confirm` | No | Confirm appointment |

## Example Requests

### Register User

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "phone": "0123456789"
  }'
```

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### Get Doctors

```bash
curl -X GET http://localhost:8000/api/doctors?specialty=General%20Medicine
```

### Book Appointment

```bash
curl -X POST http://localhost:8000/api/appointments \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "doctor_id": 1,
    "service_id": 1,
    "appointment_date": "2026-02-15",
    "appointment_time": "10:00",
    "notes": "Regular check-up"
  }'
```

### Get Available Slots

```bash
curl -X GET "http://localhost:8000/api/appointments/available-slots?doctor_id=1&date=2026-02-15"
```

## Testing with Postman

1. Import `Clinic_Care_Connect_API.postman_collection.json` into Postman
2. Set variables:
   - `base_url`: `http://localhost:8000`
   - `token`: Your auth token (from login response)
3. Run requests

## Database Schema

### Users Table
- id, name, email, password, phone, date_of_birth, gender, address, city, postal_code, medical_history, allergies

### Doctors Table
- id, name, specialty, bio, phone, email, photo_url, experience_years, rating, is_available

### Services Table
- id, name, description, price, duration_minutes, category, icon

### Appointments Table
- id, user_id, doctor_id, service_id, appointment_date, appointment_time, status, notes, confirmation_token

### Doctor_Service (Pivot Table)
- id, doctor_id, service_id

## Deployment (Render/Railway)

### Render

1. Push code to GitHub
2. Create new Web Service on Render
3. Connect GitHub repository
4. Set environment variables in Render dashboard
5. Deploy

### Railway

1. Connect GitHub repository
2. Add MySQL plugin
3. Set environment variables
4. Deploy

### Environment Variables Needed

```env
APP_KEY=base64:YOUR_KEY
DB_HOST=your_host
DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password
MAIL_USERNAME=your_mailtrap_user
MAIL_PASSWORD=your_mailtrap_password
```

## Sample Data

The seeders create:
- 6 doctors with various specialties
- 6 services in different categories
- Doctor-service relationships

Run `php artisan db:seed` to populate.

## API Response Format

All responses follow this format:

**Success:**
```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

**Error:**
```json
{
  "success": false,
  "message": "Error description"
}
```

## Status Codes

- `200`: OK
- `201`: Created
- `400`: Bad Request
- `401`: Unauthorized
- `403`: Forbidden
- `404`: Not Found
- `422`: Validation Error
- `500`: Server Error

## Frontend Integration

### React Setup

```javascript
// .env
VITE_REACT_APP_API_URL=http://localhost:8000/api

// axios instance
import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_REACT_APP_API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

## Troubleshooting

### CORS Issues
- Ensure frontend URL is in `config/cors.php`
- Check that credentials are being sent with requests

### Database Connection
- Verify MySQL is running
- Check DB credentials in `.env`
- Run `php artisan migrate --fresh` to reset

### Email Not Sending
- Verify Mailtrap credentials
- Check mail logs: `storage/logs/laravel.log`
- Test with `php artisan tinker`: `Mail::to('test@example.com')->send(new AppointmentConfirmation($appointment));`

## Contributing

1. Create feature branch: `git checkout -b feature/your-feature`
2. Commit changes: `git commit -m 'Add feature'`
3. Push to branch: `git push origin feature/your-feature`
4. Open Pull Request

## License

This project is licensed under the MIT License.

## Support

For issues or questions:
- Check existing GitHub issues
- Review API documentation
- Check logs in `storage/logs/`

---

**Happy Coding!** 🚀
