@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- System Overview Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">System Overview</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-blue-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Schools</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\School::count() }}</p>
                    <a href="{{ route('admin.schools') }}" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">Manage Schools →</a>
                </div>
                <div class="bg-green-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Teachers</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\Teacher::count() }}</p>
                    <a href="{{ route('teachers.index') }}" class="text-green-600 hover:text-green-800 mt-2 inline-block">Manage Teachers →</a>
                </div>
                <div class="bg-yellow-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Students</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\Student::count() }}</p>
                    <a href="{{ route('students.index') }}" class="text-yellow-600 hover:text-yellow-800 mt-2 inline-block">Manage Students →</a>
                </div>
                <div class="bg-indigo-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Subjects</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\Subject::count() }}</p>
                    <a href="{{ route('subjects.index') }}" class="text-indigo-600 hover:text-indigo-800 mt-2 inline-block">Manage Subjects →</a>
                </div>
                <div class="bg-purple-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Classes</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\SchoolClass::count() }}</p>
                    <a href="{{ route('admin.classes') }}" class="text-purple-600 hover:text-purple-800 mt-2 inline-block">Manage Classes →</a>
                </div>
                <div class="bg-purple-100 p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Total Parents</h3>
                    <p class="text-3xl font-bold">{{ \App\Models\User::whereHas('role', fn($q) => $q->where('slug', 'parent'))->count() }}</p>
                    <a href="{{ route('admin.users') }}" class="text-purple-600 hover:text-purple-800 mt-2 inline-block">Manage Users →</a>
                </div>
            </div>
        </div>

        <!-- School Statistics Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">School Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Academic Terms</h3>
                    <div class="space-y-4">
                        @foreach(\App\Models\AcademicTerm::latest()->take(3)->get() as $term)
                            <div class="flex justify-between items-center">
                                <span>{{ $term->name }}</span>
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                    {{ $term->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Financial Overview</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span>Total Fee Payments</span>
                            <span class="font-semibold">{{ \App\Models\FeePayment::sum('amount') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Pending Payments</span>
                            <span class="font-semibold text-red-600">{{ \App\Models\FeePayment::where('status', 'pending')->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Management Section -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">User Management</h2>
            <div class="bg-white rounded-lg shadow">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Recent Users</h3>
                        <a href="{{ route('admin.users.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add New User</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach(\App\Models\User::latest()->take(5)->get() as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $user->role->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Active
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 