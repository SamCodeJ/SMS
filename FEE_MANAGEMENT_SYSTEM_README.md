# Comprehensive Fee Management System

## Overview

The Comprehensive Fee Management System is a robust, feature-rich solution designed to handle all aspects of fee collection, payment processing, and financial tracking for educational institutions. This system provides tight integration with academic access controls, automated notifications, and comprehensive analytics.

## Features

### 🏫 Core Fee Management
- **Fee Structure Setup**: Configure fees per academic term and class
- **Student Fee Assignment**: Assign fees to individual students or bulk assign
- **Fee Tracking**: Track payment status, overdue amounts, and collections
- **Fee Categories**: Support for multiple fee types (academic, transport, boarding, etc.)
- **Flexible Pricing**: Custom amounts, discounts, waivers, and installment plans

### 💳 Payment Processing
- **Multiple Payment Methods**: Cash, bank transfer, card payments, mobile money
- **Payment Gateway Integration**: Stripe, PayPal, Flutterwave, Paystack support
- **Receipt Generation**: Automatic PDF receipt generation and management
- **Payment History**: Complete transaction tracking and audit trail
- **Refund Management**: Handle payment refunds and adjustments

### 📊 Analytics & Reporting
- **Real-time Dashboard**: Overview of collections, outstanding amounts, and trends
- **Collection Analytics**: Payment method analysis, class-wise reports
- **Overdue Analysis**: Defaulter lists and overdue aging reports
- **Revenue Projections**: Predictive analytics for fee collections
- **Export Capabilities**: CSV, Excel, and PDF export options

### 🔔 Automated Notifications
- **Payment Reminders**: Automated overdue and due date approaching notifications
- **Multi-channel Delivery**: Email, SMS, and push notifications
- **Payment Confirmations**: Instant payment acknowledgments
- **Fee Assignment Alerts**: Notifications when new fees are assigned

### 🔒 Academic Access Control
- **Fee-based Restrictions**: Restrict access to grades, results, certificates
- **Configurable Controls**: Flexible restriction policies
- **Grace Periods**: Configurable grace periods before restrictions apply
- **Automatic Enforcement**: Seamless integration with existing systems

### ⚡ Automation
- **Late Fee Processing**: Automatic late fee calculations and applications
- **Reminder Scheduling**: Automated reminder campaigns
- **Fee Structure Generation**: Bulk creation of fee structures for new terms
- **Background Processing**: Queue-based processing for heavy operations

## Installation

### Prerequisites
- PHP 8.1 or higher
- Laravel 10.x
- MySQL 8.0 or PostgreSQL 13+
- Redis (for queues and caching)
- Node.js & NPM (for frontend assets)

### Database Setup

Run the migrations to create the fee management tables:

```bash
php artisan migrate
```

The system creates the following tables:
- `fee_types` - Fee category definitions
- `fee_structures` - Fee configurations per term/class
- `fee_assignments` - Student-specific fee assignments
- `payment_transactions` - Individual payment records
- `payment_receipts` - Receipt management
- Enhanced `fee_payments` table with comprehensive tracking

### Configuration

Publish and configure the fee management settings:

```bash
php artisan vendor:publish --tag=fee-config
```

Update your `.env` file with fee management settings:

```env
# Fee Management Settings
FEE_CURRENCY=NGN
FEE_CURRENCY_SYMBOL=₦
LATE_FEES_ENABLED=true
LATE_FEE_RATE=5.0
ALLOW_PARTIAL_PAYMENTS=true

# Payment Gateway Settings
STRIPE_ENABLED=true
STRIPE_PUBLIC_KEY=your_stripe_public_key
STRIPE_SECRET_KEY=your_stripe_secret_key

# Notification Settings
FEE_NOTIFICATIONS_ENABLED=true
FEE_EMAIL_NOTIFICATIONS=true
FEE_SMS_NOTIFICATIONS=true

# Access Control
RESTRICT_ACCESS_ON_OVERDUE=true
RESTRICT_RESULTS_ACCESS=true
```

### Queue Configuration

Set up queues for background processing:

