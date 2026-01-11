<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\UserArchivedChat;
use App\Models\UserArchivedChatConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class UserArchivedChatsController extends Controller
{
    public function index(Request $request)
    {
        $regulation_entities = RegulationEntity::getRegulationEntities();

        $threads = UserArchivedChatConversation::query()
            ->select(
                'user_archived_chat_id',
                'thread_id',
                DB::raw('MIN(created_at) as created_at'),
                DB::raw('COUNT(id) as replies_count'),
            )
            ->groupBy('user_archived_chat_id', 'thread_id', )
            ->with([
                'userArchivedChat.application.mainUser',
                'userArchivedChat.application.affiliateWebsite.regulationEntity',
                'userArchivedChat',
            ])
            ->whereHas('userArchivedChat', function ($chats) use ($request) {
                $chats->where(function ($query) {
                    $query->whereHas('application', function ($q) {
                        $q->userApplications();
                    });

                    $query->when(
                        in_array(auth()->user()->role->name, array_merge(Role::$customer_services, Role::$admin_role)),
                        function ($q) {
                            $q->orWhereNull('application_id');
                        }
                    );
                });

                if ($request->has('regulation_entity')) {
                    $chats->whereHas(
                        'application.affiliateWebsite.regulationEntity',
                        fn ($e) => $e->where('id', $request->regulation_entity)
                    );
                }

                if ($request->has('user_name')) {
                    $name = $request->user_name;
                    $chats->where(function ($query) use ($name) {
                        $query->whereHas('application.user', function ($u) use ($name) {
                            $u->name($name);
                        })->orWhere('name', 'like', "%{$name}%");
                    });
                }

                if ($request->has('application_id')) {
                    $chats->whereHas('application', fn ($a) => $a->identifierId($request->application_id));
                }

                if ($request->has('from_date')) {
                    $chats->whereDate('created_at', '>=', $request->from_date);
                }

                if ($request->has('to_date')) {
                    $chats->whereDate('created_at', '<=', $request->to_date);
                }

                if ($request->has('chat_id')) {
                    $chats->where('chat_id', 'like', "%{$request->chat_id}%");
                }
            })
            ->latest()
            ->paginate();

        return view(
            'templates.crm.admin.user_archived_chats.all_chats',
            compact('threads', 'regulation_entities', 'request')
        );
    }

    public function show(Request $request, $id, string $threadId)
    {
        $archivedChat = UserArchivedChat::query()
            ->with([
                'application.mainUser',
            ])
            ->findOrFail($id);

        $threadMessages = $archivedChat
            ->threadMessages($threadId)
            ->with([
                'user' => fn ($q) => $q->withTrashed()->select('id', 'email', 'profile_pic', 'first_name', 'last_name', 'role_id', 'application_id'),
                'user.role' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            ])
            ->get();

        $client_roles = Role::$client_roles;

        return view('templates.crm.admin.user_archived_chats.edit', compact(
            'archivedChat',
            'client_roles',
            'threadMessages',
            'threadId'
        ));
    }

    /**
     * @throws Throwable
     */
    public function destroy(Request $request, int $id, string $threadId)
    {
        DB::transaction(function () use ($id, $threadId) {
            $chat = UserArchivedChat::query()
                ->whereKey($id)
                ->whereHas(
                    'userArchivedChatConversations',
                    fn ($q) =>
                $q->where('thread_id', $threadId)
                )
                ->firstOrFail();

            $chat->userArchivedChatConversations()
                ->where('thread_id', $threadId)
                ->delete();

            $hasRemainingThreads = $chat->userArchivedChatConversations()
                ->where('thread_id', '!=', $threadId)
                ->exists();

            if (! $hasRemainingThreads) {
                $chat->delete();
            }
        });

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
