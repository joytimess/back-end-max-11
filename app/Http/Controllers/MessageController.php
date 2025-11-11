<?php

namespace App\Http\Controllers;

use App\Filament\Resources\UserResource;
use App\Http\Requests\MessageStoreRequest;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::get();
        return MessageResource::collection($messages);
    }

    public function createMessage(MessageStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try
        {
            $message = new Message;

            $message->name = $data['name'];
            $message->message = $data['message'];

            $message->save();

            DB::commit();

            return response()->json([
                'message' => 'Newer Message Just Added!',
                'data' => new MessageResource($message),
            ], 201);
        }
        catch(Exception $e)
        {
            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong when added new message',
                'data' => 'The error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