```bash
# In .env
QUEUE_CONNECTION=redis

# Start queue workers
php artisan queue:work --queue=default,notifications,payments
```

### Scheduler Setup

Add to your crontab for automated processing:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Usage

### Setting Up Fee Types

1. Navigate to Fee Management → Fee Types
2. Create fee categories (e.g., Tuition, Transport, Boarding)
3. Configure default amounts and calculation rules

```php
FeeType::create([
    'school_id' => 1,
    'name' => 'Tuition Fee',
    'code' => 'TUI',
    'category' => 'academic',
    'default_amount' => 1000.00,
    'is_mandatory' => true,
    'is_recurring' => true,
]);
```

### Creating Fee Structures

1. Navigate to Fee Management → Fee Structures
2. Configure fees for each academic term and class
3. Set due dates, late fee rates, and discount policies

```php
FeeStructure::create([
    'school_id' => 1,
    'academic_term_id' => 1,
    'fee_type_id' => 1,
    'school_class_id' => 1,
    'amount' => 1000.00,
    'due_date' => '2024-02-15',
    'late_fee_rate' => 5.0,
    'allow_partial_payment' => true,
]);
```

### Assigning Fees to Students

#### Bulk Assignment
```php
$feeCalculationService = app(FeeCalculationService::class);
$students = Student::where('school_class_id', 1)->get();
$feeStructure = FeeStructure::find(1);

$assignments = $feeCalculationService->bulkCreateFeeAssignments(
    $students,
    $feeStructure,
    ['discount_amount' => 50.00]
);
```

#### Individual Assignment
```php
$assignment = FeeAssignment::create([
    'student_id' => 1,
    'fee_structure_id' => 1,
    'custom_amount' => 950.00,
    'discount_amount' => 50.00,
    'assigned_by' => auth()->id(),
]);

$assignment->createOrUpdateFeePayment();
```

### Processing Payments

#### Manual Payment Processing
```php
$feePayment = FeePayment::find(1);

$transaction = $feePayment->processPayment(
    amount: 500.00,
    paymentMethod: 'cash',
    gatewayResponse: ['reference' => 'CASH001']
);
```

#### Online Payment Initialization
```php
$paymentGatewayService = app(PaymentGatewayService::class);

$response = $paymentGatewayService->initializePayment(
    $feePayment,
    500.00,
    'stripe',
    [
        'customer_email' => 'student@example.com',
        'callback_url' => route('payments.callback'),
    ]
);
```

### Automated Processing

#### Fee Reminders
```bash
# Send overdue reminders
php artisan fees:send-reminders

# Send due date approaching reminders
php artisan fees:send-reminders --days-before=7

# Dry run to preview
php artisan fees:send-reminders --dry-run
```

#### Late Fee Processing
```bash
# Process late fees for current term
php artisan fees:process-late-fees

# Process for specific term
php artisan fees:process-late-fees --term=1

# Preview without applying
php artisan fees:process-late-fees --dry-run
```

### Academic Access Control

Apply fee-based restrictions using middleware:

```php
// Restrict academic resources
Route::middleware(['check.fee.status:academic'])->group(function () {
    Route::get('/grades', [GradeController::class, 'index']);
    Route::get('/timetable', [TimetableController::class, 'index']);
});

// Restrict results access
Route::middleware(['check.fee.status:results'])->group(function () {
    Route::get('/results', [ResultController::class, 'index']);
    Route::get('/report-cards', [ReportCardController::class, 'index']);
});
```

## API Endpoints

### Fee Management
- `GET /fee-management` - Fee management dashboard
- `GET /fee-management/fee-types` - List fee types
- `POST /fee-management/fee-types` - Create fee type
- `GET /fee-management/fee-structures` - List fee structures
- `POST /fee-management/fee-structures` - Create fee structure
- `POST /fee-management/fee-assignments/bulk-assign` - Bulk assign fees

### Payments
- `GET /payments/{feePayment}` - Payment form
- `POST /payments/manual` - Process manual payment
- `POST /payments/initialize` - Initialize online payment
- `GET /payments/receipt/{receipt}` - View receipt
- `GET /payments/receipt/{receipt}/download` - Download receipt PDF

