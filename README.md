# School Management System

A comprehensive Laravel-based school management system with multi-authentication support, fee payment tracking, academic management, and role-based access control.

## Features

### Core Features
- Multi-authentication system (Super Admin, Teachers, Students, Parents)
- Role-based access control with detailed permissions
- Multi-school support
- Academic term/session management
- Class and subject management with teacher assignments

### Student Management
- Complete student profiles with medical information
- Parent relationship tracking (multiple parents per student)
- Fee payment tracking and management
- Academic progress tracking
- Enrollment and status management

### Academic Management
- Grades/Results management linked to fee payment status
- Timetable and scheduling system
- Subject-class-teacher assignments
- Academic term management
- Assessment tracking

### Financial Management
- Fee payment processing and tracking
- Financial records and reporting
- Payment method tracking
- Balance and due date management
- **Fee-based result access**: Student results are only accessible if fees are paid for the specific term

### Communication System
- School-wide announcements and notices
- Targeted messaging (classes, individuals, roles)
- Message acknowledgment tracking
- Priority-based messaging
- File attachments support

## Database Schema

### Core Entities

#### Schools
- Multi-school support with individual settings
- Principal information and contact details
- School-specific configurations

#### Users & Roles
- Role-based authentication (Admin, Teacher, Student, Parent)
- School-specific user assignments
- Contact information and profile management

#### Academic Structure
- **Academic Terms**: Semester/term management with date ranges
- **Classes**: Grade levels with capacity and room assignments
- **Subjects**: Course management with credit hours and types
- **Class-Subject Assignments**: Teacher assignments to specific class-subject combinations

#### Student Management
- **Students**: Complete profiles with medical and emergency information
- **Student-Parent Relationships**: Multiple parents per student with relationship types
- **Fee Payments**: Term-specific payment tracking with status management
- **Grades**: Academic results linked to fee payment status

#### Scheduling & Communication
- **Timetables**: Weekly schedules with time slots and room assignments
- **Communications**: Multi-target messaging system with acknowledgments
- **Financial Records**: Comprehensive transaction tracking

### Key Business Rules

1. **Fee-Based Result Access**: Students can only access their results if fees are paid for that specific academic term
2. **Role-Based Permissions**: Different access levels for different user types
3. **Academic Term Isolation**: All academic activities are tied to specific terms
4. **Multi-Parent Support**: Students can have multiple parents with different relationship types

## Database Migrations

The system includes 19+ comprehensive migrations:

1. `create_schools_table` - Foundation school entity
2. `create_academic_terms_table` - Term/semester management
3. `create_classes_table` - Class structure with teacher assignments
4. `create_subjects_table` - Subject/course management
5. `create_class_subject_table` - Many-to-many class-subject relationships
6. `create_fee_payments_table` - Payment tracking with status management
7. `create_grades_table` - Academic results management
8. `create_timetables_table` - Scheduling system
9. `create_communications_table` - Messaging system
10. `create_communication_acknowledgments_table` - Message tracking
11. `create_financial_records_table` - Comprehensive financial tracking
12. `create_student_parents_table` - Parent relationship management
13. `update_users_table_add_school_id` - School assignments for users
14. `update_students_table_add_class_relationships` - Enhanced student management
15. `update_teachers_table_add_relationships` - Enhanced teacher management
16. `create_accessible_grades_view` - Database view for fee-based result access

## Requirements

- PHP >= 8.1
- MySQL >= 5.7
- Composer
- Node.js & NPM

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd school-management-system
```

2. Install PHP dependencies:
```bash
composer install
```

3. Copy the environment file:
```bash
cp .env.example .env
```

4. Configure your database in the `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sms_db
DB_USERNAME=root
DB_PASSWORD=
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Run database migrations and seeders:
```bash
php artisan migrate --seed
```

7. Install and compile frontend dependencies:
```bash
npm install
npm run dev
```

8. Start the development server:
```bash
php artisan serve
```

## Usage Examples

### Accessing Student Results
```php
// Only returns results for students who have paid fees for the term
$accessibleGrades = DB::table('accessible_grades')
    ->where('student_id', $studentId)
    ->where('academic_term_id', $termId)
    ->get();
```

### Fee Payment Checking
```php
// Check if student has paid fees for a specific term
$hasPaidFees = FeePayment::where('student_id', $studentId)
    ->where('academic_term_id', $termId)
    ->where('status', 'paid')
    ->exists();
```

### Multi-Parent Management
```php
// Get all parents for a student
$parents = StudentParent::with('parent')
    ->where('student_id', $studentId)
    ->get();
```

## Default Users

After running the seeders, the following default users will be created:

- Super Admin:
  - Email: admin@school.com
  - Password: password

- Teacher:
  - Email: teacher@school.com
  - Password: password

- Student:
  - Email: student@school.com
  - Password: password

- Parent:
  - Email: parent@school.com
  - Password: password

## Security Features

- Foreign key constraints ensure data integrity
- Cascade deletions for proper data cleanup
- Indexed fields for optimal query performance
- Role-based access control
- Fee payment verification for sensitive data access

## License

The School Management System is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
