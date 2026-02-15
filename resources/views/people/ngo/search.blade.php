@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Search Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-8">
            <form method="GET" action="{{ route('people.ngo.search') }}" id="searchForm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4">
                    <!-- NGO Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">NGO Name</label>
                        <input type="text" name="name" id="name" value="{{ request('name') }}"
                            placeholder="e.g. Hope Foundation"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Location</label>
                        <input type="text" name="location" id="location" value="{{ request('location') }}"
                            placeholder="e.g. Nairobi"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select name="category" id="category"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}"
                                    {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search & Clear Buttons -->
                    <div class="flex gap-2 items-end">
                        <button type="submit"
                            class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-red-500 text-white font-medium text-sm rounded-lg hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                            <span class="iconify" data-icon="fluent:search-20-filled" data-width="18"></span>
                            Search
                        </button>
                        <a href="{{ route('people.ngo.search') }}"
                            class="px-4 py-2 bg-gray-100 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-200 transition">
                            Clear
                        </a>
                    </div>
                </div>

                <!-- Subcategory (Conditional) -->
                @if (request('category'))
                    <div class="mt-5">
                        <label for="subcategory" class="block text-sm font-medium text-gray-700 mb-1.5">Subcategory</label>
                        <select name="subcategory" id="subcategory"
                            class="w-full max-w-md px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                            <option value="">All Subcategories</option>
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory }}"
                                    {{ request('subcategory') == $subcategory ? 'selected' : '' }}>
                                    {{ ucfirst($subcategory) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </form>
        </div>

        <!-- Results Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Search Results</h2>
                <p class="text-sm text-gray-600 mt-0.5">
                    {{ $ngos->total() }} NGO{{ $ngos->total() != 1 ? 's' : '' }} found
                </p>
            </div>

            @if ($ngos->isEmpty())
                <!-- Empty State -->
                <div class="p-12 text-center">
                    <span class="iconify text-5xl text-gray-300 mb-3 block" data-icon="fluent:search-48-filled"></span>
                    <p class="text-gray-600 font-medium">No NGOs found</p>
                    <p class="text-sm text-gray-500 mt-1">Try adjusting your filters or search terms.</p>
                </div>
            @else
                <!-- NGO Cards -->
                <div class="p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-5">
                        @foreach ($ngos as $ngo)
                            <div
                                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex gap-3">
                                    <!-- Logo -->
                                    <div
                                        class="w-14 h-14 bg-red-100 rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if ($ngo->logo)
                                            <img src="{{ asset('storage/' . $ngo->logo) }}" alt="{{ $ngo->name }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <img src="https://placehold.co/200?text=No%20Image" alt="No Image"
                                                class="w-full h-full object-cover">
                                        @endif
                                    </div>

                                    <!-- Info -->
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-semibold text-gray-900 truncate">{{ $ngo->ngo_name }}</h3>
                                        @if ($ngo->category)
                                            <p class="text-xs text-red-600 font-medium mt-0.5">
                                                {{ ucfirst($ngo->category) }}</p>
                                        @endif
                                        @if ($ngo->location)
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $ngo->location }}</p>
                                        @endif
                                        <p class="text-sm text-gray-600 mt-1.5 line-clamp-2 leading-relaxed">
                                            {{ Str::limit($ngo->description, 80) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Action -->
                                <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center">
                                    <a href="{{ route('common.ngo.profile', $ngo->user_id) }}"
                                        class="text-sm font-medium text-red-600 hover:text-red-700 transition">
                                        View Profile →
                                    </a>
                                    {{-- Favorite (uncomment when ready) --}}
                                    {{-- <button class="text-red-500 hover:text-red-600 text-lg">★</button> --}}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8 px-2">
                        {{ $ngos->appends(request()->query())->links('pagination::tailwind') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let searchTimeout;

            // Auto-submit on input (debounced)
            $('#name, #location').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => $('#searchForm').submit(), 600);
            });

            // Submit on select change
            $('#category, #subcategory').on('change', function() {
                $('#searchForm').submit();
            });
        });
    </script>
@endpush
