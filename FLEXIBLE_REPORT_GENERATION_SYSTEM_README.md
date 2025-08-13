# Flexible Report Generation System

## Overview

The Flexible Report Generation System is a comprehensive, drag-and-drop report builder designed for school management systems. It provides powerful tools for creating, customizing, scheduling, and sharing reports with an intuitive user interface and advanced query building capabilities.

## 🚀 Features

### Core Features
- **Drag-and-Drop Report Builder**: Intuitive interface for creating custom reports
- **Custom Query Builder**: Visual query constructor with support for complex joins, filters, and aggregations
- **Multiple Export Formats**: PDF, Excel, CSV with customizable formatting
- **Scheduled Report Generation**: Automated report generation with email delivery
- **Template Management**: Pre-built and custom report templates
- **User-Specific Permissions**: Role-based access control for reports and data sources
- **Report Sharing & Collaboration**: Share reports with colleagues, add comments, and collaborate
- **Real-time Preview**: Live preview of reports before execution
- **Audit Logging**: Complete audit trail of report activities

### Advanced Features
- **Data Source Management**: Automatic detection of database tables and fields
- **Report Versioning**: Track changes and restore previous versions
- **Bulk Operations**: Execute multiple reports simultaneously
- **Performance Analytics**: Track report usage and performance metrics
- **Custom Formatting**: Rich formatting options for professional reports
- **Bookmarking System**: Save favorite reports for quick access

## 📋 System Requirements

- PHP 8.2 or higher
- Laravel 12.x
- MySQL 8.0 or PostgreSQL 13+
- Composer
- Node.js 18+ (for frontend assets)

## 🛠️ Installation

### 1. Run the Migration

