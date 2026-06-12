<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\Sharestory;
use Illuminate\Support\Facades\Validator;


class SharestoryController extends Controller
{
    public function createshareStory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shareuser_id' => 'required|integer|exists:users,id',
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

        $viewStory = new Sharestory([
            'shareuser_id' => $request->shareuser_id,
            'story_id' => $request->story_id,
            'uplodestoryuser_id' => $uplodestoryuser_id,
        ]);

        if ($viewStory->save()) {
            return response()->json([
                'status' => true,
                'message' => 'Share story created successfully',
                'data' => $viewStory  
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to create Share story'
        ], 500);
    }
}


