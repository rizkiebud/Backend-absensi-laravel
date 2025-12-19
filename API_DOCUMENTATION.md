# Backend Absensi Laravel - API Documentation

Backend API untuk sistem absensi karyawan dengan autentikasi JWT.

## Setup & Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd Backend-absensi-laravel
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 4. Database Configuration
Edit file `.env` dan sesuaikan konfigurasi database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_db
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Start Server
```bash
php artisan serve
```

API akan berjalan di: `http://localhost:8000`

---

## API Endpoints

Base URL: `http://localhost:8000/api`

### Authentication

#### 1. Register
**POST** `/auth/register`

Request Body:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "employee",
  "department": "IT",
  "position": "Developer",
  "phone": "08123456789",
  "address": "Jakarta",
  "join_date": "2025-01-01"
}
```

Response:
```json
{
  "success": true,
  "message": "User registered successfully",
  "user": {...},
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### 2. Login
**POST** `/auth/login`

Request Body:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

Response:
```json
{
  "success": true,
  "message": "Login successful",
  "user": {...},
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

#### 3. Logout
**POST** `/auth/logout`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "message": "Successfully logged out"
}
```

#### 4. Refresh Token
**POST** `/auth/refresh`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

---

### Attendance

#### 1. Check In
**POST** `/attendance/check-in`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "location": "Office",
  "notes": "On time"
}
```

Response:
```json
{
  "success": true,
  "message": "Check-in successful",
  "attendance": {...}
}
```

#### 2. Check Out
**POST** `/attendance/check-out`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "location": "Office",
  "notes": "End of day"
}
```

Response:
```json
{
  "success": true,
  "message": "Check-out successful",
  "attendance": {...}
}
```

#### 3. Today's Attendance
**GET** `/attendance/today`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "attendance": {...}
}
```

#### 4. Attendance History
**GET** `/attendance/history?per_page=15&start_date=2025-01-01&end_date=2025-01-31&status=present`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `per_page` (optional): Number of records per page
- `start_date` (optional): Filter by start date
- `end_date` (optional): Filter by end date
- `status` (optional): Filter by status (present, late, absent, half_day)

Response:
```json
{
  "success": true,
  "attendances": {
    "data": [...],
    "current_page": 1,
    "total": 30
  }
}
```

---

### Employee Management

#### 1. Get All Employees
**GET** `/employees?per_page=15&search=john&department=IT&role=employee&is_active=1`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `per_page` (optional): Number of records per page
- `search` (optional): Search by name, email, department, or position
- `department` (optional): Filter by department
- `role` (optional): Filter by role (admin, employee)
- `is_active` (optional): Filter by active status

Response:
```json
{
  "success": true,
  "employees": {
    "data": [...],
    "current_page": 1,
    "total": 50
  }
}
```

#### 2. Get Employee by ID
**GET** `/employees/{id}`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "employee": {...}
}
```

#### 3. Get Current User Profile
**GET** `/employees/profile`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "employee": {...}
}
```

#### 4. Create Employee (Admin Only)
**POST** `/employees`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "name": "Jane Smith",
  "email": "jane@example.com",
  "password": "password123",
  "role": "employee",
  "department": "HR",
  "position": "Manager",
  "phone": "08123456789",
  "address": "Jakarta",
  "join_date": "2025-01-01"
}
```

Response:
```json
{
  "success": true,
  "message": "Employee created successfully",
  "employee": {...}
}
```

#### 5. Update Employee (Admin Only)
**PUT** `/employees/{id}`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "name": "Jane Smith Updated",
  "department": "Finance",
  "position": "Senior Manager",
  "is_active": true
}
```

Response:
```json
{
  "success": true,
  "message": "Employee updated successfully",
  "employee": {...}
}
```

#### 6. Delete Employee (Admin Only)
**DELETE** `/employees/{id}`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "message": "Employee deleted successfully"
}
```

---

### Leave Requests

#### 1. Get All Leave Requests
**GET** `/leave-requests?per_page=15&status=pending&leave_type=annual&user_id=1`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `per_page` (optional): Number of records per page
- `status` (optional): Filter by status (pending, approved, rejected)
- `leave_type` (optional): Filter by type (sick, annual, personal, emergency)
- `user_id` (optional, admin only): Filter by user
- `start_date` (optional): Filter by start date
- `end_date` (optional): Filter by end date

Response:
```json
{
  "success": true,
  "leave_requests": {
    "data": [...],
    "current_page": 1,
    "total": 20
  }
}
```

