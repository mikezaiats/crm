<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\CitiesStoreRequest;
use App\Http\Requests\CitiesUpdateRequest;
use App\Repositories\Interfaces\CityRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\ProvinceRepositoryInterface;
use Exception;

class CityController extends Controller
{
    /**
     * @param  CountryRepositoryInterface  $countryRepository
     * @param  ProvinceRepositoryInterface  $provinceRepository
     * @param  CityRepositoryInterface  $cityRepository
     */
    public function __construct(
        protected CountryRepositoryInterface $countryRepository,
        protected ProvinceRepositoryInterface $provinceRepository,
        protected CityRepositoryInterface $cityRepository
    ) {
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request, $export = 0): mixed
    {
        $countries = $this->countryRepository->getAllCountriesPluckNameAndId();

        $provinces = $this->provinceRepository->pluckNamesAndIds();

        if ($export) {
            return $this->cityRepository->getAllWithoutPaginate();
        }

        $cities = $this->cityRepository->getAll();

        return view(
            'templates.crm.admin.city.index',
            compact(
                'cities',
                'provinces',
                'request',
                'countries'
            )
        );
    }

    /**
     * @return mixed
     */
    public function create(): mixed
    {
        $provinces = $this->provinceRepository->pluckNamesAndIds();

        return view('templates.crm.admin.city.create', compact('provinces'));
    }

    /**
     * @param  CitiesStoreRequest  $request
     * @return RedirectResponse
     */
    public function store(CitiesStoreRequest $request): RedirectResponse
    {
        $this->cityRepository->create($request->validated());

        return redirect()
            ->route('cities.index')
            ->with('success', trans('content.added_successfully'));
    }

    /**
     * @param  Request  $request
     * @param $id
     * @param  string  $locale
     * @return mixed
     */
    public function show(Request $request, $id, string $locale = 'en'): mixed
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-city')) {
            $readonly = 'disabled';
        }

        return $this->edit($request, $id, $locale, $readonly);
    }

    /**
     * @param  Request  $request
     * @param $id
     * @param $locale
     * @param  null  $readOnly
     * @return mixed
     */
    public function edit(Request $request, $id, $locale, $readOnly = null): mixed
    {
        $city = $this->cityRepository->edit($id, $locale);

        $provinces = $this->provinceRepository->pluckNamesAndIds();

        return view(
            'templates.crm.admin.city.edit',
            compact(
                'provinces',
                'city',
                'request',
                'readOnly'
            )
        );
    }

    /**
     * @param  CitiesUpdateRequest  $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(CitiesUpdateRequest $request, $id): RedirectResponse
    {
        $this->cityRepository->update($request->validated(), $id);

        return redirect()
            ->route('cities.index')
            ->with('success', trans('content.updated_successfully'));
    }

    /**
     * @param  Request  $request
     * @param $id
     */
    public function destroy(Request $request, $id)
    {
        $this->cityRepository->destroy($id);

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'cities',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Cities',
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
}
