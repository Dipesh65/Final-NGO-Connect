@extends('layouts.app')

@section('content')

    <!-- Create Post -->
    @if (auth()->user()->isNgo())
        <div class="bg-white rounded-lg shadow-sm p-4 mb-4">
            <div class="flex justify-stretch items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-red-500 rounded-full overflow-hidden flex items-center justify-center">
                    @if (auth()->user()->ngo->logo)
                        <img src="{{ asset('storage/' . auth()->user()->ngo->logo) }}" alt="NGO Logo"
                            class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    @endif
                </div>
                <form id="post" action="{{ route('common.post.create') }}" enctype="multipart/form-data"
                    class="flex-1 flex items-center space-x-3" method="POST">
                    @csrf
                    <input type="text" name="description" placeholder="What's on your mind, {{ auth()->user()->name }}?"
                        class="flex-1 bg-gray-100 rounded-full px-4 py-2 focus:outline-none hover:bg-gray-200">
                    <button type="submit" class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:bg-red-50 hover:text-red-600 transition-colors duration-200">Create
                        Post</button>
                </form>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                <div class="flex space-x-4">
                    <input form="post" type="file" name="post_media[]" id="post_media" accept="image/*" multiple class="hidden">
                    <label for="post_media"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:hover:bg-red-50 hover:text-red-600 transition-colors duration-200 cursor-pointer">
                        <i class="fas fa-images text-green-500"></i>
                        <span class="text-gray-600 font-medium">Photo</span>
                    </label> 
                </div>
            </div>
        </div>
    @endif

    <div class="min-h-screen bg-gray-50">
        <main class="w-full">
            <!-- Posts Feed -->
            <div class="space-y-6">
                @include('common.feed.partials.post')
            </div>
        </main>
    </div>
@endsection

@include('common.feed.partials.modal')