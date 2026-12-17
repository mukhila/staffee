<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Services\Chat\ChatAttachmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct(private readonly ChatAttachmentService $attachments) {}

    public function index()
    {
        $me = Auth::id();

        $unreadByUser = Message::where('to_id', $me)
            ->whereNull('read_at')
            ->selectRaw('from_id, COUNT(*) as unread_count')
            ->groupBy('from_id')
            ->pluck('unread_count', 'from_id')
            ->all();

        // Active colleagues, prioritizing those with unread messages.
        $users = User::where('id', '!=', $me)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->sortByDesc(fn ($u) => ($unreadByUser[$u->id] ?? 0) > 0 ? 1 : 0)
            ->values();

        return view('chat.index', compact('users', 'unreadByUser'));
    }

    public function getMessages(Request $request, $userId)
    {
        $me = Auth::id();
        $afterId = $request->integer('after', 0);

        $query = Message::where(function ($q) use ($me, $userId) {
            $q->where(fn ($a) => $a->where('from_id', $me)->where('to_id', $userId))
              ->orWhere(fn ($b) => $b->where('from_id', $userId)->where('to_id', $me));
        });

        if ($afterId > 0) {
            $query->where('id', '>', $afterId);
        }

        $messages = $query->orderBy('id', 'asc')->get();

        // Mark incoming messages as read
        Message::where('from_id', $userId)->where('to_id', $me)->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages);
    }

    public function unreadCount()
    {
        $me = Auth::id();

        $unreadBySender = Message::where('to_id', $me)
            ->whereNull('read_at')
            ->selectRaw('from_id, COUNT(*) as unread_count')
            ->groupBy('from_id')
            ->pluck('unread_count', 'from_id')
            ->all();

        $count = array_sum($unreadBySender);

        $latest = null;
        if ($count > 0) {
            $latestMsg = Message::with('from:id,name')
                ->where('to_id', $me)
                ->whereNull('read_at')
                ->orderByDesc('id')
                ->first();

            if ($latestMsg) {
                $latest = [
                    'id' => $latestMsg->id,
                    'from_id' => $latestMsg->from_id,
                    'from_name' => $latestMsg->from?->name ?? 'Colleague',
                    'from_initials' => $latestMsg->from?->avatar_initials ?? '?',
                    'body' => $latestMsg->body,
                    'attachment_name' => $latestMsg->attachment_name,
                    'created_at' => $latestMsg->created_at?->toIso8601String(),
                ];
            }
        }

        return response()->json([
            'count' => $count,
            'unread_by_sender' => $unreadBySender,
            'latest_message' => $latest,
        ]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'to_id'      => 'required|exists:users,id',
            'body'       => 'nullable|string|max:5000',
            'attachment' => ChatAttachmentService::validationRule(),
        ], [
            'attachment.mimes' => 'That file type cannot be sent. Use an image, PDF, Office document, text/CSV or ZIP file.',
            'attachment.max'   => 'Attachments must be 10 MB or smaller.',
        ]);

        if (!$request->filled('body') && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Message or attachment is required'], 422);
        }

        $file = $request->hasFile('attachment')
            ? $this->attachments->store($request->file('attachment'), 'direct')
            : null;

        $message = Message::create([
            'from_id'         => Auth::id(),
            'to_id'           => $request->to_id,
            'body'            => $request->body,
            'attachment_path' => $file['path'] ?? null,
            'attachment_name' => $file['name'] ?? null,
            'attachment_type' => $file['type'] ?? null,
        ]);

        broadcast(new \App\Events\MessageSent($message))->toOthers();

        return response()->json($message);
    }

    /** Only the sender and the recipient can open a direct-message attachment. */
    public function attachment(Message $message)
    {
        abort_unless(in_array((int) Auth::id(), [(int) $message->from_id, (int) $message->to_id], true), 404);
        abort_unless($message->attachment_path, 404);

        return $this->attachments->respond($message->attachment_path, $message->attachment_name, $message->attachment_type);
    }
}
