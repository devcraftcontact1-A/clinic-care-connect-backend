# API Documentation

## Base URL
```
http://localhost:8000/api
Production: https://clinic-backend.onrender.com/api
```

## Authentication

All protected endpoints require:
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
```

Token obtained from login response.

---

## Endpoints

### Authentication

#### Register User
```
POST /auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "0123456789" (optional)
}

Response 201:
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": { id, name, email, phone, ... },
    "token": "1|abc123..."
  }
}
```

#### Login
```
POST /auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response 200:
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": { id, name, email, phone, ... },
    "token": "1|abc123..."
  }
}

Response 401:
{
  "success": false,
  "message": "Invalid credentials"
}
```

#### Get Profile
```
GET /auth/profile
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "data": { id, name, email, phone, date_of_birth, ... }
}
```

#### Update Profile
```
PUT /auth/profile
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "phone": "0198765432",
  "date_of_birth": "1990-05-15",
  "gender": "male",
  "address": "123 Main St",
  "city": "Cairo",
  "postal_code": "12345",
  "medical_history": "None",
  "allergies": "Penicillin"
}

Response 200:
{
  "success": true,
  "message": "Profile updated successfully",
  "data": { updated_user_object }
}
```

#### Logout
```
POST /auth/logout
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "message": "Logged out successfully"
}
```

---

### Doctors

#### Get All Doctors
```
GET /doctors?page=1&specialty=Cardiology&search=Ahmed&available=true

Query Parameters:
- page: Page number (default: 1)
- specialty: Filter by specialty
- search: Search by name or specialty
- available: Filter by availability (true/false)

Response 200:
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Dr. Ahmed",
        "specialty": "Cardiology",
        "bio": "Expert cardiologist",
        "phone": "0123456789",
        "email": "dr.ahmed@clinic.com",
        "photo_url": "https://...",
        "experience_years": 15,
        "rating": 4.8,
        "is_available": true,
        "services": [ { id, name, price, ... } ],
        "created_at": "2026-01-27T10:00:00Z",
        "updated_at": "2026-01-27T10:00:00Z"
      },
      ...
    ],
    "links": { ... },
    "meta": { current_page: 1, total: 6, ... }
  }
}
```

#### Get Doctor Details
```
GET /doctors/{id}

Response 200:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Dr. Ahmed",
    "specialty": "Cardiology",
    ...
    "services": [ { ... } ],
    "appointments": [ { ... } ]
  }
}
```

#### Create Doctor (Admin Only)
```
POST /doctors
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "name": "Dr. New Doctor",
  "specialty": "Neurology",
  "bio": "Expert neurologist",
  "phone": "0123456789",
  "email": "dr.new@clinic.com",
  "photo_url": "https://i.pravatar.cc/150?img=10",
  "experience_years": 10,
  "rating": 4.5
}

Response 201:
{
  "success": true,
  "message": "Doctor created successfully",
  "data": { doctor_object }
}
```

#### Update Doctor (Admin Only)
```
PUT /doctors/{id}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "bio": "Updated bio",
  "rating": 4.9,
  "is_available": true
}

Response 200:
{
  "success": true,
  "message": "Doctor updated successfully",
  "data": { updated_doctor_object }
}
```

#### Delete Doctor (Admin Only)
```
DELETE /doctors/{id}
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "message": "Doctor deleted successfully"
}
```

---

### Services

#### Get All Services
```
GET /services?page=1&category=General&search=consultation

Query Parameters:
- page: Page number
- category: Filter by category
- search: Search by name or description

Response 200:
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "General Consultation",
        "description": "Basic health consultation",
        "price": 50.00,
        "duration_minutes": 30,
        "category": "General",
        "icon": "stethoscope",
        "created_at": "2026-01-27T10:00:00Z",
        "updated_at": "2026-01-27T10:00:00Z"
      },
      ...
    ],
    "links": { ... },
    "meta": { ... }
  }
}
```

#### Get Service Details
```
GET /services/{id}

Response 200:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "General Consultation",
    ...
    "doctors": [ { ... } ]
  }
}
```

#### Create Service (Admin Only)
```
POST /services
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "name": "MRI Scan",
  "description": "Magnetic resonance imaging",
  "price": 200.00,
  "duration_minutes": 45,
  "category": "Imaging",
  "icon": "image"
}

Response 201:
{
  "success": true,
  "message": "Service created successfully",
  "data": { service_object }
}
```

#### Update Service (Admin Only)
```
PUT /services/{id}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "price": 220.00,
  "category": "Advanced Imaging"
}

