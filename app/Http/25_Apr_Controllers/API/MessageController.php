<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function createMessage(Request $request)
    {
        try {
            // Validate request data
            $validator = Validator::make($request->all(), [
                'send_user' => 'required|exists:users,id',
                'receive_user' => 'required||exists:users,id',
                'message' => 'required|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $message = Message::create([
                'send_user' => $request->send_user,
                'receive_user' => $request->receive_user,
                'message' => $request->message
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully!',
                'data' => $message
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while sending the message.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateMessage(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'message' => 'required|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $message = Message::findOrFail($id);
            $message->update([
                'message' => $request->message,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Message updated successfully!',
                'data' => $message
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while updating the message.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function messageList(Request $request)
    {
        try {
            $seens = Message::where(['send_user' => $request->send_user, 'receive_user' => $request->receive_user, 'seen_status' => 0])->get();

            foreach ($seens as $seen) {
                $seenData = Message::findOrFail($seen->id);
                $seenData->update([
                    'seen_status' => 1,
                ]);
            }

            $messages = Message::where(function ($query) use ($request) {
                $query->where('send_user', $request->send_user)
                      ->where('receive_user', $request->receive_user);
            })
            ->orWhere(function ($query) use ($request) {
                $query->where('send_user', $request->receive_user)
                      ->where('receive_user', $request->send_user);
            })
            ->with(['sender:id,username', 'receiver:id,username', 'story:id,user_id,image_video,title'])
            ->orderBy('created_at', 'ASC')->get();

            if ($messages->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Message not found.'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Message retrieved successfully!',
                'data' => $messages
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the message.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteMessage($id)
    {
        try {
            $message = Message::find($id);
            if (!$message) {
                return response()->json([
                    'status' => false,
                    'message' => 'Message not found.'
                ], 404);
            }
            $message->delete();

            return response()->json([
                'status' => true,
                'message' => 'Message deleted successfully!'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while deleting the message.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function messageUserList(Request $request)
    {
        try {
            $messages = Message::where('send_user', $request->send_user)->with('receiver:id,username')->latest('id')->get()->unique('receive_user');

            if ($messages->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No messages found.'
                ], 404);
            }
            $filteredMessages = $messages->map(function ($message) {
                return [
                    'send_user' => $message->send_user,
                    'id' => $message->receiver->id ?? null,
                    'username' => $message->receiver->username ?? null
                ];
            });

            return response()->json([
                'status' => true,
                'message' => 'Messages retrieved successfully!',
                'data' => $filteredMessages
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while fetching the messages.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createComment(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'send_user' => 'required|exists:users,id',
                'receive_user' => 'required||exists:users,id',
                'message' => 'required|string|max:500',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $message = Message::create([
                'send_user' => $request->send_user,
                'receive_user' => $request->receive_user,
                'message' => $request->message,
                'story_id' => $request->story_id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Comment sent successfully!',
                'data' => $message
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'An error occurred while sending the comment.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
