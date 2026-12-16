<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SendMessageRequest;
use App\Http\Resources\Api\ChatMessageCollection;
use App\Http\Resources\Api\ChatMessageResource;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use Illuminate\Http\Response;

class ChatMessageController extends Controller
{
    /**
     * @OA\Get(
     *      path="/chat/rooms/{roomId}/messages",
     *      operationId="getChatMessagesList",
     *      tags={"Chat Messages"},
     *      summary="Get list of chat messages",
     *      description="Returns paginated list of messages for chat room, newest first",
     *      security={{"sanctum": {}}},
     *
     *      @OA\Parameter(
     *          name="roomId",
     *          description="Chat room id",
     *          required=true,
     *          in="path",
     *
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *
     *      @OA\Parameter(
     *          name="page",
     *          description="Page number",
     *          required=false,
     *          in="query",
     *
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *
     *          @OA\JsonContent(
     *              type="object",
     *
     *              @OA\Property(
     *                  property="data",
     *                  type="array",
     *
     *                  @OA\Items(ref="#/components/schemas/ChatMessageResource")
     *              ),
     *
     *              @OA\Property(property="links", type="object", description="Pagination links"),
     *              @OA\Property(property="meta", type="object", description="Pagination metadata")
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      ),
     *
     *      @OA\Response(
     *          response=403,
     *          description="Forbidden - user is not a chat room participant",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ForbiddenException")
     *      ),
     *
     *      @OA\Response(
     *          response=404,
     *          description="Chat room not found",
     *
     *          @OA\JsonContent(ref="#/components/schemas/NotFoundException")
     *      )
     * )
     */
    public function index($roomId)
    {
        $chatRoom = ChatRoom::findOrFail($roomId);

        $this->authorize('view', $chatRoom);

        $messages = ChatMessage::where('chat_room_id', $roomId)
            ->with('user')
            ->orderBy('date', 'desc')
            ->paginate(50);

        return new ChatMessageCollection($messages);
    }

    /**
     * @OA\Post(
     *      path="/chat/rooms/{roomId}/messages",
     *      operationId="sendChatMessage",
     *      tags={"Chat Messages"},
     *      summary="Send message to chat room",
     *      description="Creates a new message in private or group chat room for authenticated participant",
     *      security={{"sanctum": {}}},
     *
     *      @OA\Parameter(
     *          name="roomId",
     *          description="Chat room id",
     *          required=true,
     *          in="path",
     *
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *
     *      @OA\RequestBody(
     *          required=true,
     *
     *          @OA\JsonContent(
     *              required={"message"},
     *
     *              @OA\Property(
     *                  property="message",
     *                  type="string",
     *                  maxLength=5000,
     *                  example="Hello group!"
     *              )
     *          )
     *      ),
     *
     *      @OA\Response(
     *          response=201,
     *          description="Message created successfully",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ChatMessageResource")
     *      ),
     *
     *      @OA\Response(
     *          response=401,
     *          description="Unauthenticated"
     *      ),
     *
     *      @OA\Response(
     *          response=403,
     *          description="Forbidden - user is not a chat room participant",
     *
     *          @OA\JsonContent(ref="#/components/schemas/ForbiddenException")
     *      ),
     *
     *      @OA\Response(
     *          response=404,
     *          description="Chat room not found",
     *
     *          @OA\JsonContent(ref="#/components/schemas/NotFoundException")
     *      ),
     *
     *      @OA\Response(
     *          response=422,
     *          description="Validation error"
     *      ),
     *
     *      @OA\Response(
     *          response=429,
     *          description="Too many messages"
     *      )
     * )
     */
    public function store($roomId, SendMessageRequest $request)
    {
        $chatRoom = ChatRoom::findOrFail($roomId);

        $this->authorize('sendMessage', $chatRoom);

        $message = ChatMessage::create([
            'chat_room_id' => $roomId,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $message->load('user');

        broadcast(new MessageSent($message))->toOthers();

        return (new ChatMessageResource($message))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
