<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use App\Models\Tags;
use App\Models\Comment;
use App\Models\Report;
use App\Models\Followers;
use App\Models\Following;
use App\Models\Bookmark;
use App\Models\View;
use App\Models\Like;
use App\Models\Share;
use App\Models\Story;
use Carbon\Carbon;
use App\Http\Resources\PostResource;
use App\Http\Resources\PostDetailResource;

class PostController extends Controller
{
    public function getList(Request $request)
    {
        $post = Post::where('status', 'publish');

        $post->when(request('title'), function ($q) {
            return $q->where('title', 'LIKE', '%' . request('title') . '%');
        });

        $post->when(request('is_featured'), function ($q) {
            return $q->where('is_featured', request('is_featured'));
        });

        $post->when(request('tags_id'), function ($q) {
            return $q->whereJsonContains('tags_id', request('tags_id'));
        });

        $post->when(request('category_ids'), function ($q) {
            return $q->whereJsonContains('category_ids', request('category_ids'));
        });

        $per_page = config('constant.PER_PAGE_LIMIT');
        if ($request->has('per_page') && !empty($request->per_page)) {
            if (is_numeric($request->per_page)) {
                $per_page = $request->per_page;
            }
            if ($request->per_page == -1) {
                $per_page = $post->count();
            }
        }

        $post = $post->orderBy('title', 'asc')->paginate($per_page);

        $items = PostResource::collection($post);

        $response = [
            'pagination'    => json_pagination_response($items),
            'data'          => $items,
        ];

        return json_custom_response($response);
    }

    public function getDetail(Request $request)
    {
        $post = Post::where('id', request('id'))->first();

        if ($post == null) {
            return json_message_response(__('message.not_found_entry', ['name' => __('message.post')]));
        }

        $post_data = new PostDetailResource($post);
        $response = [
            'data' => $post_data,
        ];

        return json_custom_response($response);
    }


    public function clientlist()
    {

        $clients = User::where('user_type', 'User')->get();

        return response()->json([
            "data" => $clients,
            "status" => 200
        ]);
    }


    public function categorylist()
    {
        $categories = Category::all();

        return response()->json([
            "data" => $categories,
            "status" => 200
        ]);
    }

