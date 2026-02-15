<?php

namespace App\Http\Controllers\Common;

use App\Models\Post;
use App\Models\Media;
use App\Models\Follows;
use App\Models\PostHasLikes;
use App\Models\PostHasComments;
use App\Models\PostHasReports;   // <-- your real reports table
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class FeedController extends Controller
{
    /* --------------------------------------------------------------
     *  Merge-Sort implementation (stable, O(n log n))
     * ------------------------------------------------------------ */
    private function merge(array $left, array $right, callable $compare): array
    {
        $result = [];
        $i = $j = 0;

        while ($i < count($left) && $j < count($right)) {
            if ($compare($left[$i], $right[$j]) <= 0) {
                $result[] = $left[$i++];
            } else {
                $result[] = $right[$j++];
            }
        }

        while ($i < count($left))  $result[] = $left[$i++];
        while ($j < count($right)) $result[] = $right[$j++];

        return $result;
    }

    private function mergeSort(array $items, callable $compare): array
    {
        if (count($items) <= 1) {
            return $items;
        }

        $middle = (int)(count($items) / 2);
        $left   = array_slice($items, 0, $middle);
        $right  = array_slice($items, $middle);

        $left  = $this->mergeSort($left, $compare);
        $right = $this->mergeSort($right, $compare);

        return $this->merge($left, $right, $compare);
    }

    /* --------------------------------------------------------------
     *  Core algorithm - 1. followed  2. newest  3. least reported
     *  plus max 3 posts per NGO
     * ------------------------------------------------------------ */
    private function sortPostsForFeed(Collection $posts, int $userId, int $maxPerNgo = 3): Collection
    {

        $likedPostIds = PostHasLikes::where('user_id', $userId)
            ->pluck('post_id')
            ->flip();

        $followedNgoIds = Follows::where('user_id', $userId)
            ->pluck('ngo_id')
            ->flip();

        $userReportedPostIds = PostHasReports::where('user_id', $userId)
            ->pluck('post_id')
            ->flip();

        $reportCounts = PostHasReports::select('post_id', DB::raw('COUNT(*) as cnt'))
            ->whereIn('post_id', $posts->pluck('id')->all())
            ->groupBy('post_id')
            ->pluck('cnt', 'post_id');


        $filtered = $posts->filter(function ($post) use ($userReportedPostIds) {
            return !$userReportedPostIds->has($post->id);
        });

        $filtered->each(function ($post) use ($likedPostIds, $followedNgoIds, $reportCounts) {
            $post->setAttribute('is_liked',      $likedPostIds->has($post->id));
            $post->setAttribute('is_following',  $followedNgoIds->has($post->user_id));
            $post->setAttribute('reports_count', $reportCounts->get($post->id, 0));
            $post->setAttribute('user_reported', false);
        });


        $sortedModels = $this->mergeSort($filtered->all(), function ($a, $b) {
            if ($a->is_following !== $b->is_following) {
                return $b->is_following ? 1 : -1;
            }

            $dateDiff = strcmp($b->created_at, $a->created_at);
            if ($dateDiff !== 0) {
                return $dateDiff;
            }

            return $a->reports_count - $b->reports_count;
        });

        $final = [];
        $ngoCount = [];

        foreach ($sortedModels as $post) {
            $ngoId = $post->user_id;
            $ngoCount[$ngoId] = ($ngoCount[$ngoId] ?? 0) + 1;

            if ($ngoCount[$ngoId] <= $maxPerNgo) {
                $final[] = $post;
            }
        }

        return collect($final);
    }

    /* --------------------------------------------------------------
     *  Public feed endpoint
     * ------------------------------------------------------------ */
    public function index()
    {
        $posts = Post::with('user')
            ->whereHas('user', function ($query) {
                $query->where('verified', true);
            })
            ->where('created_at', '>=', now()->subDays(14))
            ->latest('created_at')
            ->get();

        $sortedPosts = $this->sortPostsForFeed($posts, auth()->id(), 3);

        // return response()->json($sortedPosts);
        return view('common.feed.index', ['posts' => $sortedPosts]);
    }


    public function like(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        $post = Post::findOrFail($request->post_id);
        $user = auth()->user();

        // Check if user has already liked the post
        $alreadyLiked = PostHasLikes::where('user_id', $user->id)->where('post_id', $post->id);

        if ($alreadyLiked->exists()) {
            $alreadyLiked = $alreadyLiked->first();
            $alreadyLiked->delete();
            // $isLiked = false;

            return response()->json([
                'message' => 'You already liked this post',
                'isLiked' => false,
            ], 400);
        }

        // Like the post
        PostHasLikes::create([
            'post_id' => $request->post_id,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Liked the post successfully',
            'isLiked' => true,
        ], 201);
    }

    public function comment(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'comment' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:post_has_comments,id',
        ]);

        $user = auth()->user();

        // Comment on the post
        $comment = PostHasComments::create([
            'comment' => $request->comment,
            'post_id' => $request->post_id,
            'user_id' => $user->id,
            'parent_id' => $request->parent_id,
        ]);

        $comments = PostHasComments::with(['user', 'replies.user'])->where('post_id', $request->post_id)->whereNull('parent_id')->get();
        return response()->json([
            'id' => $comment->id,
            'comments' => $comments,
        ], 201);
    }

    public function create(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'description' => 'nullable|string|max:255',
            'post_media' => 'nullable|array',
            'post_media.*' => 'image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Custom validation: at least one of description or media must be present
        if (empty($request->description) && empty($request->file('post_media'))) {
            return back()->withErrors(['description' => 'Either a description or at least one image is required.'])->withInput();
        }

        $user = auth()->user();

        $postData = [
            'description' => $request->description,
            'user_id' => $user->id,
            'type' => !empty($request->file('post_media')) ? 'media' : 'text',
            'impressions' => 0,
        ];

        $post = Post::create($postData);

        if ($request->hasFile('post_media')) {
            foreach ($request->file('post_media') as $mediaFile) {
                $path = $mediaFile->store('posts', 'public');
                Media::create([
                    'media_type' => 'image',
                    'media_path_name' => $path,
                    'post_id' => $post->id,
                ]);
            }
        }

        return redirect()->route('common.feed')->with('success', 'Post created successfully!');
    }

    public function report(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'report_description' => 'max:255',
            'reason' => 'required|string|max:255',
        ]);

        if ($request->reason == "other" && $request->report_description == NULL) {
            return response()->json(['message' => 'Pease write a report description'], 400);
        }

        $user = auth()->user();

        $alreadyReported = PostHasReports::where('user_id', $user->id)->where('post_id', $request->post_id);

        if ($alreadyReported->exists()) {
            return response()->json(['message' => 'You have already reported this Post'], 400);
        }

        PostHasReports::create([
            'report_description' => $request->report_description,
            'reason' => $request->reason,
            'post_id' => $request->post_id,
            'user_id' => $user->id,
        ]);

        return redirect()->route('common.feed')->with('Error', 'Post reported successfully!');
    }

    public function follow(Request $request)
    {
        $request->validate([
            'ngo_id' => 'required|exists:users,id|different:user_id', // Ensure not self-follow
        ]);

        $userId = auth()->id(); // Follower is the logged-in user
        $ngoId = $request->ngo_id; // Followee from request

        // Toggle: Delete if exists, create if not
        $existing = Follows::where('user_id', $userId)
            ->where('ngo_id', $ngoId)
            ->first();

        if ($existing) {
            $existing->delete();
            $following = false;
        } else {
            Follows::create([
                'ngo_id' => $ngoId,
                'user_id' => $userId
            ]);
            $following = true;
        }

        return response()->json(['following' => $following]);
    }

    // PostController.php
    public function undoReport(Post $post)
    {
        $post->reports()->where('user_id', auth()->id())->delete();
        return back()->with('success', 'Report removed.');
    }
}
