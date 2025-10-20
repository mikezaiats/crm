<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\UserArchivedChat;
use Illuminate\Http\Request;

class UserArchivedChatsController extends Controller
{
    public function index(Request $request)
    {
        $regulation_entities = RegulationEntity::getRegulationEntities();

        $chats = UserArchivedChat::query()
        ->where(function ($query) {
            $query->whereHas('application', function ($q) {
                $q->userApplications();
            })
            ->when(in_array(auth()->user()->role->name, array_merge(Role::$customer_services, Role::$admin_role)), function ($q) {
                $q->orWhereNull('application_id');
            });
        });

        if ($request->has('regulation_entity')) {
            $regulation_entity_selected = $request->get('regulation_entity');
            $chats->whereHas('application.affiliateWebsite.regulationEntity', function ($e) use ($regulation_entity_selected) {
                $e->where('id', $regulation_entity_selected);
            });
        }

        if ($request->has('user_name')) {
            $name = $request->get('user_name');
            $chats->where(function ($query) use ($name) {
                $query->whereHas('application.user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhere('name', 'like', '%' . $name . '%');
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $chats->whereHas('application', function ($a) use ($application_id) {
                $a->identifierId($application_id);
            });
        }

        if ($request->has('from_date')) {
            $from_date = $request->get('from_date');
            $chats->whereDate('created_at', '>=', $from_date);
        }

        if ($request->has('to_date')) {
            $to_date = $request->get('to_date');
            $chats->whereDate('created_at', '<=', $to_date);
        }

        if ($request->has('chat_id')) {
            $chat_id = $request->get('chat_id');
            $chats->where('chat_id', 'like', '%' . $chat_id . '%');
        }

        $chats = $chats
            ->with([
                'userArchivedChatConversations.user',
                'application.mainUser',
                'application.affiliateWebsite.regulationEntity'
            ])
            ->withCount('userArchivedChatConversations')
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.user_archived_chats.all_chats', compact('chats', 'regulation_entities', 'request'));
    }

    public function show(Request $request, $id)
    {
        $archived_chat = UserArchivedChat::query()
            ->with([
                'userArchivedChatConversations.user.role',
                'application.mainUser',
            ])
            ->findOrFail($id);

        $client_roles = Role::$client_roles;

        return view('templates.crm.admin.user_archived_chats.edit', compact('archived_chat', 'client_roles'));
    }

    public function destroy(Request $request, $id)
    {
        $chat = UserArchivedChat::findOrFail($id);

        $chat->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
