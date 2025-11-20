<?php

namespace App\Http\Controllers\Api;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Http\Resources\MessageCollection;
use App\Http\Requests\MessageStoreRequest;
use App\Http\Requests\MessageUpdateRequest;

class MessageController extends Controller
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $messages = Message::latest()
            ->paginate();

        return new MessageCollection($messages);
    }

    public function MessagesActif(Request $request)
    {

        $messages = Message::where('etat', 1)->get();

        return new MessageCollection($messages);
    }

    

    /**
     * @param \App\Http\Requests\MessageStoreRequest $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

     //  dd($request);
       // Message::where('id', '<>', $message->id)->update(['etat' => 0]);
        //$validated = $request->validated();
        $newMessage = $message = Message::create([
            'flashinfo'   => $request['flashinfo'],
            'user'        => auth()->user()->name,
            'etat'        => 1,
        ]);

      
        Message::where('id', '!=', $newMessage->id)->update(['etat' => 0]);

        return new MessageResource($message);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Message $message
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Message $message)
    {

        return new MessageResource($message);
    }

    /**
     * @param \App\Http\Requests\MessageUpdateRequest $request
     * @param \App\Models\Message $massage
     * @return \Illuminate\Http\Response
     */
    public function update(MessageUpdateRequest $request, Message $message)
    {

        $validated = $request->validated();

        $message->update($validated);

        return new MessageResource($message);
    }

    /**
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Message $message
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Message $message)
    {

        $message->delete();

        return response()->noContent();
    }
}
