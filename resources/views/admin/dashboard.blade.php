@extends('layouts.app')
@section('content')

    <!-- Overview Section -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Overview</h2>
        <div class="grid grid-cols-2 gap-4">
            <!-- Total Registered NGOs -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Registered NGOs</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-ngos">{{$ngoCount}}</p>
                    </div>
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-building text-blue-600 text-lg"></i>
                    </div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-users">{{$userCount}}</p>
                    </div>
                    <div class="bg-green-100 p-2 rounded-full">
                        <i class="fas fa-users text-green-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Sections in Horizontal Layout -->
    <div class="grid grid-cols-2 gap-8 mb-8">
        <!-- Approvals Section -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Pending Approvals</h2>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">NGO Approvals</p>
                        <p class="text-2xl font-bold text-gray-900" id="pending-ngo-approvals">{{$pendingNgoApprovals}}</p>
                    </div>
                    <div class="bg-yellow-100 p-2 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Community Management Section -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Community Management</h2>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Reported Posts</p>
                        <p class="text-2xl font-bold text-gray-900" id="reported-posts">{{$reportedPosts}}</p>
                    </div>
                    <div class="bg-red-100 p-2 rounded-full">
                        <i class="fas fa-flag text-red-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Section -->
    <div class="mb-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Activity</h2>
        <div class="grid grid-cols-2 gap-4">
            <!-- Total Donations Raised -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Donations Raised</p>
                        <p class="text-2xl font-bold text-gray-900" id="total-donations">{{$totalDonations}}</p>
                    </div>
                    <div class="bg-purple-100 p-2 rounded-full">
                        <i class="fas fa-hand-holding-heart text-purple-600 text-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script>
    </script>
@endsection