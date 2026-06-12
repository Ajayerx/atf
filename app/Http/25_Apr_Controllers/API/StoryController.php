<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\User;
use App\Models\Post;
use App\Models\Followers;
use App\Models\Following;
use App\Models\Viewstory;
use App\Models\Storylike;
use App\Models\Sharestory;
use App\Models\View;
use App\Models\Like;
use App\Models\Share;
use App\Models\Comment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class StoryController extends Controller
{
    public function createStory(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $story = new Story();

            $uploadTime = Carbon::now(); // Current time
            $endingTime = Carbon::now()->addHours(24); // 24 hours from now

            if ($request->hasFile('image_video')) {
                $file = $request->file('image_video');
                $file_name = strtolower(rand(1000, 9999) . time() . '.' . $file->getClientOriginalExtension());
                $file->move(public_path('/story'), $file_name);
                $story->image_video = 'story/' . $file_name;
            }

            $story->user_id = $request->user_id;
            $story->title = $request->title;
            $story->upload_time = $uploadTime->toDateTimeString(); // Ensure proper format
            $story->ending_time = $endingTime->toDateTimeString(); // Ensure proper format
            $story->type = $request->type;

            $story->save();

            return response()->json([
                'status' => true,
                'message' => 'Story created successfully!',
                'data' => $story
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while creating the story.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatestory(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $story = Story::findOrFail($id);
            $story->update([
                'title' => $request->title,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Title updated successfully!',
                'data' => $story
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while updating the story.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteStory($id)
    {
        try {
            $message = Story::find($id);
            if (!$message) {
                return response()->json([
                    'status' => false,
                    'message' => 'Story not found.'
                ], 404);
            }
            $message->delete();

            return response()->json([
                'status' => true,
                'message' => 'Story deleted successfully!'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while deleting the story.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function story24($id)
    {
        try {
            $currentDateTime = Carbon::now();
            $story24 = Story::where('upload_time', '<=', $currentDateTime)
                ->where('ending_time', '>=', $currentDateTime)
                ->where('user_id', $id)
                ->with('user:id,username')
                ->get();

            $story24->map(function ($story) {
                $views = Viewstory::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->views = $views;
                $story->view_count = $views->count();

                $likes = Storylike::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->likes = $likes;
                $story->like_count = $likes->count();

                $shares = Sharestory::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->shares = $shares;
                $story->share_count = $shares->count();

                return $story;
            });

            return response()->json([
                'status' => true,
                'message' => '24hr Story Successfully Retrieved!',
                'data' => $story24
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the stories.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createStoryLike(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'likeuser_id' => 'required|integer|exists:users,id',
            'story_id' => 'required|integer|exists:story,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 400);
        }


        $story = Story::find($request->story_id);

        $uplodestoryuser_id = $story->user_id;

        $viewStory = new Storylike([
            'likeuser_id' => $request->likeuser_id,
            'story_id' => $request->story_id,
            'uplodestoryuser_id' => $uplodestoryuser_id,
        ]);

        if ($viewStory->save()) {
            return response()->json([
                'status' => true,
                'message' => 'Story Like created successfully',
                'data' => $viewStory
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create view story'
        ], 500);
    }

    public function allUserPostAndStory($id)
    {
        try {
            $followers = Followers::where('user_id', $id)->pluck('user_follow_id')->toArray();
            $following = Followers::where('user_follow_id', $id)->pluck('user_id')->toArray();
            $userIds = array_unique(array_merge([$id], $followers, $following));

            $currentDateTime = Carbon::now();
            $story24 = Story::where('upload_time', '<=', $currentDateTime)
                ->where('ending_time', '>=', $currentDateTime)
                ->whereIn('user_id', $userIds)
                ->with('user:id,username')
                ->get();

            $story24->map(function ($story) {
                $views = Viewstory::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->views = $views;
                $story->view_count = $views->count();

                $likes = Storylike::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->likes = $likes;
                $story->like_count = $likes->count();

                $shares = Sharestory::where('story_id', $story->id)
                    ->with('user:id,username')
                    ->get();
                $story->shares = $shares;
                $story->share_count = $shares->count();

                return $story;
            });

            $image_video = Post::with('user:id,username')->whereIn('user_id', $userIds)->get();
            $image_video->map(function ($post) {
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
                'status' => true,
                'message' => 'Story and Post Successfully Retrieved!',
                'story' => $story24,
                'image_video' => $image_video,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the stories.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
