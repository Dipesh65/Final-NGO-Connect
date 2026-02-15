@foreach ($posts as $post)
    <article id="post-{{ $post->id }}" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <!-- === REPORT STATUS BANNER (NEW) === -->
        @if ($post->user_reported)
            <div class="bg-red-50 border-l-4 border-red-500 px-6 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-flag text-red-600"></i>
                    <span class="text-red-800 font-medium">You reported this post</span>
                </div>
                <button class="text-red-600 hover:text-red-800 text-sm font-medium underline"
                    onclick="event.preventDefault(); document.getElementById('undo-report-form-{{ $post->id }}').submit();">
                    Undo
                </button>
                <form id="undo-report-form-{{ $post->id }}" method="POST"
                    action="{{ route('post.undo-report', $post->id) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        @elseif ($post->reports_count > 0)
            <div class="bg-yellow-50 border-l-4 border-yellow-500 px-6 py-2 text-sm text-yellow-800">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                {{ $post->reports_count }} {{ Str::plural('person', $post->reports_count) }} reported this
            </div>
        @endif

        <!-- Post Header -->
        <div class="p-6 pb-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-hands-helping text-red-500"></i>
                    </div>
                    <div>
                        <div class="flex items-center">
                            <a href="{{ route('common.ngo.profile', $post->user->id) }}"
                                class="font-bold text-gray-900">
                                @isset($post->user->ngo->ngo_name)
                                    {{ $post->user->ngo->ngo_name ?: $post->user->name }}
                                @else
                                    {{ $post->user->name }}
                                @endisset
                            </a>
                            <span class="ml-1 mr-1 text-gray-500">•</span>
                            <!-- Follow button -->
                            <button id="follow-btn-{{ $post->id }}" data-ngo-id="{{ $post->user->id }}"
                                class="follow-button text-red-500 font-medium text-md hover:underline cursor-pointer">
                                @if ($post->is_following)
                                    Following
                                @else
                                    Follow
                                @endif
                            </button>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-500">
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Post Options Dropdown -->
                <div class="relative">
                    <button class="post-options-btn p-2 hover:bg-gray-100 rounded-full transition-colors"
                        data-post-id="{{ $post->id }}">
                        <i class="fas fa-ellipsis-h text-gray-400 cursor-pointer"></i>
                    </button>
                    <div class="post-options-dropdown hidden absolute right-0 top-full mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10"
                        data-post-id="{{ $post->id }}">
                        <div class="py-1 w-full">
                            @if (!$post->user_reported)
                                <button
                                    class="report-post-btn w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2 whitespace-nowrap"
                                    data-post-id="{{ $post->id }}">
                                    <i class="fas fa-flag text-red-500"></i>
                                    <span>Report Post</span>
                                </button>
                            @else
                                <button disabled
                                    class="w-full text-left px-4 py-2 text-sm text-gray-500 cursor-not-allowed flex items-center gap-2">
                                    <i class="fas fa-flag text-gray-400"></i>
                                    <span>Already Reported</span>
                                </button>
                            @endif
                        </div>

                        @if (auth()->check() && auth()->id() === $post->user_id)
                            <div class="py-1 w-full">
                                <form action="{{ route('ngo.post.delete', $post->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="delete-post-btn w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2 whitespace-nowrap">
                                        <i class="fas fa-trash text-red-500"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Post Content -->
        <div class="px-6 pb-4">
            <p class="text-gray-900 leading-relaxed">{{ $post->description }}</p>
        </div>

        <!-- Post Images -->
        @if ($post->medias->count() > 0)
            <div class="px-6 pb-4">
                @php
                    $medias = $post->medias;
                    $count = $medias->count();
                @endphp

                <div class="rounded-lg overflow-hidden border border-gray-200 {{ $count > 1 ? 'grid gap-1.5' : '' }}"
                    style="{{ $count == 2
                        ? 'grid-template-columns: 1fr 1fr;'
                        : ($count >= 3
                            ? 'grid-template-columns: 1fr 1fr; grid-template-rows: auto auto;'
                            : '') }}">

                    <!-- 1 Image: Full Width -->
                    @if ($count == 1)
                        <img src="{{ asset($medias[0]->media_path_name) }}" alt="Post Image"
                            class="w-full h-auto max-h-96 object-cover cursor-pointer image-modal-trigger"
                            data-post-id="{{ $post->id }}" data-image-index="0">

                        <!-- 2 Images: Side by Side -->
                    @elseif ($count == 2)
                        @foreach ($medias as $index => $media)
                            <img src="{{ asset('storage/' . $media->media_path_name) }}" alt="Post Image"
                                class="w-full h-56 object-cover cursor-pointer image-modal-trigger"
                                data-post-id="{{ $post->id }}" data-image-index="{{ $index }}">
                        @endforeach

                        <!-- 3 Images: 1 Large + 2 Stacked -->
                    @elseif ($count == 3)
                        <!-- Large Image (Left) -->
                        <img src="{{ asset('storage/' . $medias[0]->media_path_name) }}" alt="Post Image"
                            class="w-full h-80 object-cover row-span-2 cursor-pointer image-modal-trigger"
                            data-post-id="{{ $post->id }}" data-image-index="0">

                        <!-- Two Stacked (Right) -->
                        <div class="flex flex-col">
                            <img src="{{ asset('storage/' . $medias[1]->media_path_name) }}" alt="Post Image"
                                class="w-full h-40 object-cover cursor-pointer image-modal-trigger"
                                data-post-id="{{ $post->id }}" data-image-index="1">
                            <img src="{{ asset('storage/' . $medias[2]->media_path_name) }}" alt="Post Image"
                                class="w-full h-40 object-cover cursor-pointer image-modal-trigger"
                                data-post-id="{{ $post->id }}" data-image-index="2">
                        </div>

                        <!-- 4+ Images: 2x2 Grid -->
                    @else
                        @foreach ($medias->take(4) as $index => $media)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $media->media_path_name) }}" alt="Post Image"
                                    class="w-full h-48 object-cover cursor-pointer image-modal-trigger"
                                    data-post-id="{{ $post->id }}" data-image-index="{{ $index }}">

                                <!-- Show "+X" overlay only on the last visible image if more than 4 -->
                                @if ($index == 3 && $count > 4)
                                    <div class="absolute inset-0 bg-black/60 flex items-center justify-center cursor-pointer image-modal-trigger"
                                        data-post-id="{{ $post->id }}" data-image-index="3">
                                        <span class="text-white text-2xl font-bold">
                                            +{{ $count - 4 }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        @endif

        <!-- Engagement Section -->
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <div class="flex -space-x-1">
                        <div
                            class="w-6 h-6 bg-red-500 rounded-full border-2 border-white flex items-center justify-center">
                            <i class="fas fa-heart text-white text-xs"></i>
                        </div>
                    </div>
                    <span id="likes-{{ $post->id }}" class="text-sm text-gray-600 font-medium">
                        {{ $post->likes->count() }} {{ $post->likes->count() == 1 ? 'Like' : 'Likes' }}
                    </span>
                </div>
                <div class="text-sm text-gray-600">
                    <span id="comment-{{ $post->id }}">{{ $post->comments->count() }}
                        {{ $post->comments->count() == 1 ? 'Comment' : 'Comments' }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-1">
                <button data="{{ $post->id }}"
                    class="like-button flex-1 flex items-center justify-center space-x-2 py-3 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer @if ($post->is_liked) bg-red-50 text-red-500 @endif">
                    <i
                        class="fa-heart @if ($post->is_liked) fas text-red-500 @else far text-gray-600 @endif"></i>
                    <span
                        class="font-medium @if ($post->is_liked) text-red-500 @else text-gray-600 @endif">
                        @if ($post->is_liked)
                            Liked
                        @else
                            Like
                        @endif
                    </span>
                </button>

                <button data="{{ $post->id }}"
                    class="comment-button flex-1 flex items-center justify-center space-x-2 py-3 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                    <i class="far fa-comment text-gray-600"></i>
                    <span class="text-gray-600 font-medium">Comment</span>
                </button>
            </div>
        </div>
    </article>
@endforeach
