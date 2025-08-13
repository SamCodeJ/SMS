<!-- Mobile Bottom Navigation -->
<nav class="fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-sm border-t border-neutral-200/50 safe-bottom z-50 md:hidden">
    <div class="flex items-center justify-around py-2 px-4">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('dashboard') ? 'text-primary-600' : 'text-neutral-600' }}">
            <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5v2"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 5v2"></path>
                </svg>
            </div>
            <span class="text-xs font-medium mt-1 truncate">Home</span>
        </a>
        
        <!-- Schedule/Timetable -->
        @if(auth()->user()->hasAnyRole(['super_admin', 'class_teacher', 'subject_teacher']))
            <a href="{{ route('timetables.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('timetables.*') ? 'text-primary-600' : 'text-neutral-600' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('timetables.*') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Schedule</span>
            </a>
        @elseif(auth()->user()->hasRole('student'))
            <a href="{{ route('student.timetable') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('student.timetable') ? 'text-primary-600' : 'text-neutral-600' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('student.timetable') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Schedule</span>
            </a>
        @else
            <a href="{{ route('academic-calendar.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 text-neutral-600">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 group-hover:bg-neutral-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Calendar</span>
            </a>
        @endif
        
        <!-- Grades -->
        @if(auth()->user()->hasAnyRole(['subject_teacher', 'class_teacher']))
            <a href="{{ route('teacher.grades.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('teacher.grades.*') ? 'text-primary-600' : 'text-neutral-600' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('teacher.grades.*') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Grades</span>
            </a>
        @elseif(auth()->user()->hasRole('student'))
            <a href="{{ route('student.grades') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('student.grades') ? 'text-primary-600' : 'text-neutral-600' }}">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('student.grades') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Grades</span>
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 text-neutral-600">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 group-hover:bg-neutral-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <span class="text-xs font-medium mt-1 truncate">Reports</span>
            </a>
        @endif
        
        <!-- Messages -->
        @if(auth()->user()->hasRole('super_admin'))
            <a href="{{ route('admin.communications.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('admin.communications.*') ? 'text-primary-600' : 'text-neutral-600' }}">
        @elseif(auth()->user()->hasAnyRole(['teacher', 'subject_teacher', 'class_teacher']))
            <a href="{{ route('teacher.communications.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('teacher.communications.*') ? 'text-primary-600' : 'text-neutral-600' }}">
        @elseif(auth()->user()->hasRole('parent'))
            <a href="{{ route('parent.communications.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('parent.communications.*') ? 'text-primary-600' : 'text-neutral-600' }}">
        @elseif(auth()->user()->hasRole('student'))
                                <a href="{{ route('student.messages.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('student.messages.*') ? 'text-primary-600' : 'text-neutral-600' }}">
        @else
            <a href="{{ route('conversations.index') }}" class="flex flex-col items-center justify-center p-2 min-w-0 flex-1 group transition-all duration-300 {{ request()->routeIs('conversations.*') ? 'text-primary-600' : 'text-neutral-600' }}">
        @endif
            <div class="relative">
                <div class="w-8 h-8 flex items-center justify-center rounded-lg transition-all duration-300 {{ request()->routeIs('conversations.*') ? 'bg-primary-100' : 'group-hover:bg-neutral-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                </div>
                @if(auth()->user()->unreadMessages()->count() > 0)
                    <span class="absolute -top-1 -right-1 bg-error-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium shadow-lg">
                        {{ auth()->user()->unreadMessages()->count() > 9 ? '9+' : auth()->user()->unreadMessages()->count() }}
                    </span>
                @endif
            </div>
            <span class="text-xs font-medium mt-1 truncate">Messages</span>
        </a>
        
        <!-- Profile/Menu -->
        <div class="flex flex-col items-center justify-center p-2 min-w-0 flex-1" x-data="{ open: false }">
            <button @click="open = !open" class="w-8 h-8 bg-gradient-to-br from-primary-500 to-secondary-600 rounded-full flex items-center justify-center text-white font-semibold text-sm shadow-md transition-all duration-300 hover:shadow-lg">
                {{ substr(auth()->user()->name, 0, 1) }}
            </button>
            <span class="text-xs font-medium mt-1 truncate text-neutral-600">Profile</span>
            
            <!-- Mobile Profile Menu -->
            <div x-show="open" 
                 @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 transform scale-95 translate-y-2"
                 class="absolute bottom-full right-4 mb-2 w-56 bg-white/95 backdrop-blur-sm rounded-xl shadow-xl border border-neutral-200/50 z-50">
                
                <div class="py-2">
                    <!-- User Info -->
                    <div class="px-4 py-3 border-b border-neutral-200/50">
                        <div class="font-semibold text-neutral-800">{{ auth()->user()->name }}</div>
                        @if(auth()->user()->role)
                            <div class="text-sm text-neutral-500">{{ ucfirst(str_replace('_', ' ', auth()->user()->role->slug)) }}</div>
                        @endif
                    </div>
                    
                    <!-- Menu Items -->
                    @if(auth()->user()->hasRole('student'))
                        <a href="{{ route('student.profile') }}" class="flex items-center px-4 py-3 text-sm text-neutral-700 hover:bg-primary-50 hover:text-primary-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile Settings
                        </a>
                    @elseif(auth()->user()->hasAnyRole(['subject_teacher', 'class_teacher']))
                        <a href="{{ route('teacher.profile') }}" class="flex items-center px-4 py-3 text-sm text-neutral-700 hover:bg-primary-50 hover:text-primary-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile Settings
                        </a>
                    @elseif(auth()->user()->hasRole('parent'))
                        <a href="{{ route('parent.children') }}" class="flex items-center px-4 py-3 text-sm text-neutral-700 hover:bg-primary-50 hover:text-primary-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            My Children
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm text-neutral-700 hover:bg-primary-50 hover:text-primary-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Profile Settings
                        </a>
                    @endif
                    
                    <a href="{{ route('notification-settings.show') }}" class="flex items-center px-4 py-3 text-sm text-neutral-700 hover:bg-primary-50 hover:text-primary-700 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-3.5-4-3.5 4zM6 12l-3 3h6l-3-3zm6-8v8l-3-3h6l-3 3V4z"></path>
                        </svg>
                        Notifications
                    </a>
                    
                    <div class="border-t border-neutral-200/50 my-2"></div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-3 text-sm text-error-600 hover:bg-error-50 hover:text-error-700 transition-colors duration-200">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Navigation Spacer -->
<div class="h-16 md:hidden"></div> 