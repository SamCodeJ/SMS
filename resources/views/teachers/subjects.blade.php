@extends('layouts.teacher')

@section('title', 'My Subjects')

@push('styles')
<style>
    .subject-card {
        transition: all 0.3s ease;
        transform: translateY(0);
    }
    
    .subject-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stats-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .search-container {
        position: relative;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 1rem;
        overflow: hidden;
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out forwards;
        opacity: 0;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .subject-progress {
        background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        height: 4px;
        border-radius: 2px;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 opacity-90"></div>
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <div class="inline-flex items-center justify-center h-20 w-20 bg-white bg-opacity-20 rounded-2xl backdrop-blur-sm mb-6">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <h1 class="text-5xl font-bold text-white mb-4">My Subjects</h1>
                <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                    Manage your teaching subjects, track student progress, and access course materials
                </p>
                
                <!-- Quick Stats -->
                <div class="flex items-center justify-center space-x-8 mt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $subjects->total() }}</div>
                        <div class="text-sm text-blue-100">Total Subjects</div>
                    </div>
                    <div class="h-8 w-px bg-white bg-opacity-30"></div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $classes->count() }}</div>
                        <div class="text-sm text-blue-100">Classes Teaching</div>
                    </div>
                    <div class="h-8 w-px bg-white bg-opacity-30"></div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ $subjects->sum('students_count') }}</div>
                        <div class="text-sm text-blue-100">Total Students</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 pb-12">
        <!-- Search and Filters -->
        <div class="search-container p-6 mb-8 shadow-lg">
            <div class="flex flex-col lg:flex-row gap-4 items-center">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" 
                           id="subjectSearch" 
                           class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" 
                           placeholder="Search subjects by name or code...">
                </div>
                
                <div class="flex space-x-3">
                    <select class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent bg-white">
                        <option value="">All Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                    
                    <button class="px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl hover:from-indigo-600 hover:to-purple-700 transition-all duration-200 font-medium shadow-lg">
                        <svg class="h-5 w-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter
                    </button>
                </div>
            </div>
        </div>

        @if($subjects->count() > 0)
            <!-- Subjects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mb-12">
                @foreach($subjects as $subject)
                <div class="subject-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s">
                    <!-- Subject Header -->
                    <div class="relative p-6 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-600">
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white backdrop-blur-sm">
                                {{ $subject->code ?? 'N/A' }}
                            </span>
                        </div>
                        
                        <div class="pr-16">
                            <h3 class="text-2xl font-bold text-white mb-2 leading-tight">
                                {{ $subject->name }}
                            </h3>
                            <p class="text-indigo-100 text-sm">
                                {{ Str::limit($subject->description ?? 'No description available', 80) }}
                            </p>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs text-indigo-100 mb-1">
                                <span>Course Progress</span>
                                <span>{{ rand(60, 95) }}%</span>
                            </div>
                            <div class="w-full bg-white bg-opacity-20 rounded-full h-2">
                                <div class="subject-progress" style="width: {{ rand(60, 95) }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Subject Stats -->
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                <div class="text-2xl font-bold text-blue-600 mb-1">
                                    {{ $subject->students_count ?? 0 }}
                                </div>
                                <div class="text-xs text-blue-500 font-medium">Students</div>
                            </div>
                            
                            <div class="text-center p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                <div class="text-2xl font-bold text-green-600 mb-1">
                                    {{ $subject->classSubjects ? $subject->classSubjects->count() : 0 }}
                                </div>
                                <div class="text-xs text-green-500 font-medium">Classes</div>
                            </div>
                        </div>

                        <!-- Classes List -->
                        @if($subject->classSubjects && $subject->classSubjects->count() > 0)
                            <div class="mb-6">
                                <h4 class="text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <svg class="h-4 w-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    Classes Teaching
                                </h4>
                                <div class="space-y-2">
                                    @foreach($subject->classSubjects->take(3) as $classSubject)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                                            <div class="flex items-center">
                                                <div class="h-8 w-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center mr-3">
                                                    <span class="text-white text-xs font-bold">
                                                        {{ substr($classSubject->class->name ?? '', 0, 2) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 text-sm">
                                                        {{ $classSubject->class->name ?? 'Unknown Class' }}
                                                    </div>
                                                    <div class="text-xs text-gray-500">
                                                        {{ $classSubject->class->students->count() ?? 0 }} students
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-1">
                                                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                                                    Active
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    @if($subject->classSubjects && $subject->classSubjects->count() > 3)
                                        <div class="text-center">
                                            <span class="text-xs text-gray-500">+{{ ($subject->classSubjects ? $subject->classSubjects->count() : 0) - 3 }} more classes</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('teacher.grades.index', ['subject_id' => $subject->id]) }}" 
                               class="flex-1 text-center px-4 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Grades
                            </a>
                            
                            <a href="{{ route('teacher.attendance.index', ['subject_id' => $subject->id]) }}" 
                               class="flex-1 text-center px-4 py-2.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition-all duration-200 text-sm font-medium shadow-lg">
                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Attendance
                            </a>
                        </div>
                        
                        <div class="mt-3">
                            <a href="{{ route('teacher.subjects.show', $subject->id) }}" 
                               class="w-full text-center px-4 py-2.5 border-2 border-gray-200 text-gray-700 rounded-lg hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 text-sm font-medium">
                                <svg class="h-4 w-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-500">
                        Showing {{ $subjects->firstItem() }} to {{ $subjects->lastItem() }} of {{ $subjects->total() }} subjects
                    </div>
                    <div class="pagination-wrapper">
                        {{ $subjects->links() }}
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="h-32 w-32 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-8">
                        <svg class="h-16 w-16 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">No Subjects Assigned</h3>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        It looks like you haven't been assigned any subjects yet. Please contact your administrator to get your teaching assignments set up.
                    </p>
                    <div class="space-y-3">
                        <a href="{{ route('teacher.dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-lg hover:from-indigo-600 hover:to-purple-700 transition-all duration-200 font-medium shadow-lg">
                            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Back to Dashboard
                        </a>
                        <div class="mt-3">
                            <a href="{{ route('teacher.help') }}" 
                               class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                                Need help? Contact support
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Quick Actions Bar -->
        <div class="fixed bottom-6 right-6 z-50">
            <div class="flex flex-col space-y-3">
                <a href="{{ route('teacher.grades.create') }}" 
                   class="h-14 w-14 bg-gradient-to-r from-green-500 to-emerald-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:from-green-600 hover:to-emerald-700 transition-all duration-300 group"
                   title="Enter Grades">
                    <svg class="h-6 w-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </a>
                
                <a href="{{ route('teacher.classes') }}" 
                   class="h-14 w-14 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full shadow-2xl flex items-center justify-center text-white hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 group"
                   title="My Classes">
                    <svg class="h-6 w-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced search functionality
    const searchInput = document.getElementById('subjectSearch');
    const subjectCards = document.querySelectorAll('.subject-card');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        subjectCards.forEach(card => {
            const subjectName = card.querySelector('h3').textContent.toLowerCase();
            const subjectCode = card.querySelector('.rounded-full').textContent.toLowerCase();
            
            if (subjectName.includes(searchTerm) || subjectCode.includes(searchTerm)) {
                card.style.display = 'block';
                card.style.animation = 'fadeIn 0.3s ease-out';
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show no results message if needed
        const visibleCards = Array.from(subjectCards).filter(card => card.style.display !== 'none');
        if (visibleCards.length === 0 && searchTerm) {
            showNoResults();
        } else {
            hideNoResults();
        }
    });

    function showNoResults() {
        let noResultsDiv = document.getElementById('noResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noResults';
            noResultsDiv.className = 'text-center py-16';
            noResultsDiv.innerHTML = `
                <div class="h-20 w-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No subjects found</h3>
                <p class="text-gray-500">Try adjusting your search terms.</p>
            `;
            document.querySelector('.grid').parentNode.appendChild(noResultsDiv);
        }
        noResultsDiv.style.display = 'block';
    }

    function hideNoResults() {
        const noResultsDiv = document.getElementById('noResults');
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }

    // Animate cards on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationDelay = '0s';
                entry.target.classList.add('animate-fade-in');
            }
        });
    }, observerOptions);

    subjectCards.forEach(card => {
        observer.observe(card);
    });

    // Progress bar animation
    const progressBars = document.querySelectorAll('.subject-progress');
    progressBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.transition = 'width 1s ease-out';
            bar.style.width = width;
        }, 500);
    });

    // Smooth hover effects
    subjectCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Auto-hide floating action buttons on scroll
    let lastScrollTop = 0;
    const fab = document.querySelector('.fixed.bottom-6');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scrolling down
            fab.style.transform = 'translateX(100px)';
            fab.style.opacity = '0.7';
        } else {
            // Scrolling up
            fab.style.transform = 'translateX(0)';
            fab.style.opacity = '1';
        }
        
        lastScrollTop = scrollTop;
    });
});
</script>
@endsection 