#### 2. Create Leave Request
**POST** `/leave-requests/create`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "start_date": "2025-02-01",
  "end_date": "2025-02-03",
  "leave_type": "annual",
  "reason": "Family vacation"
}
```

Response:
```json
{
  "success": true,
  "message": "Leave request created successfully",
  "leave_request": {...}
}
```

#### 3. Approve Leave Request (Admin Only)
**POST** `/leave-requests/{id}/approve`

Headers:
```
Authorization: Bearer {token}
```

Response:
```json
{
  "success": true,
  "message": "Leave request approved successfully",
  "leave_request": {...}
}
```

#### 4. Reject Leave Request (Admin Only)
**POST** `/leave-requests/{id}/reject`

Headers:
```
Authorization: Bearer {token}
```

Request Body:
```json
{
  "rejection_reason": "Insufficient annual leave balance"
}
```

Response:
```json
{
  "success": true,
  "message": "Leave request rejected successfully",
  "leave_request": {...}
}
```

---

### Reports (Admin Only)

#### 1. Attendance Report
**GET** `/reports/attendance?start_date=2025-01-01&end_date=2025-01-31&user_id=1&department=IT`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `start_date` (optional): Start date for report
- `end_date` (optional): End date for report
- `user_id` (optional): Filter by user
- `department` (optional): Filter by department

Response:
```json
{
  "success": true,
  "period": {
    "start_date": "2025-01-01",
    "end_date": "2025-01-31"
  },
  "statistics": {
    "total_records": 100,
    "present_count": 80,
    "late_count": 15,
    "absent_count": 5,
    "half_day_count": 0
  },
  "by_user": [...],
  "attendances": [...]
}
```

#### 2. Employee Report
**GET** `/reports/employees?department=IT&is_active=1`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `department` (optional): Filter by department
- `is_active` (optional): Filter by active status

Response:
```json
{
  "success": true,
  "statistics": {
    "total_employees": 50,
    "active_employees": 48,
    "inactive_employees": 2,
    "by_role": {
      "admin": 5,
      "employee": 45
    },
    "by_department": {...}
  },
  "employees": [...]
}
```

#### 3. Leave Report
**GET** `/reports/leaves?start_date=2025-01-01&end_date=2025-12-31&status=approved&leave_type=annual&user_id=1`

Headers:
```
Authorization: Bearer {token}
```

Query Parameters:
- `start_date` (optional): Start date for report
- `end_date` (optional): End date for report
- `status` (optional): Filter by status
- `leave_type` (optional): Filter by leave type
- `user_id` (optional): Filter by user

Response:
```json
{
  "success": true,
  "period": {
    "start_date": "2025-01-01",
    "end_date": "2025-12-31"
  },
  "statistics": {
    "total_requests": 100,
    "pending": 10,
    "approved": 80,
    "rejected": 10,
    "by_type": {
      "sick": 20,
      "annual": 60,
      "personal": 15,
      "emergency": 5
    }
  },
  "by_user": [...],
  "leave_requests": [...]
}
```

---

### Dashboard

#### 1. Dashboard Statistics
**GET** `/dashboard/stats`

Headers:
```
Authorization: Bearer {token}
```

**Admin Response:**
```json
{
  "success": true,
  "stats": {
    "employees": {
      "total": 50,
      "active": 48,
      "inactive": 2
    },
    "attendance_today": {
      "checked_in": 40,
      "checked_out": 20,
      "late": 5,
      "present": 35
    },
    "attendance_month": {
      "total": 1000,
      "present": 800,
      "late": 150,
      "absent": 50
    },
    "leave_requests": {
      "total": 100,
      "pending": 10,
      "approved": 80,
      "rejected": 10,
      "this_month": 15
    },
    "recent_activities": {
      "recent_attendances": [...],
      "recent_leave_requests": [...]
    }
  }
}
```

**Employee Response:**
```json
{
  "success": true,
  "stats": {
    "user_info": {
      "name": "John Doe",
      "email": "john@example.com",
      "department": "IT",
      "position": "Developer"
    },
    "today_attendance": {...},
    "attendance_month": {
      "total_days": 20,
      "present": 18,
      "late": 2,
      "absent": 0
    },
    "leave_requests": {
      "total": 5,
      "pending": 1,
      "approved": 4,
      "rejected": 0
    },
    "recent_activities": {
      "recent_attendances": [...],
      "recent_leave_requests": [...]
    }
  }
}
```

---

## Database Schema

### Users Table
- id
- name
- email (unique)
- password
- role (admin, employee)
- department
- position
- phone
- address
- join_date
- is_active (boolean)
- timestamps

### Attendances Table
- id
- user_id (foreign key)
- date
- check_in (time)
- check_out (time)
- check_in_location
- check_out_location
- notes
- status (present, late, absent, half_day)
- timestamps
- unique constraint: user_id + date

### Leave Requests Table
- id
- user_id (foreign key)
- start_date
- end_date
- leave_type (sick, annual, personal, emergency)
- reason
- status (pending, approved, rejected)
- approved_by (foreign key to users)
- rejection_reason
- approved_at (timestamp)
- timestamps

---

## Error Responses

### Validation Error (422)
```json
{
  "success": false,
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 6 characters."]
  }
}
```

### Unauthorized (401)
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

### Forbidden (403)
```json
{
  "success": false,
  "message": "Unauthorized. Admin access required."
}
```

### Not Found (404)
```json
{
  "success": false,
  "message": "Employee not found"
}
```

### Bad Request (400)
```json
{
  "success": false,
  "message": "You have already checked in today"
}
```

---

## Features

- JWT Authentication
- Role-based Access Control (Admin & Employee)
- Attendance Management (Check-in/Check-out)
- Employee CRUD Operations
- Leave Request Management
- Comprehensive Reporting System
- Dashboard Statistics
- Input Validation
- Error Handling

---

## Technologies Used

- Laravel 12
- PHP 8.2+
- MySQL
- JWT Authentication (php-open-source-saver/jwt-auth)
- RESTful API Architecture

---

## License

This project is open-sourced software licensed under the MIT license.
