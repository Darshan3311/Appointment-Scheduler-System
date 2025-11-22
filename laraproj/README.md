# Appointment Booking System

A complete, full-featured appointment booking system built with Laravel 10, featuring separate admin and user interfaces for healthcare/service provider appointment management.

## 🚀 Features

### User Features
- **User Registration & Login** - Secure authentication with bcrypt password hashing
- **Interactive Booking Flow** - 4-step appointment booking process
  1. Select Provider
  2. Choose Service
  3. Pick Date & Time Slot
  4. Confirm Booking
- **User Dashboard** - View all appointments with statistics
- **Appointment Management** - Cancel confirmed appointments
- **Responsive Design** - Works seamlessly on desktop and mobile devices

### Admin Features
- **Admin Dashboard** - Overview with statistics and recent appointments
- **Provider Management** - Full CRUD operations for healthcare providers
- **Service Management** - Manage services with pricing and duration
- **Service Linking** - Link multiple services to providers
- **Time Slot Management**
  - Single slot creation
  - Bulk creation (8 predefined hourly slots: 9 AM - 5 PM)
  - Conflict detection
  - Status management (Available/Booked/Unavailable)
- **Appointment Management**
  - View all appointments
  - Filter by provider, status, date range
  - Update appointment status
  - Delete appointments

## 📋 Requirements

- **PHP**: 8.1 or higher
- **MySQL**: 8.0 or higher
- **Composer**: Latest version
- **Web Server**: Apache/Nginx with mod_rewrite enabled
- **PHP Extensions**: 
  - PDO
  - Mbstring
  - OpenSSL
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath

## 🛠️ Installation

### Step 1: Clone/Download the Project

```bash
cd f:\projects\hungrybphp\laraproj
```

### Step 2: Install Dependencies

```bash
composer install
```

If you don't have Composer installed, download it from [getcomposer.org](https://getcomposer.org/)

### Step 3: Environment Configuration

1. Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

2. Edit the `.env` file and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=appointment_booking
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

This will set the `APP_KEY` value in your `.env` file.

### Step 5: Create Database

Create a MySQL database named `appointment_booking`:

```sql
CREATE DATABASE appointment_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use phpMyAdmin/MySQL Workbench to create the database.

### Step 6: Run Migrations

```bash
php artisan migrate
```

This will create all the necessary tables:
- `users`
- `providers`
- `services`
- `provider_services`
- `time_slots`
- `appointments`

### Step 7: Seed Sample Data

```bash
php artisan db:seed
```

This will populate the database with:
- **Admin User**: admin@example.com / admin123
- **Sample Users**: john@example.com / password123, jane@example.com / password123
- **3 Providers**: Dr. Sarah Johnson, Dr. Michael Chen, Dr. Emily Rodriguez
- **4 Services**: General Consultation, Physical Examination, Follow-up Visit, Skin Analysis
- **Service-Provider Relationships**

### Step 8: Start the Development Server

```bash
php artisan serve
```

The application will be available at: **http://localhost:8000**

## 🎯 Usage Guide

### For End Users

1. **Register an Account**
   - Navigate to http://localhost:8000
   - Click "Register"
   - Fill in your details (name, email, password, phone)
   - You'll be automatically logged in

2. **Book an Appointment**
   - From your dashboard, click "Book New Appointment"
   - **Step 1**: Select a provider from the dropdown
   - **Step 2**: Choose a service offered by that provider
   - **Step 3**: Select date and available time slot
   - **Step 4**: Review details, add notes, and confirm

3. **Manage Appointments**
   - View all appointments in your dashboard
   - Filter by: All, Upcoming, or Past
   - Cancel confirmed appointments if needed

4. **Logout**
   - Click on your name in the top-right corner
   - Select "Logout"

### For Administrators

1. **Login as Admin**
   - Email: admin@example.com
   - Password: admin123
   - You'll be redirected to the admin dashboard

2. **Manage Providers**
   - Navigate to "Providers" from the sidebar
   - **Add Provider**: Click "Add New Provider" button
   - **Edit Provider**: Click edit icon (yellow button)
   - **Delete Provider**: Click delete icon (red button)
   - **Link Services**: Click "X Service(s)" button to link/unlink services

3. **Manage Services**
   - Navigate to "Services" from the sidebar
   - Add services with name, description, duration, and price
   - Edit or delete existing services
   - View provider count for each service

4. **Manage Time Slots**
   - Navigate to "Time Slots" from the sidebar
   - **Add Single Slot**: Fill form with provider, date, start/end time
   - **Bulk Create**: Click "Bulk Create" → Select provider, date, and check desired slots
   - **Filter Slots**: Use filters for provider, date, or status
   - **Toggle Status**: Available ↔ Unavailable (locked for booked slots)
   - **Delete Slots**: Only available/unavailable slots can be deleted

5. **Manage Appointments**
   - Navigate to "Appointments" from the sidebar
   - View all appointments with patient details
   - Filter by provider, status, or date range
   - Update status: Confirmed → Completed/Cancelled
   - View appointment details
   - Delete appointments

## 📁 Project Structure

```
laraproj/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── AuthController.php
│   │   │   ├── HomeController.php
│   │   │   ├── ProviderController.php
│   │   │   ├── ServiceController.php
│   │   │   ├── TimeslotController.php
│   │   │   └── UserController.php
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php
│   │   │   └── AuthMiddleware.php
│   │   └── Kernel.php
│   └── Models/
│       ├── Appointment.php
│       ├── Provider.php
│       ├── ProviderService.php
│       ├── Service.php
│       ├── TimeSlot.php
│       └── User.php
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── migrations/
│   │   ├── 2024_01_01_000000_create_users_table.php
│   │   ├── 2024_01_02_000000_create_providers_table.php
│   │   ├── 2024_01_03_000000_create_services_table.php
│   │   ├── 2024_01_04_000000_create_provider_services_table.php
│   │   ├── 2024_01_05_000000_create_time_slots_table.php
│   │   └── 2024_01_06_000000_create_appointments_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── ProviderSeeder.php
│       ├── ServiceSeeder.php
│       └── UserSeeder.php
├── public/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   └── app.js
│   └── index.php
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── appointments/
│       │   │   └── index.blade.php
│       │   ├── providers/
│       │   │   └── index.blade.php
│       │   ├── services/
│       │   │   └── index.blade.php
│       │   ├── timeslots/
│       │   │   └── index.blade.php
│       │   └── dashboard.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   ├── admin.blade.php
│       │   └── app.blade.php
│       ├── user/
│       │   ├── book-appointment.blade.php
│       │   ├── confirmation.blade.php
│       │   └── dashboard.blade.php
│       └── index.blade.php
├── routes/
│   ├── api.php
│   ├── console.php
│   └── web.php
├── .env.example
├── .gitignore
├── artisan
├── composer.json
└── README.md
```

## 🔒 Default Login Credentials

### Admin Account
- **Email**: admin@example.com
- **Password**: admin123

### Test User Accounts
- **Email**: john@example.com
- **Password**: password123

- **Email**: jane@example.com
- **Password**: password123

## 🌐 API Endpoints

### Public APIs (No Authentication)

```
GET    /api/providers?status=active              # List active providers
GET    /api/services?status=active               # List active services
GET    /api/providers/{id}/services              # Get provider's services
GET    /api/timeslots?provider_id=X&date=Y       # Get available time slots
POST   /api/register                             # User registration
POST   /api/login                                # User/Admin login
POST   /api/logout                               # Logout
```

### User APIs (Authenticated Users)

```
GET    /api/appointments?user_id=X               # Get user's appointments
POST   /api/appointments                         # Create appointment
PUT    /api/appointments/{id}/cancel             # Cancel appointment
```

### Admin APIs (Admin Only)

```
# Providers
GET    /api/providers                            # List all providers
POST   /api/providers                            # Create provider
PUT    /api/providers/{id}                       # Update provider
DELETE /api/providers/{id}                       # Delete provider
POST   /api/providers/{id}/services/sync         # Sync services