### Analytics
- `GET /fee-analytics` - Analytics dashboard
- `GET /fee-analytics/dashboard-data` - Dashboard data API
- `GET /fee-analytics/payment-methods` - Payment method analysis
- `GET /fee-analytics/class-analysis` - Class-wise analysis
- `GET /fee-analytics/defaulters` - Defaulter list

## Models

### Core Models
- **FeeType**: Defines categories of fees
- **FeeStructure**: Fee configurations per term/class
- **FeeAssignment**: Links students to fee structures
- **FeePayment**: Tracks payment status and amounts
- **PaymentTransaction**: Individual payment attempts
- **PaymentReceipt**: Receipt management

### Key Relationships
```php
// Student has many fee payments
Student::class -> hasMany(FeePayment::class)

// Fee payment belongs to student and term
FeePayment::class -> belongsTo(Student::class)
FeePayment::class -> belongsTo(AcademicTerm::class)

// Fee payment has many transactions
FeePayment::class -> hasMany(PaymentTransaction::class)

// Transaction has one receipt
PaymentTransaction::class -> hasOne(PaymentReceipt::class)
```

## Services

### FeeCalculationService
Handles complex fee calculations, bulk operations, and business logic.

```php
$service = app(FeeCalculationService::class);

// Calculate fees for a student
$amount = $service->calculateFeeAmount($feeStructure, $student);

// Generate fee structures for new term
$structures = $service->generateFeeStructuresForTerm($term);

// Process late fees
$processed = $service->processLateFees($term);
```

### PaymentGatewayService
Manages payment gateway integrations and processing.

```php
$service = app(PaymentGatewayService::class);

// Initialize payment
$response = $service->initializePayment($feePayment, $amount, 'stripe');

// Verify payment
$response = $service->verifyPayment($transaction);

// Handle webhook
$response = $service->handleWebhook('stripe', $payload);
```

### FeeNotificationService
Handles automated notifications and reminders.

```php
$service = app(FeeNotificationService::class);

// Send fee reminders
$results = $service->sendFeeReminders($term);

// Send payment confirmation
$service->sendPaymentConfirmation($feePayment, $amount);

// Send due date approaching notifications
$results = $service->sendDueDateApproachingNotifications(7);
```

## Payment Gateway Integration

### Stripe Integration
```php
// Configure in config/fee_management.php
'stripe' => [
    'enabled' => true,
    'public_key' => env('STRIPE_PUBLIC_KEY'),
    'secret_key' => env('STRIPE_SECRET_KEY'),
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
],
```

### Adding New Gateways
1. Create gateway class implementing `PaymentGatewayInterface`
2. Add to `PaymentGatewayService::$gateways` array
3. Configure in `config/fee_management.php`

## Security Considerations

- **Data Encryption**: Sensitive payment data is encrypted
- **Audit Trail**: All fee and payment changes are logged
- **Access Control**: Role-based permissions for fee management
- **Webhook Security**: Signature verification for payment webhooks
- **Input Validation**: Comprehensive request validation
- **CSRF Protection**: Built-in Laravel CSRF protection

## Performance Optimization

- **Database Indexing**: Optimized indexes for fee queries
- **Query Optimization**: Eager loading and query scoping
- **Caching**: Report and dashboard data caching
- **Queue Processing**: Background processing for heavy operations
- **Pagination**: Efficient pagination for large datasets

## Monitoring and Logging

- **Payment Logs**: Detailed transaction logging
- **Error Tracking**: Comprehensive error logging
- **Performance Metrics**: Database query monitoring
- **Notification Tracking**: Delivery status monitoring
- **Audit Logs**: Fee assignment and modification tracking

## Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test categories
php artisan test --filter=FeeManagement
php artisan test --filter=PaymentProcessing
php artisan test --filter=NotificationSystem
```

## Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

## Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review existing issues and discussions

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Changelog

### Version 1.0.0
- Initial release with comprehensive fee management
- Payment gateway integrations
- Automated notification system
- Academic access control
- Analytics and reporting
- Receipt management
- Multi-currency support 