Response 200:
{
  "success": true,
  "message": "Service updated successfully",
  "data": { updated_service_object }
}
```

#### Delete Service (Admin Only)
```
DELETE /services/{id}
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "message": "Service deleted successfully"
}
```

---

### Appointments

#### Get User's Appointments
```
GET /appointments?status=pending&page=1
Authorization: Bearer YOUR_TOKEN

Query Parameters:
- status: Filter by status (pending, confirmed, completed, cancelled, no-show)
- page: Page number

Response 200:
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "doctor_id": 1,
        "service_id": 1,
        "appointment_date": "2026-02-15",
        "appointment_time": "10:00",
        "status": "pending",
        "notes": "Regular check-up",
        "confirmation_token": "abc123...",
        "doctor": { id, name, specialty, ... },
        "service": { id, name, price, ... },
        "created_at": "2026-01-27T10:00:00Z",
        "updated_at": "2026-01-27T10:00:00Z"
      },
      ...
    ],
    "links": { ... },
    "meta": { ... }
  }
}
```

#### Get Appointment Details
```
GET /appointments/{id}
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "data": { appointment_object }
}

Response 403:
{
  "success": false,
  "message": "Unauthorized"
}
```

#### Get Available Slots
```
GET /appointments/available-slots?doctor_id=1&date=2026-02-15

Query Parameters:
- doctor_id: Required - Doctor ID
- date: Required - Date in YYYY-MM-DD format (must be after today)

Response 200:
{
  "success": true,
  "data": [
    "09:00", "09:30", "10:00", "10:30", "11:00", "11:30",
    "14:00", "14:30", "15:00", "15:30", "16:00", "16:30", "17:00"
  ]
}
```

#### Create Appointment
```
POST /appointments
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "doctor_id": 1,
  "service_id": 1,
  "appointment_date": "2026-02-15",
  "appointment_time": "10:00",
  "notes": "Regular check-up" (optional)
}

Response 201:
{
  "success": true,
  "message": "Appointment created successfully. Confirmation email sent.",
  "data": { appointment_object }
}
```

#### Update Appointment
```
PUT /appointments/{id}
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "appointment_time": "11:00",
  "notes": "Updated notes"
}

Response 200:
{
  "success": true,
  "message": "Appointment updated successfully",
  "data": { updated_appointment_object }
}
```

#### Cancel Appointment
```
POST /appointments/{id}/cancel
Authorization: Bearer YOUR_TOKEN

Response 200:
{
  "success": true,
  "message": "Appointment cancelled successfully",
  "data": { cancelled_appointment_object }
}
```

#### Confirm Appointment
```
POST /appointments/confirm
Content-Type: application/json

{
  "token": "confirmation_token_from_email"
}

Response 200:
{
  "success": true,
  "message": "Appointment confirmed successfully",
  "data": { confirmed_appointment_object }
}

Response 404:
{
  "success": false,
  "message": "Invalid confirmation token"
}
```

---

## Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - No or invalid token |
| 403 | Forbidden - No permission |
| 404 | Not Found - Resource doesn't exist |
| 422 | Unprocessable Entity - Validation failed |
| 500 | Server Error |

## Error Responses

### Validation Error
```
Response 422:
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Unauthorized Error
```
Response 401:
{
  "message": "Unauthenticated."
}
```

---

## Rate Limiting

Currently no rate limiting. In production, consider:
- 100 requests per minute for authenticated users
- 20 requests per minute for unauthenticated users

---

## CORS

Allowed origins in development:
- http://localhost:5173
- http://localhost:3000
- http://127.0.0.1:5173

Update `config/cors.php` for production.

---

## Best Practices

1. Always send `Content-Type: application/json` header
2. Store token securely (localStorage/sessionStorage)
3. Include token in `Authorization: Bearer {token}` header
4. Handle errors gracefully in frontend
5. Validate input before sending
6. Implement request retry logic
7. Use pagination for large datasets
8. Filter data on backend when possible

---

## Example Frontend Integration (React/Axios)

```javascript
import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
  },
});

// Request interceptor
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Response interceptor
api.interceptors.response.use(
  (response) => response.data,
  (error) => {
    if (error.response?.status === 401) {
      // Handle unauthorized
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default api;
```

Usage:
```javascript
// Login
const { data } = await api.post('/auth/login', {
  email: 'john@example.com',
  password: 'password123',
});
localStorage.setItem('token', data.data.token);

// Get doctors
const doctors = await api.get('/doctors?specialty=Cardiology');

// Book appointment
const appointment = await api.post('/appointments', {
  doctor_id: 1,
  service_id: 1,
  appointment_date: '2026-02-15',
  appointment_time: '10:00',
});
```

---

**Last Updated**: January 27, 2026
