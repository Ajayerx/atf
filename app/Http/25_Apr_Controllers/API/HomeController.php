<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    public function searchUser(Request $request)
    {
        try {
            $searchTerm = $request->input('input'); // Get search input
            
            // Check if search term is provided
            if (!$searchTerm) {
                return response()->json([
                    'status' => false,
                    'message' => 'Please provide a search query.'
                ], 400);
            }
            
            // Fields to search
            $searchFields = ['username', 'email', 'display_name'];
    
            $users = User::select('id', 'username')->where('status', 'active')->where(function ($query) use ($searchTerm, $searchFields) {
                foreach ($searchFields as $field) {
                    $query->orWhere($field, 'like', "%{$searchTerm}%");
                }
            })->get();
    
            return response()->json([
                'status' => true,
                'message' => 'User search results.',
                'count' => count($users),
                'data' => $users
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while searching users.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
