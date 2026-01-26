<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppType;
use App\Models\Complaint;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\Role;
use App\Models\Symbol;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GenericApiController extends Controller
{
    private $api_limit = 100;

    public function getSymbolsPluckNameAndId(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $symbols = Symbol::query()
            ->where('name', 'LIKE', "{$q}%")
            ->limit($this->api_limit)
            ->pluck('name', 'id');

        $result = $symbols->map(function ($name, $id) {
            return ['id' => $id, 'value' => $name];
        })->values();

        return response()->json($result);
    }

    public function getMtAccountsByServerId(Request $request, $server_id)
    {
        $q = trim((string) $request->input('q', ''));

        $mt_accounts = MtAccount::query()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })
            ->where('login', 'LIKE', "{$q}%")
            ->whereHas('mtGroup', function ($q) use ($server_id) {
                $q->where('trading_server_id', $server_id);
            })
            ->limit($this->api_limit)
            ->pluck('login', 'id');

        $result = $mt_accounts->map(function ($login, $id) {
            return ['id' => $id, 'value' => $login];
        })->values();

        return response()->json($result);
    }

    public function getAgentsPluckNameAndId(Request $request)
    {
        $name = mysql_escape($request->q);

        $result = Application::query()
            ->userApplications()
            ->active()
            ->select([
                'users.application_id as application_id',
                DB::raw("IF(app_types.name = 'corporate', companies.company_name,  CONCAT(users.first_name, ' ', users.last_name)) as name"),
            ])
            ->join('app_types', 'applications.app_type_id', '=', 'app_types.id')
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->leftJoin('companies', 'companies.application_id', '=', 'applications.id')
            ->whereIn('app_types.name', AppType::$partnerAppTypes)
            ->where(function ($q) use ($name) {
                $q->whereRaw("companies.company_name like '%$name%'");
                $q->orWhere(function ($query) use ($name) {
                    $query->whereRaw("(CONCAT(users.first_name, ' ', users.last_name) like '%$name%'")->whereRaw('companies.company_name is null)');
                });
                $q->orWhereRaw("email like '%$name%'");
            })
            ->limit($this->api_limit)
            ->pluck('name', 'application_id')->map(function ($login, $id) {
                return ['id' => $id, 'value' => $login];
            })
        ->values();

        return response()->json($result);
    }

    public function getClientByAgentIdPluckNameAndId(Request $request, $id)
    {
        $name = mysql_escape($request->q);

        $result = Application::query()
            ->userApplications()
            ->select([
                'users.application_id as application_id',
                DB::raw("IF(app_types.name = 'corporate', companies.company_name,  CONCAT(users.first_name, ' ', users.last_name)) as name"),
            ])
            ->whereHas('appRelation', function ($q) use ($id) {
                $q->where('parent_app_id', $id);
            })
            ->whereHas('user.role', function ($q) {
                $q->whereIn('name', Role::$client_roles);
            })
            ->join('app_types', 'applications.app_type_id', '=', 'app_types.id')
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->leftJoin('companies', 'companies.application_id', '=', 'applications.id')
            ->where(function ($q) use ($name) {
                $q->whereRaw("companies.company_name like '%$name%'");
                $q->orWhere(function ($query) use ($name) {
                    $query->whereRaw("(CONCAT(users.first_name, ' ', users.last_name) like '%$name%'")->whereRaw('companies.company_name is null)');
                });
                $q->orWhereRaw("email like '%$name%'");
            })
            ->limit($this->api_limit)
            ->pluck('name', 'application_id')->map(function ($login, $id) {
                return ['id' => $id, 'value' => $login];
            })
        ->values();

        return response()->json($result);
    }

    public function getGroupsByTypeIdPluckNameAndId(Request $request, $type = 'real')
    {
        $q = trim((string) $request->input('q', ''));
        $escapeLike = fn ($s) => str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], $s);

        $pattern = '%' . $escapeLike($q) . '%';

        $result = MtGroup::query()
            ->where(function ($query) use ($pattern) {
                $query->where('name', 'like', $pattern)
                    ->orWhere('display_name', 'like', $pattern);
            })
            ->where('account_type', $type)
            ->limit($this->api_limit)
            ->pluck('name', 'id')
            ->map(function ($login, $id) {
                return ['id' => $id, 'value' => $login];
            })
            ->values();

        return response()->json($result);
    }

    public function getModelViewersResults(Request $request, $model, $id)
    {
        $allowedModels = [
            'Application',
            'Transaction',
            'Ticket',
            'Complaint',
            'Order',
        ];

        $modelClass = '\\App\\Models\\' . $model;
        if (!class_exists($modelClass)) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        if (!in_array($model, $allowedModels, true)) {
            return response()->json(['error' => 'Model not allowed'], 422);
        }

        $instance = $modelClass::query()->where('id', $id)
        ->when($modelClass instanceof Application || $modelClass instanceof Transaction, function ($q) {
            $q->userApplications();
        })
        ->when($modelClass instanceof Ticket || $modelClass instanceof Complaint, function ($q) {
            $q->whereHas('user.application', function ($a) {
                $a->userApplications();
            });
        })
        ->first();

        if (!$instance) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $viewers = $instance->viewers()->with([
            'user.role:id,display_name',
        ])->orderByDesc('id')->get();

        $result = $viewers->map(function ($viewer) {
            return [
                'user_name' => $viewer->user->full_name ?? 'Guest',
                'role' => $viewer->user->role->display_name ?? 'N/A',
                'viewed_at' => $viewer->created_at?->diffForHumans() ?? 'N/A',
            ];
        });

        return response()->json($result);
    }
}
