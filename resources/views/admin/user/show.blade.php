@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">User Details</h1>
            </div>

            {{-- UserProfile Card --}}
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-start gap-6">
                    {{-- Logo --}}
                    <div class="flex-shrink-0">
                        @if ($user->logo)
                            <img src="{{ Storage::url($user->logo) }}" alt="{{ $user->name }}"
                                class="w-24 h-24 rounded-full object-cover border-4 border-gray-100">
                        @elseif ($user->ngo && $user->ngo->logo)
                            <img src="{{ Storage::url($user->ngo->logo) }}" alt="{{ $user->ngo->ngo_name }}"
                                class="w-24 h-24 rounded-full object-cover border-4 border-gray-100">
                        @else
                            <div
                                class="w-24 h-24 rounded-full bg-red-100 flex items-center justify-center border-4 border-gray-100">
                                <span class="text-3xl font-bold text-red-500">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- User Info --}}
                    <div class="flex-1">
                        <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ $user->ngo->ngo_name ?? $user->name }}</h2>
                        <div class="flex items-center gap-4 flex-wrap">
                            @if ($user->ngo && $user->ngo->category)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                    {{ $user->ngo->category }}
                                </span>
                            @endif
                            @if ($user->ngo && $user->ngo->suspended)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.293 7.293a1 1 0 011.414 0L10 7.586l.293-.293a1 1 0 111.414 Reverend 1.414L11.414 9l.293.293a1 1 0 01-1.414 1.414L10 10.414l-.293.293a1 1 0 01-1.414-1.414L8.586 9l-.293-.293a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Suspended
                                </span>
                            @elseif ($user->verified)
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    Suspended
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                                    verified
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-600 mt-2 inline">
                            Contact Person: <span class="font-medium text-gray-900">
                                {{ $user->owner->name ?? $user->name }} ({{ $user->ngo->contact_position ?? 'N/A' }})
                            </span>
                            <span class="px-1">||</span>
                            <span
                                class="font-medium text-gray-900">{{ $user->phone ?? ($user->ngo->phone ?? 'N/A') }}</span>
                        </p>
                    </div>

                    {{-- Back Button --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('admin.users') }}"
                            class="inline-flex items-center px-4 py-2 border border-red-300 rounded-lg text-sm font-medium text-red-700 bg-white hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Back
                        </a>
                    </div>
                </div>
            </div>

            {{-- Registration Information --}}
            @if ($user->ngo)
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-4">
                        <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Registration Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Registration Number</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->ngo->registration_number ?? 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Registration Date</label>
                            <p class="text-base font-medium text-gray-900">
                                {{ $user->ngo->registration_date ? \Carbon\Carbon::parse($user->ngo->registration_date)->format('d-m-Y') : 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Registration District</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->ngo->registration_district ?? 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">PAN Number</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->ngo->pan_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Last Renewal Date</label>
                            <p class="text-base font-medium text-gray-900">
                                {{ $user->ngo->last_renewal_date ? \Carbon\Carbon::parse($user->ngo->last_renewal_date)->format('d-m-Y') : 'N/A' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Category</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->ngo->category ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Contact Information --}}
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex items-center mb-4">
                    <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                    <h3 class="text-lg font-semibold text-gray-900">Contact Information</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Phone Number</label>
                        <p class="text-base font-medium text-gray-900">{{ $user->phone ?? ($user->ngo->phone ?? 'N/A') }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-500 mb-1">Email Address</label>
                        <p class="text-base font-medium text-gray-900">{{ $user->email ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            {{-- Address --}}
            @if ($user->ngo && $user->ngo->address)
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-4">
                        <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Address</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-3">
                            <label class="block text-sm text-gray-500 mb-1">Full Address</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->ngo->address ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Mission & Description --}}
            @if ($user->ngo && ($user->ngo->mission || $user->ngo->description))
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-4">
                        <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Mission & Description</h3>
                    </div>

                    <div class="space-y-6">
                        @if ($user->ngo->mission)
                            <div>
                                <label class="block text-sm text-gray-500 mb-2">Mission</label>
                                <p class="text-base text-gray-900 leading-relaxed">
                                    {{ $user->ngo->mission }}
                                </p>
                            </div>
                        @endif
                        @if ($user->ngo->description)
                            <div>
                                <label class="block text-sm text-gray-500 mb-2">Description</label>
                                <p class="text-base text-gray-900 leading-relaxed">
                                    {{ $user->ngo->description }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Sub Categories --}}
            @if ($user->ngo && $user->ngo->subcategory)
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <div class="flex items-center mb-4">
                        <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                        <h3 class="text-lg font-semibold text-gray-900">Sub Categories</h3>
                    </div>

                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach (explode(',', $user->ngo->subcategory) as $sub)
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                                {{ trim($sub) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Admin Actions (Verify / Reject / Suspend) --}}
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center mb-4">
                    <div class="w-1 h-6 bg-red-500 rounded-full mr-3"></div>
                    <h2 class="text-xl font-bold text-gray-900">Admin Actions</h2>
                </div>
                <div class="flex space-x-4">
                    <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST">
                        @csrf
                        @if (!$user->verified && !($user->ngo && $user->ngo->suspended))
                            <button type="submit" name="type" value="suspend"
                                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium">
                                Suspend
                            </button>
                        @else
                            <button type="submit" name="type" value="unsuspend"
                                class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors font-medium">
                                Unsuspend
                            </button>
                        @endif
                    </form>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        /* ---------- Reject Modal ---------- */
        function openRejectModal() {
            $('#rejectModal').removeClass('hidden');
        }

        function closeRejectModal() {
            $('#rejectModal').addClass('hidden');
            $('#rejectForm')[0].reset();
        }

        /* ---------- Suspend Modal ---------- */
        function openSuspendModal() {
            $('#suspendModal').removeClass('hidden');
        }

        function closeSuspendModal() {
            $('#suspendModal').addClass('hidden');
            $('#suspendForm')[0].reset();
        }

        /* Close modal when clicking outside */
        $('#rejectModal, #suspendModal').on('click', function(e) {
            if (e.target === this) {
                $(this).addClass('hidden');
                $(this).find('form')[0].reset();
            }
        });

        /* ---------- AJAX Reject ---------- */
        $('#rejectForm').on('submit', function(e) {
            e.preventDefault();
            const reason = $('#rejection_reason').val().trim();
            if (!reason) {
                alert('Please provide a reason for rejection.');
                return;
            }

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function() {
                    alert('User application rejected successfully!');
                    window.location.href = "{{ route('admin.users') }}";
                },
                error: function(xhr) {
                    alert('Error rejecting user: ' + (xhr.responseJSON?.message || 'Unknown error'));
                    console.error(xhr);
                }
            });
        });

        /* ---------- AJAX Suspend ---------- */
        $('#suspendForm').on('submit', function(e) {
            e.preventDefault();
            const reason = $('#suspension_reason').val().trim();
            if (!reason) {
                alert('Please provide a reason for suspension.');
                return;
            }

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function() {
                    alert('User suspended successfully!');
                    location.reload();
                },
                error: function(xhr) {
                    alert('Error suspending user: ' + (xhr.responseJSON?.message || 'Unknown error'));
                    console.error(xhr);
                }
            });
        });
    </script>
@endpush
