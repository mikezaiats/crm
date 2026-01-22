<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketTag;
use App\Models\UserTicketTag;
use Illuminate\Http\Request;

class TicketTagController extends Controller
{
    public function index(Request $request)
    {
        $ticket_tags = TicketTag::query();

        $ticket_tags = $ticket_tags->latest('id')->paginate();

        return view('templates.crm.admin.ticket_tag.index', compact('request', 'ticket_tags'));
    }

    public function create()
    {
        return view('templates.crm.admin.ticket_tag.create');
    }

    public function store(Request $request)
    {
        $ticket_tag = $this->validate($request, [
            'name' => 'required|string|max:500',
        ]);

        TicketTag::query()->create($ticket_tag);

        return redirect(route('ticket-tags.index'))->with('success', trans('content.added_successfully'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $ticket_tag = TicketTag::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-ticket_tag')) {
            $readonly = 'disabled';
        }

        return $this->edit($ticket_tag, $readonly, $locale);
    }

    public function edit($ticket_tag, $readonly, $locale = 'en')
    {
        $ticket_tag->translationObject($locale);
        $translated_fields = $ticket_tag->getTranslatable();

        return view('templates.crm.admin.ticket_tag.edit', compact('ticket_tag', 'readonly', 'translated_fields', 'locale'));
    }

    public function update(Request $request, $id)
    {
        $ticket_tag = TicketTag::findOrFail($id);

        $this->validate($request, [
            'name' => 'required|string|max:500',
        ]);

        $ticket_tag->name = $request->name;
        $ticket_tag->locale = $request->locale;
        $ticket_tag->save();

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $ticket_tag = TicketTag::findOrFail($id);
        $ticket_tag->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function storeUserTicketTags(Request $request)
    {
        $ticket_id = $request->ticket_id;
        $new_tags = $request->ticket_tag_id;

        $ticket = Ticket::findOrFail($ticket_id);
        $ticket_tags = $ticket->userTicketTags->pluck('ticket_tag_id')->toArray();

        $deleted_tags = array_diff($ticket_tags, $new_tags ?? []);
        $added_tags = array_diff($new_tags ?? [], $ticket_tags);

        $deleted_tags = UserTicketTag::query()->where('ticket_id', $ticket_id)->where('ticket_tag_id', $deleted_tags);
        $deleted_tags->delete();

        $new = [];
        foreach ($added_tags as $tag_id) {
            $new[] = [
                'ticket_id' => $ticket_id,
                'ticket_tag_id' => $tag_id,
            ];
        }
        $ticket->userTicketTags()->createMany($new);

        return response()->json([
            'message' => 'success',
        ]);
    }
}
