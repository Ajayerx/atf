<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Storyhighlight;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class StoryhighlightController extends Controller
{
    public function createStoryhightlight(Request $request)
    {
        try {
            // Validate request data
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
                'story_id' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $message = Storyhighlight::create([
                'user_id' => $request->user_id,
                'story_id' => $request->story_id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Storyhighlight create successfully!',
                'data' => $message
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while Storyhighlight.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteStoryhighlight($id)
    {
        try {
            $message = Storyhighlight::find($id);
            if (!$message) {
                return response()->json([
                    'status' => false,
                    'message' => 'Storyhighlight not found.'
                ], 404);
            }
            $message->delete();

            return response()->json([
                'status' => true,
                'message' => 'Storyhighlight deleted successfully!'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while deleting the Storyhighlight.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function viewStoryhighlight($id)
    {
        try {
            
            $storyHighlight = StoryHighlight::with(['user:id,username', 'story:id,user_id,image_video,title'])
                ->findOrFail($id);
    
            return response()->json([
                'status' => true,
                'message' => 'Story Highlight retrieved successfully!',
                'data' => $storyHighlight
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the story highlight.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
