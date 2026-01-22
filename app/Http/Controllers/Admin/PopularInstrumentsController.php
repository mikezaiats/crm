<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\PopularInstrument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PopularInstrumentsController extends Controller
{
    /**
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request): mixed
    {
        $instruments = PopularInstrument::query()->with('instrument');
        $instruments = $instruments->orderBy('instrument_id');

        if ($request->has('instrument_id')) {
            $instruments->instrumentId($request->get('instrument_id'));
        }

        if ($request->has('name')) {
            $instruments->instrumentName($request->get('name'));
        }

        if ($request->has('active')) {
            $instruments->active($request->get('active'));
        }

        $instruments = $instruments->latest('id')->paginate();

        $all_instruments = Instrument::all()->pluck('symbol', 'id')->toArray();

        return view(
            'templates.crm.admin.popular_instruments.index',
            compact(
                'instruments',
                'all_instruments',
                'request'
            )
        );
    }

    /**
     * @return mixed
     */
    public function create(): mixed
    {
        $instruments = Instrument::all()->pluck('symbol', 'id')->toArray();

        return view('templates.crm.admin.popular_instruments.create', compact('instruments'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // validate the data and if instrument_id is not unique, throw an error
        $request->validate([
            'instrument_id' => 'required|exists:instruments,id|unique:popular_instruments,instrument_id,NULL,id,deleted_at,NULL',
        ]);

        // store
        $popularInstrument = new PopularInstrument();
        $popularInstrument->instrument_id = $request->get('instrument_id');
        $popularInstrument->save();

        return redirect()
            ->route('popular-instruments.index')
            ->with('success', trans('content.added_successfully'));
    }

    /**
     * @param Request $request
     * @param $id
     * @param string $locale
     * @return mixed
     */
    public function show(Request $request, $id, string $locale = 'en'): mixed
    {
        $readonly = null;
        if (auth()->user()?->cannot('edit-popular_instruments')) {
            $readonly = 'disabled';
        }

        return $this->edit($request, $id, $locale, $readonly);
    }

    /**
     * @param Request $request
     * @param $id
     * @param $locale
     * @param null $readOnly
     * @return mixed
     */
    public function edit(Request $request, $id, $locale, $readOnly = null): mixed
    {
        $instruments = Instrument::all()->pluck('name', 'id')->toArray();
        $popular_instrument = PopularInstrument::query()->where('id', $id)->first();

        return view(
            'templates.crm.admin.popular_instruments.edit',
            compact(
                'instruments',
                'popular_instrument',
                'request',
                'readOnly'
            )
        );
    }

    /**
     * @param Request $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // validate the data and if instrument_id is not unique, throw an error
        $request->validate([
            'instrument_id' => 'required|exists:instruments,id|unique:popular_instruments,instrument_id,' . $id . ',id,deleted_at,NULL',
        ]);

        // update
        $popularInstrument = PopularInstrument::query()->where('instrument_id', $id)->first();
        $popularInstrument->instrument_id = $request->get('instrument_id');
        $popularInstrument->save();

        return redirect()
            ->route('popular-instruments.index')
            ->with('success', trans('content.updated_successfully'));
    }

    /**
     * @param Request $request
     * @param $id
     */
    public function destroy(Request $request, $id)
    {
        PopularInstrument::query()->where('id', $id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
