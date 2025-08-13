<?php

return [
    // Super Admin Permissions - Full system access
    'super_admin' => [
        // School management
        'manage_schools',
        'create_schools',
        'edit_schools',
        'delete_schools',
        
        // User management
        'manage_users',
        'create_users',
        'edit_users',
        'delete_users',
        'view_all_users',
        
        // Role management
        'manage_roles',
        'assign_roles',
        
        // System settings
        'manage_system_settings',
        'view_system_reports',
        'manage_academic_terms',
        
        // Subject management
        'manage_subjects',
        'create_subjects',
        'edit_subjects',
        'delete_subjects',
        'view_all_subjects',
        
        // Full access to all modules
        'access_all_modules',
        'view_all_data',
        'manage_financial_records',
        
        // Communication permissions
        'manage_all_communications',
        'send_system_announcements',
        'view_all_conversations',
        'moderate_communications',
        'manage_notification_settings',
    ],
    
    // Parent Permissions - Access to children's information
    'parent' => [
        // Children information
        'view_children_info',
        'view_children_grades',
        'view_children_attendance',
        'view_children_timetable',
        'view_children_fee_payments',
        
        // Communication
        'send_messages_to_teachers',
        'receive_school_communications',
        'acknowledge_communications',
        'view_children_progress_reports',
        'start_parent_teacher_conversations',
        'receive_class_announcements',
        'manage_own_notification_settings',
        
        // Profile management
        'edit_own_profile',
        'view_own_profile',
    ],
    
    // Subject Teacher Permissions - Grade management for their subjects
    'subject_teacher' => [
        // Grade management
        'manage_subject_grades',
        'create_grades',
        'edit_grades',
        'view_subject_students',
        
        // Class subject management
        'view_assigned_subjects',
        'view_subjects',
        'manage_class_subjects',
        
        // Communication
        'send_messages_to_parents',
        'send_messages_to_students',
        'create_announcements',
        'create_class_communications',
        'respond_to_parent_messages',
        'manage_class_conversations',
        'send_subject_notifications',
        'manage_own_notification_settings',
        
        // Reports
        'generate_subject_reports',
        'view_student_performance',
        
        // Profile management
        'edit_own_profile',
        'view_own_profile',
    ],
    
    // Class Teacher Permissions - Overall class management
    'class_teacher' => [
        // All subject teacher permissions
        'manage_subject_grades',
        'create_grades',
        'edit_grades',
        'view_subject_students',
        'view_assigned_subjects',
        'view_subjects',
        'manage_class_subjects',
        'send_messages_to_parents',
        'send_messages_to_students',
        'create_announcements',
        'create_class_communications',
        'respond_to_parent_messages',
        'manage_class_conversations',
        'send_subject_notifications',
        'generate_subject_reports',
        'view_student_performance',
        
        // Additional class management permissions
        'manage_class_students',
        'view_class_attendance',
        'manage_class_timetable',
        'view_class_financial_info',
        'generate_class_reports',
        'monitor_student_progress',
        'access_parent_communications',
        
        // Enhanced communication permissions
        'send_class_wide_announcements',
        'create_parent_teacher_conferences',
        'manage_class_communication_groups',
        'send_urgent_notifications',
        'moderate_class_discussions',
        'manage_own_notification_settings',
        
        // Student monitoring
        'view_all_student_grades',
        'manage_student_behavior_records',
        'coordinate_with_subject_teachers',
        
        // Profile management
        'edit_own_profile',
        'view_own_profile',
    ],
    
    // Student Permissions - Limited access to own information
    'student' => [
        // Own information access
        'view_own_grades',
        'view_own_attendance',
        'view_own_timetable',
        'view_own_fee_payments',
        'view_own_profile',
        'edit_own_profile',
        
        // Communication
        'receive_teacher_communications',
        'receive_school_announcements',
        'acknowledge_communications',
        'send_messages_to_teachers',
        'send_messages_to_classmates',
        'participate_in_class_discussions',
        'view_class_announcements',
        'manage_own_notification_settings',
        
        // Academic
        'view_class_subjects',
        'view_academic_calendar',
    ],
]; 