# Services
GET    /api/services                             # List all services
POST   /api/services                             # Create service
PUT    /api/services/{id}                        # Update service
DELETE /api/services/{id}                        # Delete service

# Time Slots
GET    /api/timeslots                            # List all time slots
POST   /api/timeslots                            # Create single slot
POST   /api/timeslots/bulk                       # Bulk create slots
PUT    /api/timeslots/{id}                       # Update slot status
DELETE /api/timeslots/{id}                       # Delete slot

# Appointments
GET    /api/appointments                         # List all appointments
PUT    /api/appointments/{id}                    # Update appointment status
DELETE /api/appointments/{id}                    # Delete appointment
```

## 🔍 Key Features Explained

### Time Slot Conflict Detection
The system automatically prevents overlapping time slots for the same provider on the same date.

### Atomic Appointment Booking
Uses database transactions to ensure:
1. Time slot is available
2. Appointment is created
3. Time slot is marked as booked
All steps succeed or fail together.

### Role-Based Access Control
- **Admin Middleware**: Restricts admin routes to users with role='admin'
- **Auth Middleware**: Protects user routes requiring authentication

### Status Management
- **Time Slots**: available → booked (on booking), booked → available (on cancel)
- **Appointments**: confirmed → cancelled/completed
- Booked slots cannot be deleted or modified

### Service-Provider Relationship
Many-to-many relationship allowing:
- One provider can offer multiple services
- One service can be offered by multiple providers

## 🐛 Troubleshooting

### Database Connection Error
```
Check .env file database credentials
Ensure MySQL service is running
Verify database exists
```

### 404 Not Found on Routes
```
Run: php artisan route:clear
Run: php artisan config:clear
Run: php artisan cache:clear
```

### Session/CSRF Token Mismatch
```
Clear browser cookies
Check session driver in .env (should be 'file')
Ensure storage/framework/sessions is writable
```

### Composer Install Errors
```
Update Composer: composer self-update
Clear cache: composer clear-cache
Delete vendor folder and composer.lock, then run composer install
```

### Migration Errors
```
Drop all tables and re-run: php artisan migrate:fresh
Or reset database: php artisan migrate:refresh
```

## 🎨 Customization

### Change Colors
Edit `public/css/styles.css` and modify CSS variables and color classes.

### Add More Time Slots
Edit `resources/views/admin/timeslots/index.blade.php` and add more checkboxes in the bulk create modal.

### Modify Email Templates
Currently placeholder - implement email notifications by adding mail configuration to `.env` and creating mail templates.

### Add Payment Integration
Extend the booking flow to include payment processing before appointment confirmation.

## 📝 License

This project is open-source and available under the MIT License.

## 👥 Support

For issues, questions, or contributions:
- Create an issue on the repository
- Contact: info@appointmentbooking.com

## 🎉 Credits

Built with:
- Laravel 10.x
- Bootstrap 5.3.2
- Tailwind CSS 3.3
- Font Awesome 6.4.2

---

**Happy Booking! 🎊**