```bash
php artisan migrate
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Initialize the Report System

```bash
php artisan reports:init
```

This command will:
- Create data sources for existing database tables
- Install pre-built report templates
- Set up default permissions
- Validate system configuration

### 4. Optional: Install with Sample Data

```bash
php artisan reports:init --force
```

Use the `--force` flag to reset and re-initialize the system.

## 📊 Database Schema

### Core Tables

#### `data_sources`
Defines available data sources for report building.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar(255) | Human-readable name |
| description | text | Description of the data source |
| type | varchar(50) | Type: table, view, query, api |
| source_identifier | varchar(255) | Table/view name or query |
| fields_config | json | Available fields configuration |
| relationships | json | Table relationships |
| permissions | json | Access permissions |
| is_active | boolean | Active status |

#### `report_templates`
Pre-defined report templates.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar(255) | Template name |
| description | text | Template description |
| category | varchar(100) | Category (academic, financial, etc.) |
| type | varchar(50) | Template type |
| fields_config | json | Available fields |
| layout_config | json | Default layout settings |
| query_config | json | Base query configuration |
| permissions | json | Access permissions |
| is_system_template | boolean | System vs user template |
| created_by | bigint | Creator user ID |

#### `custom_reports`
User-created custom reports.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar(255) | Report name |
| description | text | Report description |
| category | varchar(100) | Report category |
| template_id | bigint | Based on template (optional) |
| created_by | bigint | Creator user ID |
| query_builder | json | Query configuration |
| fields_selection | json | Selected fields and order |
| filters | json | Applied filters |
| grouping | json | Grouping configuration |
| sorting | json | Sorting configuration |
| formatting | json | Formatting options |
| layout | json | Layout configuration |
| permissions | json | Access permissions |
| is_public | boolean | Public visibility |
| is_published | boolean | Published status |

#### `report_schedules`
Scheduled report executions.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | varchar(255) | Schedule name |
| report_id | bigint | Associated report |
| created_by | bigint | Creator user ID |
| frequency | varchar(50) | Execution frequency |
| schedule_config | json | Schedule configuration |
| recipients | json | Email recipients |
| export_formats | json | Export formats |
| filters_override | json | Override report filters |
| is_active | boolean | Active status |
| next_run_at | timestamp | Next execution time |
| last_run_at | timestamp | Last execution time |

#### `report_executions`
Report execution history.

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| report_id | bigint | Executed report |
| schedule_id | bigint | Schedule (if scheduled) |
| executed_by | bigint | User who executed |
| status | varchar(50) | Execution status |
| parameters | json | Execution parameters |
| export_format | varchar(20) | Export format |
| file_path | text | Generated file path |
| record_count | integer | Number of records |
| started_at | timestamp | Execution start time |
| completed_at | timestamp | Execution end time |
| error_message | text | Error message (if failed) |

## 🎯 Usage Guide

### Creating Your First Report

1. **Access the Report Builder**
   ```
   Navigate to: /reports
   ```

2. **Choose a Starting Point**
   - Start from scratch
   - Use a pre-built template
   - Clone an existing report

3. **Configure Data Source**
   - Select primary data source
   - Add related tables via joins
   - Preview sample data

4. **Design Your Report**
   - Drag fields to include
   - Set up filters and conditions
   - Configure grouping and aggregation
   - Apply sorting and formatting

5. **Preview and Test**
   - Use the preview feature
   - Validate with sample data
   - Adjust formatting as needed

6. **Save and Execute**
   - Save your report
   - Execute immediately or schedule
   - Share with colleagues

### Pre-built Templates

#### Academic Reports
- **Student Enrollment Report**: Comprehensive student demographics and enrollment data
- **Academic Performance Report**: Student grades and performance analytics
- **Attendance Summary Report**: Attendance tracking and statistics
- **Teacher Performance Report**: Teacher effectiveness metrics

#### Financial Reports
- **Fee Collection Report**: Payment status and outstanding amounts
- **Revenue Analysis Report**: Financial trends and projections
- **Payment Method Analysis**: Payment method preferences and statistics

#### Administrative Reports
- **Class Demographics Report**: Class composition and statistics
- **Resource Utilization Report**: School resource usage analytics
- **Communication Analytics**: Message and communication statistics

### Query Builder Guide

#### Basic Filters
```json
{
  "field": "students.grade_level",
  "operator": "equals",
  "value": "10",
  "logic": "and"
}
```

#### Advanced Filters
```json
{
  "field": "grades.percentage",
  "operator": "between",
  "value": [80, 100],
  "logic": "and"
}
```

#### Joins
```json
{
  "type": "left",
  "table": "school_classes",
  "first": "students.class_id",
  "second": "school_classes.id"
}
```

#### Grouping and Aggregation
```json
{
  "fields": ["students.class_id"],
  "aggregate": {
    "student_count": "count",
    "average_grade": "avg"
  }
}
```

### Scheduling Reports

1. **Create a Schedule**
   ```
   Navigate to: /reports/schedules/create
   ```

2. **Configure Frequency**
   - Daily, Weekly, Monthly, Quarterly, Yearly
   - Custom time settings
   - Specific days of week/month

3. **Set Recipients**
   - Add email addresses
   - Role-based recipients
   - Dynamic recipient lists

4. **Choose Export Formats**
   - PDF for presentation
   - Excel for analysis
   - CSV for data processing

### Sharing and Collaboration

#### Sharing Reports
```php
// Share with specific users
POST /reports/{report}/shares/share
{
  "user_ids": [1, 2, 3],
  "permission_level": "view", // view, edit, execute
  "expires_at": "2024-12-31"
}
```

#### Adding Comments
```php
// Add collaboration comments
POST /reports/{report}/comments
{
  "comment": "Great analysis! Could we add quarterly comparisons?"
}
```

#### Bookmarking
```php
// Bookmark favorite reports
POST /reports/{report}/bookmark
{
  "name": "Monthly Performance Review"
}
```

## 🔧 API Reference

### Report Execution
```http
POST /reports/{id}/execute
Content-Type: application/json

{
  "parameters": {
    "start_date": "2024-01-01",
    "end_date": "2024-12-31",
    "class_id": 5
  },
  "format": "pdf"
}
```

### Data Source Fields
```http
GET /reports/api/data-sources/{id}/fields
```

### Report Preview
```http
POST /reports/{id}/preview
Content-Type: application/json

