<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConversChatConversation;
use App\Models\Role;
use Illuminate\Http\Request;

class ConversChatsController extends Controller
{
    public function index(Request $request)
    {
        $conversations = ConversChatConversation::query()
            ->when($request->has('application_id') && !blank($request->get('application_id')), function ($q) use ($request) {
                $q->where('client_app_id', $request->get('application_id'));
            })
            ->with([
                'clientApplication.mainUser', 'firstConversChat'
            ])
            ->where(function ($q) {
                $q->whereHas('clientApplication', function ($a) {
                    $a->userApplications();
                })
                ->when(!in_array(auth()->user()->role->name, Role::$account_manager_roles), function ($q) {
                    $q->orWhereDoesntHave('clientApplication');
                });
            })
            ->withCount('conversChats')
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.convers_chats.all_chats', compact('conversations'));
    }

    public function show(Request $request, $id)
    {
        $conversConversation = ConversChatConversation::query()
            ->where('id', $id)
            ->with([
                'clientApplication.mainUser',
                'conversChats.conversAccount.application.mainUser',
            ])
            ->first();

        return view('templates.crm.admin.convers_chats.edit', compact('conversConversation'));
    }
}
