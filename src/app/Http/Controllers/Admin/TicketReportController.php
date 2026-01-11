<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\RegulationEntity;
use App\Http\Controllers\Controller;
use App\Models\ContactRequestSubject;

class TicketReportController extends Controller
{
    private $user;

    public function index(Request $request, $export = 0)
    {
        $users = User::query()->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('ticket_subject')) {
            $users->ticketSubject($request->get('ticket_subject'));
        }

        if ($request->has('regulation_entity')) {
            $users->regulation($request->get('regulation_entity'));
        }

        if ($request->has('user_name')) {
            $users->name($request->get('user_name'));
        }

        if ($request->has('country')) {
            $users->country($request->get('country'));
        }

        if ($request->has('sort_by')) {
            $users->orderBy('tickets_count', $request->get('sort_by'));
        }

        if ($request->has('status')) {
            $users->status($request->get('status'));
        }

        if ($request->has('created_at_from')) {
            $users->createdFrom($request->get('created_at_from'));
        }

        if ($request->has('created_at_to')) {
            $users->createdTo($request->get('created_at_to'));
        }

        $ticket_subjects = ContactRequestSubject::pluck('subject', 'id');

        $regulation_entities = RegulationEntity::getRegulationEntities();

        $countries = Country::getCountries(true);

        $users = $users->with([
            'country',
            'application.appType',
            'application.company',
            'lastTicket',
        ])->withCount([
            'tickets',
            'tickets as open_tickets_count' => function ($q) {
                $q->where('status', 1);
            },
            'tickets as closed_tickets_count' => function ($q) {
                $q->where('status', '!=', 1);
            },
        ]);

        if ($export) {
            return $users;
        }

        $users = $users->latest('id')->paginate();

        return view('templates.crm.admin.report_analytic.ticket', compact(
            'request',
            'users',
            'ticket_subjects',
            'regulation_entities',
            'countries'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'tickets',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Ticket Report'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function __constructor()
    {
        $this->user = auth()->user();
    }
}
