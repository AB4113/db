# Biometric Attendance Management System

## Project Overview
A comprehensive biometric attendance management system developed for Ambo University Referral Hospital. The system allows employees to check in/out using biometric verification and provides administrators with detailed reporting capabilities.

## Technology Stack
- **Backend**: PHP 8.2
- **Database**: PostgreSQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: PHP Built-in Development Server

## Features Implemented

### 1. Employee Management
- Add new employees with personal details
- Assign biometric IDs (simulated)
- Department-wise organization
- Employee status management (active/inactive)

### 2. Attendance Marking
- Biometric-based check-in/check-out (simulated)
- Real-time attendance recording
- Automatic timestamp capture
- Visual feedback for successful operations

### 3. Admin Dashboard
- Real-time attendance statistics
- Today's attendance overview
- Department-wise employee distribution
- Recent attendance activity

### 4. Reporting System

#### Daily Reports
- Employee-wise attendance for selected date
- Check-in/check-out times
- Working hours calculation
- Late arrival tracking
- Department-wise filtering

#### Weekly Reports
- Week-wise attendance grid view
- Employee presence/absence indicators
- Weekly attendance totals
- Department filtering

#### Annual Reports
- Monthly attendance breakdown
- Working days vs recorded days comparison
- Top performers ranking
- Attendance rate percentages
- Year-wise comparisons

## Database Schema

### Tables
1. **departments** - Hospital departments
2. **employees** - Employee information and biometric IDs
3. **attendance** - Daily attendance records
4. **admin_users** - Administrative access control

## Default Login Credentials
- **Username**: admin
- **Password**: admin123

## Default Departments
1. Emergency Department (EMERG)
2. Outpatient Department (OPD)
3. Inpatient Department (IPD)
4. Laboratory (LAB)
5. Radiology (RAD)
6. Pharmacy (PHARM)
7. Administration (ADMIN)
8. Nursing (NURS)

## File Structure
```
/
├── admin/
│   ├── login.php           # Admin authentication
│   ├── logout.php          # Session termination
│   ├── dashboard.php       # Admin dashboard
│   ├── employees.php       # Employee management
│   ├── reports_daily.php   # Daily attendance reports
│   ├── reports_weekly.php  # Weekly attendance reports
│   └── reports_annual.php  # Annual attendance reports
├── includes/
│   ├── db.php             # Database connection
│   ├── functions.php      # Utility functions
│   ├── header.php         # Common header
│   └── footer.php         # Common footer with branding
├── css/
│   └── style.css          # Application styles
├── index.php              # Main attendance marking interface
└── database.sql           # Database schema

```

## Key Features

### Biometric Simulation
The system simulates biometric fingerprint scanning. In production, this would integrate with actual biometric devices. The current implementation uses biometric IDs that can be entered manually for testing.

### Attractive UI Design
- Modern gradient backgrounds
- Hospital-themed color scheme
- Responsive card-based layouts
- Professional typography
- Smooth transitions and animations
- Mobile-friendly design

### Footer Branding
All pages include: **"Powered by Abenezer Beyene"**

## How to Use

### For Employees
1. Navigate to the main page (index.php)
2. Enter biometric ID to check in/out
3. Receive visual confirmation

### For Administrators
1. Login at /admin/login.php
2. Access dashboard for overview
3. Manage employees via Employees page
4. View reports (Daily/Weekly/Annual)
5. Filter reports by date and department

## Environment Variables
- DATABASE_URL - PostgreSQL connection string
- PGHOST, PGPORT, PGUSER, PGPASSWORD, PGDATABASE - Database credentials

## Future Enhancements
1. Real biometric device integration
2. Email/SMS notifications for late arrivals
3. Leave management system
4. Shift scheduling
5. Export reports to PDF/Excel
6. Mobile app integration
7. Face recognition support
8. Multi-language support

## Development Notes
- PHP session management for admin authentication
- PDO for secure database operations
- Prepared statements to prevent SQL injection
- Responsive design for all screen sizes
- Server runs on port 5000

## Maintenance
- Regular database backups recommended
- Monitor attendance data growth
- Update employee records as needed
- Review and adjust reporting logic as required

---
**Developed for**: Ambo University Referral Hospital
**Powered by**: Abenezer Beyene
