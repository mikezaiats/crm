<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppWallet;
use App\Models\Currency;
use App\Models\RegulationEntity;
use Illuminate\Http\Request;

class AppWalletController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $regulation_entities = RegulationEntity::getRegulationEntities();

        $app_wallets = AppWallet::query();

        $app_wallets->whereHas('application', function ($a) use ($request) {
            $a->userApplications();

            if ($request->has('regulation_entity')) {
                $a->affiliateWebsite($request->get('regulation_entity'));
            }
        });

        if ($request->has('name')) {
            $name = $request->get('name');
            $app_wallets->whereHas('application', function ($a) use ($name) {
                $a->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('currency')) {
            $currency = $request->get('currency');
            $app_wallets->whereHas('currency', function ($c) use ($currency) {
                $c->name($currency);
            })->orWhereHas('currency', function ($c) use ($currency) {
                $c->code($currency);
            });
        }

        $app_wallets = $app_wallets->latest('id')->with(['application.mainUser'])->withAggregate('currency', 'code')->paginate();

        return view('templates.crm.admin.app_wallet.index', compact('app_wallets', 'request', 'regulation_entities'));
    }

    public function create()
    {
        $currencies = Currency::getWalletableCurrenciesBasedWebsite();

        $applications = Application::geActiveClientApplications()->doesntHaveWallet()->get();

        return view('templates.crm.admin.app_wallet.create', compact('applications', 'currencies'));
    }

    public function store(Request $request)
    {
        $application_ids = Application::activeAppIds();

        $app_wallet = $this->validate(request(), [
            'application_id' => 'required|numeric|in:' . implode(',', (array) $application_ids),
            'currency_id' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'balance' => 'numeric|min:0',
        ]);
        AppWallet::query()->create($app_wallet);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('app-wallets.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_wallet')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $app_wallet = AppWallet::findOrFail($id);

        abort_if(!Application::isMyApplication($app_wallet->application_id), 403);

        $currencies = Currency::getWalletableCurrenciesBasedWebsite();

        return view('templates.crm.admin.app_wallet.edit', compact('app_wallet', 'currencies', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $app_wallet = AppWallet::findOrFail($id);

        abort_if(!Application::isMyApplication($app_wallet->application_id), 403);

        $this->validate(request(), [
            'currency_id' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'balance' => 'numeric|min:0',
        ]);

        $app_wallet->currency_id = $request->get('currency_id');
        $app_wallet->balance = $request->get('balance');
        $app_wallet->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('app-wallets.index');
    }

    public function destroy(Request $request, $id)
    {
        $app_wallet = AppWallet::findOrFail($id);
        $app_wallet->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