{
  "parameters": {},
  "limit": 50
}
```

## 🎨 Customization

### Custom Formatting
```json
{
  "fields": {
    "amount": {
      "type": "currency",
      "symbol": "₦",
      "decimals": 2
    },
    "date": {
      "type": "date",
      "format": "M d, Y"
    },
    "percentage": {
      "type": "percentage",
      "decimals": 1
    }
  }
}
```

### Layout Configuration
```json
{
  "orientation": "landscape",
  "page_size": "A4",
  "margins": {
    "top": 20,
    "right": 20,
    "bottom": 20,
    "left": 20
  },
  "header": {
    "title": "Custom Report Title",
    "show_date": true,
    "show_logo": true
  },
  "footer": {
    "show_page_numbers": true,
    "show_totals": true
  }
}
```

## 🔒 Security and Permissions

### Role-Based Access Control

The system implements comprehensive role-based permissions:

- **Super Admin**: Full system access
- **Admin**: Create and manage reports
- **Teacher**: Access to class-related reports
- **Parent**: Access to child-specific reports
- **Student**: Access to personal reports

### Data Source Permissions
```json
{
  "roles": ["super_admin", "admin", "teacher"],
  "users": [1, 2, 3],
  "public": false
}
```

### Report Sharing Permissions
- **View**: Can view and execute reports
- **Edit**: Can modify report configuration
- **Execute**: Can run reports and download results

## 📈 Performance Optimization

### Query Optimization
- Automatic query analysis and optimization
- Index suggestions for frequently used filters
- Pagination for large datasets
- Caching for expensive operations

### Export Optimization
- Chunked processing for large reports
- Background job processing
- Temporary file cleanup
- Memory usage optimization

## 🔍 Monitoring and Analytics

### Report Usage Analytics
- Most popular reports
- Execution frequency and patterns
- Performance metrics
- User engagement statistics

### System Health Monitoring
- Query performance tracking
- Export success rates
- Error rate monitoring
- Resource usage analytics

## 🚨 Troubleshooting

### Common Issues

#### Report Execution Fails
1. Check data source permissions
2. Validate query syntax
3. Review filter parameters
4. Check available memory

#### Export Errors
1. Verify export dependencies
2. Check file permissions
3. Review storage space
4. Validate data types

#### Permission Denied
1. Verify user roles
2. Check data source permissions
3. Review report sharing settings
4. Validate system permissions

### Debug Mode
```bash
# Enable debug logging
APP_DEBUG=true
LOG_LEVEL=debug

# Check logs
tail -f storage/logs/laravel.log
```

## 🛡️ Backup and Recovery

### Database Backup
```bash
# Backup report system tables
mysqldump -u username -p database_name \
  data_sources report_templates custom_reports \
  report_schedules report_executions report_shares \
  > reports_backup.sql
```

### File Backup
```bash
# Backup generated reports
tar -czf reports_files_backup.tar.gz storage/app/reports/
```

## 🚀 Deployment

### Production Considerations

1. **Environment Configuration**
   ```env
   REPORT_CACHE_DURATION=3600
   REPORT_MAX_EXECUTION_TIME=300
   REPORT_MAX_EXPORT_RECORDS=50000
   REPORT_CLEANUP_DAYS=30
   ```

2. **Queue Configuration**
   ```bash
   # Process report generation in background
   php artisan queue:work --queue=reports
   ```

3. **Cron Jobs**
   ```bash
   # Schedule automatic report generation
   * * * * * cd /path-to-app && php artisan schedule:run >> /dev/null 2>&1
   ```

## 📚 Additional Resources

- [Query Builder Documentation](docs/query-builder.md)
- [Template Development Guide](docs/templates.md)
- [API Documentation](docs/api.md)
- [Troubleshooting Guide](docs/troubleshooting.md)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Add comprehensive tests
4. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🎉 Conclusion

The Flexible Report Generation System provides a powerful, user-friendly solution for creating, managing, and sharing reports in school management systems. With its drag-and-drop interface, advanced query builder, and comprehensive sharing features, it empowers users to generate insights from their data efficiently and effectively.

For support or questions, please refer to the documentation or contact the development team. 