<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataSource;
use App\Models\ReportTemplate;
use App\Models\User;

class ReportSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->createDataSources();
        $this->createReportTemplates();
    }

    private function createDataSources(): void
    {
        $dataSources = [
            [
                'name' => 'Students',
                'description' => 'Student information and enrollment data',
                'type' => 'table',
                'source_identifier' => 'students',
                'fields_config' => [
                    'fields' => [
                        'id' => ['label' => 'ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'first_name' => ['label' => 'First Name', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'last_name' => ['label' => 'Last Name', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'email' => ['label' => 'Email', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'phone' => ['label' => 'Phone', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'date_of_birth' => ['label' => 'Date of Birth', 'type' => 'date', 'sortable' => true, 'filterable' => true, 'format' => 'date'],
                        'gender' => ['label' => 'Gender', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'admission_number' => ['label' => 'Admission Number', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'class_id' => ['label' => 'Class ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'roll_number' => ['label' => 'Roll Number', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'address' => ['label' => 'Address', 'type' => 'text', 'sortable' => false, 'filterable' => true, 'searchable' => true],
                        'created_at' => ['label' => 'Enrollment Date', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                        'updated_at' => ['label' => 'Last Updated', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                    ]
                ],
                'relationships' => [
                    'class' => ['type' => 'belongs_to', 'foreign_key' => 'class_id', 'related_table' => 'classes'],
                    'grades' => ['type' => 'has_many', 'foreign_key' => 'student_id', 'related_table' => 'grades'],
                    'attendance' => ['type' => 'has_many', 'foreign_key' => 'student_id', 'related_table' => 'attendance'],
                    'fee_payments' => ['type' => 'has_many', 'foreign_key' => 'student_id', 'related_table' => 'fee_payments'],
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
            ],
            [
                'name' => 'Teachers',
                'description' => 'Teacher information and employment data',
                'type' => 'table',
                'source_identifier' => 'teachers',
                'fields_config' => [
                    'fields' => [
                        'id' => ['label' => 'ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'first_name' => ['label' => 'First Name', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'last_name' => ['label' => 'Last Name', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'email' => ['label' => 'Email', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'phone' => ['label' => 'Phone', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'subject_specialization' => ['label' => 'Subject Specialization', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'qualification' => ['label' => 'Qualification', 'type' => 'string', 'sortable' => true, 'filterable' => true, 'searchable' => true],
                        'experience_years' => ['label' => 'Experience (Years)', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'hire_date' => ['label' => 'Hire Date', 'type' => 'date', 'sortable' => true, 'filterable' => true, 'format' => 'date'],
                        'salary' => ['label' => 'Salary', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'currency', 'symbol' => '₦'],
                        'created_at' => ['label' => 'Created Date', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                    ]
                ],
                'relationships' => [
                    'subjects' => ['type' => 'has_many', 'foreign_key' => 'teacher_id', 'related_table' => 'subjects'],
                    'classes' => ['type' => 'has_many', 'foreign_key' => 'class_teacher_id', 'related_table' => 'classes'],
                    'grades' => ['type' => 'has_many', 'foreign_key' => 'teacher_id', 'related_table' => 'grades'],
                ],
                'permissions' => ['roles' => ['super_admin', 'admin']],
            ],
            [
                'name' => 'Grades',
                'description' => 'Student academic performance and grades',
                'type' => 'table',
                'source_identifier' => 'grades',
                'fields_config' => [
                    'fields' => [
                        'id' => ['label' => 'ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'student_id' => ['label' => 'Student ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'subject_id' => ['label' => 'Subject ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'teacher_id' => ['label' => 'Teacher ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'assessment_type' => ['label' => 'Assessment Type', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'marks_obtained' => ['label' => 'Marks Obtained', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'number'],
                        'total_marks' => ['label' => 'Total Marks', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'number'],
                        'percentage' => ['label' => 'Percentage', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'percentage'],
                        'grade' => ['label' => 'Grade', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'academic_term_id' => ['label' => 'Academic Term ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'created_at' => ['label' => 'Created Date', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                    ]
                ],
                'relationships' => [
                    'student' => ['type' => 'belongs_to', 'foreign_key' => 'student_id', 'related_table' => 'students'],
                    'subject' => ['type' => 'belongs_to', 'foreign_key' => 'subject_id', 'related_table' => 'subjects'],
                    'teacher' => ['type' => 'belongs_to', 'foreign_key' => 'teacher_id', 'related_table' => 'teachers'],
                    'academic_term' => ['type' => 'belongs_to', 'foreign_key' => 'academic_term_id', 'related_table' => 'academic_terms'],
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
            ],
            [
                'name' => 'Fee Payments',
                'description' => 'Student fee payment records and financial transactions',
                'type' => 'table',
                'source_identifier' => 'fee_payments',
                'fields_config' => [
                    'fields' => [
                        'id' => ['label' => 'ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'student_id' => ['label' => 'Student ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'academic_term_id' => ['label' => 'Academic Term ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'amount_due' => ['label' => 'Amount Due', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'currency', 'symbol' => '₦'],
                        'amount_paid' => ['label' => 'Amount Paid', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'currency', 'symbol' => '₦'],
                        'balance' => ['label' => 'Balance', 'type' => 'decimal', 'sortable' => true, 'filterable' => true, 'format' => 'currency', 'symbol' => '₦'],
                        'due_date' => ['label' => 'Due Date', 'type' => 'date', 'sortable' => true, 'filterable' => true, 'format' => 'date'],
                        'paid_date' => ['label' => 'Paid Date', 'type' => 'date', 'sortable' => true, 'filterable' => true, 'format' => 'date'],
                        'payment_method' => ['label' => 'Payment Method', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'status' => ['label' => 'Status', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'created_at' => ['label' => 'Created Date', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                    ]
                ],
                'relationships' => [
                    'student' => ['type' => 'belongs_to', 'foreign_key' => 'student_id', 'related_table' => 'students'],
                    'academic_term' => ['type' => 'belongs_to', 'foreign_key' => 'academic_term_id', 'related_table' => 'academic_terms'],
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'accountant']],
            ],
            [
                'name' => 'Attendance',
                'description' => 'Student attendance records and statistics',
                'type' => 'table',
                'source_identifier' => 'attendance',
                'fields_config' => [
                    'fields' => [
                        'id' => ['label' => 'ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'student_id' => ['label' => 'Student ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'class_id' => ['label' => 'Class ID', 'type' => 'integer', 'sortable' => true, 'filterable' => true],
                        'date' => ['label' => 'Date', 'type' => 'date', 'sortable' => true, 'filterable' => true, 'format' => 'date'],
                        'status' => ['label' => 'Status', 'type' => 'string', 'sortable' => true, 'filterable' => true],
                        'check_in_time' => ['label' => 'Check In Time', 'type' => 'time', 'sortable' => true, 'filterable' => true, 'format' => 'time'],
                        'check_out_time' => ['label' => 'Check Out Time', 'type' => 'time', 'sortable' => true, 'filterable' => true, 'format' => 'time'],
                        'remarks' => ['label' => 'Remarks', 'type' => 'text', 'sortable' => false, 'filterable' => true, 'searchable' => true],
                        'created_at' => ['label' => 'Created Date', 'type' => 'datetime', 'sortable' => true, 'filterable' => true, 'format' => 'datetime'],
                    ]
                ],
                'relationships' => [
                    'student' => ['type' => 'belongs_to', 'foreign_key' => 'student_id', 'related_table' => 'students'],
                    'class' => ['type' => 'belongs_to', 'foreign_key' => 'class_id', 'related_table' => 'classes'],
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
            ],
        ];

        foreach ($dataSources as $dataSourceData) {
            DataSource::create($dataSourceData);
        }
    }

    private function createReportTemplates(): void
    {
        $superAdmin = User::whereHas('role', function ($query) {
            $query->where('slug', 'super_admin');
        })->first();

        if (!$superAdmin) {
            $superAdmin = User::first();
        }

        $templates = [
            [
                'name' => 'Student Enrollment Report',
                'description' => 'Comprehensive report on student enrollment statistics and demographics',
                'category' => 'academic',
                'type' => 'system',
                'fields_config' => [
                    'fields' => [
                        'students.admission_number' => ['label' => 'Admission Number', 'required' => true],
                        'students.first_name' => ['label' => 'First Name', 'required' => true],
                        'students.last_name' => ['label' => 'Last Name', 'required' => true],
                        'students.email' => ['label' => 'Email', 'required' => false],
                        'students.phone' => ['label' => 'Phone', 'required' => false],
                        'students.gender' => ['label' => 'Gender', 'required' => false],
                        'students.date_of_birth' => ['label' => 'Date of Birth', 'required' => false],
                        'students.created_at' => ['label' => 'Enrollment Date', 'required' => true],
                        'classes.name' => ['label' => 'Class', 'required' => true],
                        'classes.section' => ['label' => 'Section', 'required' => false],
                    ]
                ],
                'layout_config' => [
                    'default' => [
                        'orientation' => 'landscape',
                        'page_size' => 'A4',
                        'margins' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20],
                        'header' => ['title' => 'Student Enrollment Report', 'show_date' => true],
                        'footer' => ['show_page_numbers' => true],
                    ]
                ],
                'query_config' => [
                    'data_source_id' => 1, // Students data source
                    'joins' => [
                        ['type' => 'left', 'table' => 'classes', 'first' => 'students.class_id', 'second' => 'classes.id']
                    ],
                    'fields' => [
                        'students.admission_number',
                        'students.first_name',
                        'students.last_name',
                        'students.email',
                        'students.phone',
                        'students.gender',
                        'students.date_of_birth',
                        'students.created_at',
                        'classes.name as class_name',
                        'classes.section'
                    ],
                    'conditions' => [],
                    'order_by' => [
                        ['field' => 'students.created_at', 'direction' => 'desc']
                    ]
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
                'is_system_template' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'name' => 'Academic Performance Report',
                'description' => 'Detailed analysis of student academic performance across subjects',
                'category' => 'academic',
                'type' => 'system',
                'fields_config' => [
                    'fields' => [
                        'students.admission_number' => ['label' => 'Admission Number', 'required' => true],
                        'students.first_name' => ['label' => 'First Name', 'required' => true],
                        'students.last_name' => ['label' => 'Last Name', 'required' => true],
                        'subjects.name' => ['label' => 'Subject', 'required' => true],
                        'grades.assessment_type' => ['label' => 'Assessment Type', 'required' => true],
                        'grades.marks_obtained' => ['label' => 'Marks Obtained', 'required' => true],
                        'grades.total_marks' => ['label' => 'Total Marks', 'required' => true],
                        'grades.percentage' => ['label' => 'Percentage', 'required' => true],
                        'grades.grade' => ['label' => 'Grade', 'required' => true],
                        'academic_terms.name' => ['label' => 'Academic Term', 'required' => true],
                    ]
                ],
                'layout_config' => [
                    'default' => [
                        'orientation' => 'landscape',
                        'page_size' => 'A4',
                        'margins' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20],
                        'header' => ['title' => 'Academic Performance Report', 'show_date' => true],
                        'footer' => ['show_page_numbers' => true],
                    ]
                ],
                'query_config' => [
                    'data_source_id' => 3, // Grades data source
                    'joins' => [
                        ['type' => 'left', 'table' => 'students', 'first' => 'grades.student_id', 'second' => 'students.id'],
                        ['type' => 'left', 'table' => 'subjects', 'first' => 'grades.subject_id', 'second' => 'subjects.id'],
                        ['type' => 'left', 'table' => 'academic_terms', 'first' => 'grades.academic_term_id', 'second' => 'academic_terms.id']
                    ],
                    'fields' => [
                        'students.admission_number',
                        'students.first_name',
                        'students.last_name',
                        'subjects.name as subject_name',
                        'grades.assessment_type',
                        'grades.marks_obtained',
                        'grades.total_marks',
                        'grades.percentage',
                        'grades.grade',
                        'academic_terms.name as term_name'
                    ],
                    'conditions' => [],
                    'order_by' => [
                        ['field' => 'students.admission_number', 'direction' => 'asc'],
                        ['field' => 'subjects.name', 'direction' => 'asc']
                    ]
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
                'is_system_template' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'name' => 'Fee Collection Report',
                'description' => 'Comprehensive report on fee collection status and outstanding amounts',
                'category' => 'financial',
                'type' => 'system',
                'fields_config' => [
                    'fields' => [
                        'students.admission_number' => ['label' => 'Admission Number', 'required' => true],
                        'students.first_name' => ['label' => 'First Name', 'required' => true],
                        'students.last_name' => ['label' => 'Last Name', 'required' => true],
                        'students.phone' => ['label' => 'Phone', 'required' => false],
                        'fee_payments.amount_due' => ['label' => 'Amount Due', 'required' => true],
                        'fee_payments.amount_paid' => ['label' => 'Amount Paid', 'required' => true],
                        'fee_payments.balance' => ['label' => 'Balance', 'required' => true],
                        'fee_payments.due_date' => ['label' => 'Due Date', 'required' => true],
                        'fee_payments.paid_date' => ['label' => 'Paid Date', 'required' => false],
                        'fee_payments.payment_method' => ['label' => 'Payment Method', 'required' => false],
                        'fee_payments.status' => ['label' => 'Status', 'required' => true],
                        'academic_terms.name' => ['label' => 'Academic Term', 'required' => true],
                    ]
                ],
                'layout_config' => [
                    'default' => [
                        'orientation' => 'landscape',
                        'page_size' => 'A4',
                        'margins' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20],
                        'header' => ['title' => 'Fee Collection Report', 'show_date' => true],
                        'footer' => ['show_page_numbers' => true, 'show_totals' => true],
                    ]
                ],
                'query_config' => [
                    'data_source_id' => 4, // Fee Payments data source
                    'joins' => [
                        ['type' => 'left', 'table' => 'students', 'first' => 'fee_payments.student_id', 'second' => 'students.id'],
                        ['type' => 'left', 'table' => 'academic_terms', 'first' => 'fee_payments.academic_term_id', 'second' => 'academic_terms.id']
                    ],
                    'fields' => [
                        'students.admission_number',
                        'students.first_name',
                        'students.last_name',
                        'students.phone',
                        'fee_payments.amount_due',
                        'fee_payments.amount_paid',
                        'fee_payments.balance',
                        'fee_payments.due_date',
                        'fee_payments.paid_date',
                        'fee_payments.payment_method',
                        'fee_payments.status',
                        'academic_terms.name as term_name'
                    ],
                    'conditions' => [],
                    'order_by' => [
                        ['field' => 'fee_payments.due_date', 'direction' => 'asc']
                    ]
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'accountant']],
                'is_system_template' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'name' => 'Attendance Summary Report',
                'description' => 'Monthly attendance summary with statistics and analysis',
                'category' => 'attendance',
                'type' => 'system',
                'fields_config' => [
                    'fields' => [
                        'students.admission_number' => ['label' => 'Admission Number', 'required' => true],
                        'students.first_name' => ['label' => 'First Name', 'required' => true],
                        'students.last_name' => ['label' => 'Last Name', 'required' => true],
                        'classes.name' => ['label' => 'Class', 'required' => true],
                        'attendance.date' => ['label' => 'Date', 'required' => true],
                        'attendance.status' => ['label' => 'Status', 'required' => true],
                        'attendance.check_in_time' => ['label' => 'Check In Time', 'required' => false],
                        'attendance.check_out_time' => ['label' => 'Check Out Time', 'required' => false],
                        'attendance.remarks' => ['label' => 'Remarks', 'required' => false],
                    ]
                ],
                'layout_config' => [
                    'default' => [
                        'orientation' => 'landscape',
                        'page_size' => 'A4',
                        'margins' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20],
                        'header' => ['title' => 'Attendance Summary Report', 'show_date' => true],
                        'footer' => ['show_page_numbers' => true],
                    ]
                ],
                'query_config' => [
                    'data_source_id' => 5, // Attendance data source
                    'joins' => [
                        ['type' => 'left', 'table' => 'students', 'first' => 'attendance.student_id', 'second' => 'students.id'],
                        ['type' => 'left', 'table' => 'school_classes', 'first' => 'attendance.class_id', 'second' => 'school_classes.id']
                    ],
                    'fields' => [
                        'students.admission_number',
                        'students.first_name',
                        'students.last_name',
                        'school_classes.name as class_name',
                        'attendance.date',
                        'attendance.status',
                        'attendance.check_in_time',
                        'attendance.check_out_time',
                        'attendance.remarks'
                    ],
                    'conditions' => [],
                    'order_by' => [
                        ['field' => 'attendance.date', 'direction' => 'desc'],
                        ['field' => 'students.admission_number', 'direction' => 'asc']
                    ]
                ],
                'permissions' => ['roles' => ['super_admin', 'admin', 'teacher']],
                'is_system_template' => true,
                'created_by' => $superAdmin->id,
            ],
            [
                'name' => 'Teacher Performance Report',
                'description' => 'Analysis of teacher performance based on student outcomes',
                'category' => 'administrative',
                'type' => 'system',
                'fields_config' => [
                    'fields' => [
                        'teachers.first_name' => ['label' => 'First Name', 'required' => true],
                        'teachers.last_name' => ['label' => 'Last Name', 'required' => true],
                        'teachers.email' => ['label' => 'Email', 'required' => true],
                        'teachers.subject_specialization' => ['label' => 'Subject Specialization', 'required' => true],
                        'teachers.qualification' => ['label' => 'Qualification', 'required' => false],
                        'teachers.experience_years' => ['label' => 'Experience (Years)', 'required' => false],
                        'teachers.hire_date' => ['label' => 'Hire Date', 'required' => false],
                        'subjects.name' => ['label' => 'Subject', 'required' => true],
                        'grades.percentage' => ['label' => 'Average Performance', 'required' => true],
                    ]
                ],
                'layout_config' => [
                    'default' => [
                        'orientation' => 'landscape',
                        'page_size' => 'A4',
                        'margins' => ['top' => 20, 'right' => 20, 'bottom' => 20, 'left' => 20],
                        'header' => ['title' => 'Teacher Performance Report', 'show_date' => true],
                        'footer' => ['show_page_numbers' => true],
                    ]
                ],
                'query_config' => [
                    'data_source_id' => 2, // Teachers data source
                    'joins' => [
                        ['type' => 'left', 'table' => 'grades', 'first' => 'teachers.id', 'second' => 'grades.teacher_id'],
                        ['type' => 'left', 'table' => 'subjects', 'first' => 'grades.subject_id', 'second' => 'subjects.id']
                    ],
                    'fields' => [
                        'teachers.first_name',
                        'teachers.last_name',
                        'teachers.email',
                        'teachers.subject_specialization',
                        'teachers.qualification',
                        'teachers.experience_years',
                        'teachers.hire_date',
                        'subjects.name as subject_name',
                        'grades.percentage'
                    ],
                    'group_by' => ['teachers.id', 'subjects.id'],
                    'conditions' => [],
                    'order_by' => [
                        ['field' => 'teachers.last_name', 'direction' => 'asc']
                    ]
                ],
                'permissions' => ['roles' => ['super_admin', 'admin']],
                'is_system_template' => true,
                'created_by' => $superAdmin->id,
            ],
        ];

        foreach ($templates as $templateData) {
            ReportTemplate::create($templateData);
        }
    }
} 