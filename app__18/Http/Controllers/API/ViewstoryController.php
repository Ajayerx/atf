<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\Viewstory;
use Illuminate\Support\Facades\Validator;

class ViewstoryController extends Controller
{
    public function createviewStory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'viewuser_id' => 'required|integer|exists:users,id',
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

        $viewStory = new Viewstory([
            'viewuser_id' => $request->viewuser_id,
            'story_id' => $request->story_id,
            'uplodestoryuser_id' => $uplodestoryuser_id,
        ]);

        if ($viewStory->save()) {
            return response()->json([
                'status' => true,
                'message' => 'View story created successfully',
                'data' => $viewStory  
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create view story'
        ], 500);
    }

    public function viewStory($id)
    {
        
        $viewCount = Viewstory::distinct('viewuser_id')
                             ->pluck('viewuser_id');

        return response()->json([
            'status' => 'success',
            'message' => 'Total viewed stories',
            'total_users' => count($viewCount), 
            'user' => $viewCount 
        ], 200);
    }
}