    public function taglist()
    {
        try { // Fetch all tags
            $taglist = Tags::all();


            return response()->json([
                "data" => $taglist,
                "status" => 200,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "Something went wrong while fetching tags.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function createpost(Request $request)
    {
        try {
            $data = $request->all();
            $data['hashtag_id'] = json_encode($request->hashtag_id);
            if ($request->hasFile('video_image')) {
                $image = $request->file('video_image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('storage/post'), $imageName);
                $data['video_image'] = 'storage/post/' . $imageName;
            }
            
            $post = Post::create($data);


            // Return success response
            return response()->json([
                "success" => "Post created successfully.",
                "status" => 200,
                "data" => $post,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postlist(Request $request)
    {
        try {
            if (!$request->id) {
                return response()->json([
                    "error" => "User ID is required",
                    "status" => 400,
                ], 400);
            }

            $followers = Followers::where('user_id', $request->id)->pluck('user_follow_id')->toArray();
            $following = Followers::where('user_follow_id', $request->id)->pluck('user_id')->toArray();
            $userIds = array_unique(array_merge([$request->id], $followers, $following));
            $images_videos = Post::with('user:id,first_name')->where('user_id', $request->id)->get();

            $images_videos->map(function ($post) {
                $likes = Like::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->likes = $likes;
                $post->like_count = $likes->count();

                $views = View::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->views = $views;
                $post->view_count = $views->count();

                $shares = Share::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->shares = $shares;
                $post->share_count = $shares->count();

                $comments = Comment::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->comments = $comments;
                $post->comment_count = $comments->count();                

                return $post;
            });

            $bookmarks = Bookmark::where('user_id', $request->id)->with('post')->get();
            $bookmarks->map(function ($post) {
                $likes = Like::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->likes = $likes;
                $post->like_count = $likes->count();

                $views = View::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->views = $views;
                $post->view_count = $views->count();

                $shares = Share::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->shares = $shares;
                $post->share_count = $shares->count();

                $comments = Comment::where('post_id', $post->id)
                    ->with('user:id,username')
                    ->get();
                $post->comments = $comments;
                $post->comment_count = $comments->count();                

                return $post;
            });

            $currentDateTime = Carbon::now();
            $story24 = Story::where('upload_time', '<=', $currentDateTime)
                ->where('ending_time', '>=', $currentDateTime)
                ->whereIn('user_id', $userIds)
                ->with('user:id,username')
                ->get();

            return response()->json([
                "data" => [
                    "images_videos" => $images_videos,
                    "bookmarks" => $bookmarks,
                    "story24" => $story24,
                    "counts" => [
                        "followers" =>count($followers),
                        "following" => count($following),
                        "posts" => count($images_videos),
                        "bookmarkCount" => count($bookmarks),
                    ]
                ],
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => "Something went wrong while fetching posts.",
                "message" => $e->getMessage(),
                "status" => 500,
            ], 500);
        }
    }

    public function postview($id)
    {
        try {
            $post = Post::with('user:id,first_name')->where('id', $id)->first();
            if (!$post) {
                return response()->json([
                    "status" => 404,
                    "message" => "Post not found.",
                ], 404);
            }
    
            // Fetch counts
            $likeCount = Like::where('post_id', $id)->count();
            $viewCount = View::where('post_id', $id)->count();
            $commentCount = Comment::where('post_id', $id)->count();
            $shareCount = Share::where('post_id', $id)->count();
    
            // Fetch detailed data for likes, views, comments, and shares
            $likes = Like::where('post_id', $id)->with('user:id,username')->get();
            $views = View::where('post_id', $id)->with('user:id,username')->get();
            $comments = Comment::where('post_id', $id)->with('user:id,username')->get();
            $shares = Share::where('post_id', $id)->with('user:id,username')->get();
    
            return response()->json([
                "status" => 200,
                "message" => "Post details fetched successfully.",
                "data" => [
                    "post" => $post,
                    "likes" => [
                        "count" => $likeCount,
                        "data" => $likes
                    ],
                    "views" => [
                        "count" => $viewCount,
                        "data" => $views
                    ],
                    "comments" => [
                        "count" => $commentCount,
                        "data" => $comments
                    ],
                    "shares" => [
                        "count" => $shareCount,
                        "data" => $shares
                    ]
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                "status" => 500,
                "message" => "Something went wrong while fetching the post.",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    public function postupdate(Request $request, $id)
    {
        try {

            $post = Post::findOrFail($id);

            $data = $request->all();
            $data['hashtag_id'] = json_encode($request->hashtag_id);
            if ($request->hasFile('video_image')) {
                $image = $request->file('video_image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('storage/post'), $imageName);
                $data['video_image'] = 'storage/post/' . $imageName;
            }
            $post->fill($data)->update();


            // Return success response
            return response()->json([
                "success" => "Post update successfully.",
                "status" => 200,
                "data" => $post,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postdelete($id)
    {
        try {

            $post = Post::findOrFail($id);

            $post->delete();

            return response()->json([
                "success" => "Post deleted successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function commentlist($id)
    {
        try {
            $comments = Comment::with(['post', 'user'])
                ->where('post_id', $id)
                ->get()
                ->map(function ($comment) {
                    return [
                        'id' => $comment->id,
                        'post_id' => $comment->post_id,
                        'user_id' => $comment->user_id,
                        'comment' => $comment->comment,
                        'status' => $comment->status,
                        'user_first_name' => $comment->user->first_name ?? null,
                        'post_title' => $comment->post->title ?? null, // Safely access post title
                    ];
                });
            return response()->json([
                "data" => $comments,
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function commentadd(Request $request)
    {
        try {

            $data = $request->all();
            $comment = Comment::create($data);
            return response()->json([
                "success" => "Comment created successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function commentedit(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        $data = $request->all();
        $comment->fill($data)->update();


        return response()->json([
            "success" => "Comment updated successfully.",
            "status" => 200,
            "data" => $comment,
        ]);
    }

    public function commentdelete($id)
    {
        try {

            $comment = Comment::findOrFail($id);

            $comment->delete();

            return response()->json([
                "success" => "Comment deleted successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function reportadd(Request $request)
    {
        try {

            $data = $request->all();
            $report = Report::create($data);
            return response()->json([
                "success" => "Report created successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function reportlist($id)
    {
        try {
            $reports = Report::with(['post', 'user'])
                ->where('post_id', $id)
                ->get()
                ->map(function ($reports) {
                    return [
                        'id' => $reports->id,
                        'post_id' => $reports->post_id,
                        'user_id' => $reports->user_id,
                        'description' => $reports->description,
                        'status' => $reports->status,
                        'user_first_name' => $reports->user->first_name ?? null,
                        'post_title' => $reports->post->title ?? null, // Safely access post title
                    ];
                });
            return response()->json([
                "data" => $reports,
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function reportedit(Request $request, $id)
    {
        try {
            // Find the report by ID
            $report = Report::findOrFail($id);

            // Update the report with all provided request data
            $report->update($request->all());

            return response()->json([
                "success" => "Report updated successfully.",
                "status" => 200,
                "data" => $report,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Handle case when report is not found
            return response()->json([
                "error" => "Report not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {
            // Handle general exceptions
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function reportdelete($id)
    {
        try {

            $report = Report::findOrFail($id);

            $report->delete();

            return response()->json([
                "success" => "Report deleted successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function clientPostView(Request $request)
    {
        try {
            $data = $request->all();
            $report = View::create($data);
            return response()->json([
                "success" => "View created successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function clientPostLike(Request $request)
    {
        try {
            $data = $request->all();
            $report = Like::create($data);
            return response()->json([
                "success" => "Like created successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function likeDelete($id)
    {
        try {

            $report = Like::findOrFail($id);
            $report->delete();

            return response()->json([
                "success" => "Dislike successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function clientPostShare(Request $request)
    {
        try {
            $data = $request->all();
            $report = Share::create($data);
            return response()->json([
                "success" => "Share created successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            // Handle exceptions and return error response
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function bookmarkList($id)
    {
        try {
            $reports = Bookmark::with(['post', 'user'])
                ->where('user_id', $id)
                ->get()
                ->map(function ($reports) {
                    return [
                        'id' => $reports->id,
                        'post_id' => $reports->post_id,
                        'user_id' => $reports->user_id,
                        'status' => $reports->status,
                        'user_first_name' => $reports->user->first_name ?? null,
                        'post_title' => $reports->post->title ?? null, // Safely access post title
                    ];
                });
            return response()->json([
                "data" => $reports,
                "count" => count($reports),
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postBookmarkAdd(Request $request)
    {
        try {
            $data = $request->all();
            $report = Bookmark::create($data);
            return response()->json([
                "success" => "Bookmark Added successfully.",
                "status" => 200,
                "data" => $report,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postBookmarkDelete($id)
    {
        try {

            $report = Bookmark::findOrFail($id);

            $report->delete();

            return response()->json([
                "success" => "Bookmark Removed successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function followersList($id)
    {
        try {
            $followers = Followers::with(['follow', 'user'])
                ->where('user_id', $id)
                ->get()
                ->map(function ($reports) {
                    return [
                        'id' => $reports->id,
                        'user_id' => $reports->user_id,
                        'user_follow_id' => $reports->user_follow_id,
                        'status' => $reports->status,
                        'user_first_name' => $reports->user->first_name ?? null,
                        'user_follow_first_name' => $reports->follow->first_name ?? null, // Safely access post title
                    ];
                });
            $following = Followers::with(['follow', 'user'])
                ->where('user_follow_id', $id)
                ->get()
                ->map(function ($reports) {
                    return [
                        'id' => $reports->id,
                        'user_id' => $reports->user_id,
                        'user_following_id' => $reports->user_following_id,
                        'status' => $reports->status,
                        'user_first_name' => $reports->user->first_name ?? null,
                        'user_follow_first_name' => $reports->following->first_name ?? null, // Safely access post title
                    ];
                });
            return response()->json([
                "followers" => $followers,
                "following" => $following,
                'count' => count($followers) + count($following),
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function followersAdd(Request $request)
    {
        try {
            $data = $request->all();
            $report = Followers::create($data);
            return response()->json([
                "success" => "Follwers Added successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function followersdelete($id)
    {
        try {

            $report = Followers::findOrFail($id);

            $report->delete();

            return response()->json([
                "success" => "Follwers Removed successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function followingsList($id)
    {
        try {
            $reports = Following::with(['following', 'user'])
                ->where('user_id', $id)
                ->get()
                ->map(function ($reports) {
                    return [
                        'id' => $reports->id,
                        'user_id' => $reports->user_id,
                        'user_following_id' => $reports->user_following_id,
                        'status' => $reports->status,
                        'user_first_name' => $reports->user->first_name ?? null,
                        'user_follow_first_name' => $reports->following->first_name ?? null, // Safely access post title
                    ];
                });
            return response()->json([
                "data" => $reports,
                "status" => 200,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postFollowingsAdd(Request $request)
    {
        try {
            $data = $request->all();
            $report = Following::create($data);
            return response()->json([
                "success" => "Follwing Added successfully.",
                "status" => 200,
                "data" => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function postFollowingsDelete($id)
    {
        try {

            $report = Following::findOrFail($id);

            $report->delete();

            return response()->json([
                "success" => "Follwing Removed successfully.",
                "status" => 200,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([
                "error" => "Post not found.",
                "status" => 404,
            ]);
        } catch (\Exception $e) {

            return response()->json([
                "error" => "An error occurred while deleting the post.",
                "message" => $e->getMessage(),
                "status" => 500,
            ]);
        }
    }

    public function suggestion($id)
    {
        $followingIds = Followers::where('user_id', $id)
            ->pluck('user_follow_id')
            ->toArray();

        $suggestedUsers = User::whereNotIn('id', $followingIds)
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->limit(10)
            ->get();

        return response()->json([
            'message' => 'Suggested users fetched successfully',
            'suggested_users' => $suggestedUsers
        ]);
    }

    public function allPost()
    {
        $allpost = Post::with('user:id,username')->get();

        $allpost->map(function ($post) {
            $likes = Like::where('post_id', $post->id)
                ->with('user:id,username')
                ->get();
            $post->likes = $likes;
            $post->like_count = $likes->count();

            $views = View::where('post_id', $post->id)
                ->with('user:id,username')
                ->get();
            $post->views = $views;
            $post->view_count = $views->count();

            $shares = Share::where('post_id', $post->id)
                ->with('user:id,username')
                ->get();
            $post->shares = $shares;
            $post->share_count = $shares->count();

            $comments = Comment::where('post_id', $post->id)
                ->with('user:id,username')
                ->get();
            $post->comments = $comments;
            $post->comment_count = $comments->count();                

            return $post;
        });

        return response()->json([
            'message' => 'All Post successfully',
            'allpost' => $allpost,
        ]);
    }
}
