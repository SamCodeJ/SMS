<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design System Examples - School Management System</title>
    
    <!-- Include your design system CSS -->
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    
    <!-- Optional: Include Tailwind CSS if you want to use it alongside -->
    <!-- <link rel="stylesheet" href="{{ mix('css/app.css') }}"> -->
</head>
<body>
    <div class="container">
        <header class="p-8">
            <h1 class="text-primary">Design System Examples</h1>
            <p class="text-muted">A comprehensive showcase of the educational design system components</p>
        </header>

        <!-- Color Palette Section -->
        <section class="m-8">
            <h2 class="text-secondary">Color Palette</h2>
            
            <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1">
                <!-- Primary Colors -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Primary (Education Blue)</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-2">
                            <div style="background: var(--primary-100); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--primary-300); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--primary-500); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--primary-700); height: 40px; border-radius: var(--radius-md);"></div>
                        </div>
                    </div>
                </div>

                <!-- Secondary Colors -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Secondary (Academic Green)</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-2">
                            <div style="background: var(--secondary-100); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--secondary-300); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--secondary-500); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--secondary-700); height: 40px; border-radius: var(--radius-md);"></div>
                        </div>
                    </div>
                </div>

                <!-- Accent Colors -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Accent (Innovation Purple)</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-2">
                            <div style="background: var(--accent-100); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--accent-300); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--accent-500); height: 40px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--accent-700); height: 40px; border-radius: var(--radius-md);"></div>
                        </div>
                    </div>
                </div>

                <!-- Semantic Colors -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Semantic Colors</h3>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-2">
                            <div style="background: var(--success-400); height: 30px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--warning-400); height: 30px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--error-400); height: 30px; border-radius: var(--radius-md);"></div>
                            <div style="background: var(--info-400); height: 30px; border-radius: var(--radius-md);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Typography Section -->
        <section class="m-8">
            <h2 class="text-secondary">Typography System</h2>
            
            <div class="grid lg:grid-cols-2 grid-cols-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Headings</h3>
                    </div>
                    <div class="card-body">
                        <h1>Heading 1 - Main Title</h1>
                        <h2>Heading 2 - Section Title</h2>
                        <h3>Heading 3 - Subsection</h3>
                        <h4>Heading 4 - Component Title</h4>
                        <h5>Heading 5 - Small Title</h5>
                        <h6>Heading 6 - Smallest Title</h6>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Text Styles & Colors</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-lg">Large body text for important content</p>
                        <p class="text-base">Regular body text for normal content</p>
                        <p class="text-sm">Small text for captions and notes</p>
                        <p class="text-xs">Extra small text for metadata</p>
                        
                        <div class="m-4">
                            <p class="text-primary">Primary colored text</p>
                            <p class="text-secondary">Secondary colored text</p>
                            <p class="text-accent">Accent colored text</p>
                            <p class="text-success">Success colored text</p>
                            <p class="text-warning">Warning colored text</p>
                            <p class="text-error">Error colored text</p>
                            <p class="text-muted">Muted colored text</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Button System -->
        <section class="m-8">
            <h2 class="text-secondary">Button System</h2>
            
            <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1">
                <!-- Primary Buttons -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Primary Buttons</h3>
                    </div>
                    <div class="card-body">
                        <div class="flex flex-col items-center">
                            <button class="btn btn-primary btn-lg m-2">Large Primary</button>
                            <button class="btn btn-primary btn-md m-2">Medium Primary</button>
                            <button class="btn btn-primary btn-sm m-2">Small Primary</button>
                            <button class="btn btn-primary btn-xs m-2">Extra Small</button>
                        </div>
                    </div>
                </div>

                <!-- Secondary & Accent Buttons -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Secondary & Accent</h3>
                    </div>
                    <div class="card-body">
                        <div class="flex flex-col items-center">
                            <button class="btn btn-secondary m-2">Secondary Button</button>
                            <button class="btn btn-accent m-2">Accent Button</button>
                            <button class="btn btn-outline-primary m-2">Outline Primary</button>
                            <button class="btn btn-outline-secondary m-2">Outline Secondary</button>
                        </div>
                    </div>
                </div>

                <!-- Ghost & Disabled -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Ghost & States</h3>
                    </div>
                    <div class="card-body">
                        <div class="flex flex-col items-center">
                            <button class="btn btn-ghost m-2">Ghost Button</button>
                            <button class="btn btn-primary m-2" disabled>Disabled Primary</button>
                            <button class="btn btn-outline-primary m-2" disabled>Disabled Outline</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form Elements -->
        <section class="m-8">
            <h2 class="text-secondary">Form Elements</h2>
            
            <div class="grid lg:grid-cols-2 grid-cols-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Input Elements</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Student Name</label>
                            <input type="text" class="form-input" placeholder="Enter student name">
                            <div class="form-help">Please enter the full name of the student</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Grade Level</label>
                            <select class="form-select">
                                <option>Select grade level</option>
                                <option>Grade 1</option>
                                <option>Grade 2</option>
                                <option>Grade 3</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Comments</label>
                            <textarea class="form-textarea" placeholder="Enter additional comments"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox">
                                <span class="form-label m-2">Active Student</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Validation States</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label">Valid Input</label>
                            <input type="text" class="form-input is-valid" value="John Doe">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Invalid Input</label>
                            <input type="text" class="form-input is-invalid" value="Invalid data">
                            <div class="form-error">This field is required</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Disabled Input</label>
                            <input type="text" class="form-input" disabled value="Disabled field">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Alerts & Badges -->
        <section class="m-8">
            <h2 class="text-secondary">Alerts & Badges</h2>
            
            <div class="grid lg:grid-cols-2 grid-cols-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Alert Messages</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <div class="alert-title">Success!</div>
                            Student record has been successfully created.
                        </div>

                        <div class="alert alert-warning">
                            <div class="alert-title">Warning</div>
                            Please review the attendance data before submitting.
                        </div>

                        <div class="alert alert-error">
                            <div class="alert-title">Error</div>
                            Failed to save the grade. Please try again.
                        </div>

                        <div class="alert alert-info">
                            <div class="alert-title">Information</div>
                            New semester starts on September 1st, 2024.
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Status Badges</h3>
                    </div>
                    <div class="card-body">
                        <div class="m-2">
                            <span class="badge badge-primary m-1">Primary</span>
                            <span class="badge badge-secondary m-1">Secondary</span>
                            <span class="badge badge-accent m-1">Accent</span>
                        </div>

                        <div class="m-2">
                            <span class="badge badge-success m-1">Active</span>
                            <span class="badge badge-warning m-1">Pending</span>
                            <span class="badge badge-error m-1">Inactive</span>
                            <span class="badge badge-info m-1">Info</span>
                        </div>

                        <div class="m-2">
                            <span class="badge badge-sm badge-primary m-1">Small</span>
                            <span class="badge badge-primary m-1">Medium</span>
                            <span class="badge badge-lg badge-primary m-1">Large</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Navigation -->
        <section class="m-8">
            <h2 class="text-secondary">Navigation Elements</h2>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Navigation Links</h3>
                </div>
                <div class="card-body">
                    <nav class="nav">
                        <a href="#" class="nav-link active">Dashboard</a>
                        <a href="#" class="nav-link">Students</a>
                        <a href="#" class="nav-link">Teachers</a>
                        <a href="#" class="nav-link">Classes</a>
                        <a href="#" class="nav-link">Reports</a>
                        <a href="#" class="nav-link">Settings</a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- Tables -->
        <section class="m-8">
            <h2 class="text-secondary">Data Tables</h2>
            
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th>GPA</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>STU001</td>
                            <td>Alice Johnson</td>
                            <td>Grade 10</td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td>3.8</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-secondary">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>STU002</td>
                            <td>Bob Smith</td>
                            <td>Grade 11</td>
                            <td><span class="badge badge-warning">Pending</span></td>
                            <td>3.2</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-secondary">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <td>STU003</td>
                            <td>Carol Davis</td>
                            <td>Grade 9</td>
                            <td><span class="badge badge-success">Active</span></td>
                            <td>4.0</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary">View</button>
                                <button class="btn btn-sm btn-outline-secondary">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Card Variations -->
        <section class="m-8">
            <h2 class="text-secondary">Card Variations</h2>
            
            <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1">
                <!-- Standard Card -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Student Statistics</h3>
                        <p class="card-subtitle">Current semester overview</p>
                    </div>
                    <div class="card-body">
                        <div class="text-3xl font-bold text-primary">1,234</div>
                        <p class="text-muted">Total Students</p>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-sm btn-primary">View Details</button>
                    </div>
                </div>

                <!-- Elevated Card -->
                <div class="card card-elevated">
                    <div class="card-header">
                        <h3 class="card-title">Teacher Count</h3>
                        <p class="card-subtitle">Active faculty members</p>
                    </div>
                    <div class="card-body">
                        <div class="text-3xl font-bold text-secondary">87</div>
                        <p class="text-muted">Active Teachers</p>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-sm btn-secondary">Manage</button>
                    </div>
                </div>

                <!-- Flat Card -->
                <div class="card card-flat">
                    <div class="card-header">
                        <h3 class="card-title">Grade Average</h3>
                        <p class="card-subtitle">School-wide performance</p>
                    </div>
                    <div class="card-body">
                        <div class="text-3xl font-bold text-accent">3.7</div>
                        <p class="text-muted">Overall GPA</p>
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-sm btn-accent">View Report</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Layout Grid -->
        <section class="m-8">
            <h2 class="text-secondary">Layout Grid System</h2>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Responsive Grid Examples</h3>
                </div>
                <div class="card-body">
                    <!-- 4 Column Grid on Large, 2 on Medium, 1 on Small -->
                    <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1">
                        <div class="p-4" style="background: var(--primary-100); border-radius: var(--radius-lg);">
                            <h4>Column 1</h4>
                            <p class="text-sm">Responsive content</p>
                        </div>
                        <div class="p-4" style="background: var(--secondary-100); border-radius: var(--radius-lg);">
                            <h4>Column 2</h4>
                            <p class="text-sm">Responsive content</p>
                        </div>
                        <div class="p-4" style="background: var(--accent-100); border-radius: var(--radius-lg);">
                            <h4>Column 3</h4>
                            <p class="text-sm">Responsive content</p>
                        </div>
                        <div class="p-4" style="background: var(--info-100); border-radius: var(--radius-lg);">
                            <h4>Column 4</h4>
                            <p class="text-sm">Responsive content</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Animation Examples -->
        <section class="m-8">
            <h2 class="text-secondary">Animation Classes</h2>
            
            <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1">
                <div class="card animate-fade-in">
                    <div class="card-body">
                        <h3 class="card-title">Fade In</h3>
                        <p>This card uses the fade-in animation</p>
                    </div>
                </div>

                <div class="card animate-fade-in-up">
                    <div class="card-body">
                        <h3 class="card-title">Fade In Up</h3>
                        <p>This card slides up while fading in</p>
                    </div>
                </div>

                <div class="card animate-slide-in-right">
                    <div class="card-body">
                        <h3 class="card-title">Slide In Right</h3>
                        <p>This card slides in from the left</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="p-8 text-center">
            <p class="text-muted">Design System for Laravel School Management System</p>
            <p class="text-sm text-muted">Built with modern CSS custom properties and responsive design</p>
        </footer>
    </div>

    <script>
        // Add some interactive functionality for demonstration
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.3s ease';
                });
            });

            // Button click animations
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('Button clicked:', this.textContent);
                });
            });
        });
    </script>
</body>
</html>