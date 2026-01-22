<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CareerStatusesEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\CareerRequest;
use App\Models\Career;
use App\Models\Department;
use App\Repositories\AffiliateWebsiteRepository;
use App\Repositories\Interfaces\CareerRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    protected CareerRepositoryInterface $repository;

    protected CountryRepositoryInterface $countryRepository;

    protected AffiliateWebsiteRepository $affiliateWebsiteRepository;

    protected $user;

    public function __construct(
        CareerRepositoryInterface $repository,
        CountryRepositoryInterface $countryRepository,
        AffiliateWebsiteRepository $affiliateWebsiteRepository
    ) {
        $this->repository = $repository;
        $this->countryRepository = $countryRepository;
        $this->affiliateWebsiteRepository = $affiliateWebsiteRepository;
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $careers = Career::query();

        if ($request->has('title')) {
            $careers->title($request->get('title'));
        }

        $careers = $careers->with('department:id,name')->latest('id')->paginate();

        return view('templates.crm.admin.career.index', compact('careers'));
    }

    public function create()
    {
        if (!$this->user->can('create-career')) {
            abort(401);
        }

        $allCountries = $this->countryRepository->getAllCountriesGroupedByRegion();

        $websites = $this->affiliateWebsiteRepository->getAll();

        $departments = Department::pluck('name', 'id');

        $statuses = CareerStatusesEnum::cases();

        return view('templates.crm.admin.career.create', compact('allCountries', 'websites', 'departments', 'statuses'));
    }

    public function store(CareerRequest $request)
    {
        if (!$this->user->can('create-career')) {
            abort(401);
        }

        $this->repository->createCareer((object) $request->validated());

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('careers.index');
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!$this->user->can('view-career') && !$this->user->can('edit-career')) {
            abort(401);
        }

        $allCountries = $this->countryRepository->getAllCountriesGroupedByRegion();

        $websites = $this->affiliateWebsiteRepository->getAll();

        $career = $this->repository->find($id);

        $readOnly = !$this->user->can('edit-career');

        $departments = Department::pluck('name', 'id');

        $statuses = CareerStatusesEnum::cases();

        return view('templates.crm.admin.career.edit', compact('allCountries', 'websites', 'career', 'departments', 'readOnly', 'statuses'));
    }

    public function update(CareerRequest $request, $id)
    {
        if (!$this->user->can('edit-career')) {
            abort(401);
        }

        $this->repository->updateCareer($this->repository->find($id), (object) $request->validated());

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('careers.index');
    }

    public function destroy(Request $request, $id)
    {
        if (!$this->user->can('delete-career')) {
            abort(401);
        }

        $this->repository->deleteCareer($this->repository->find($id));

        session()->flash('success', trans('content.deleted_successfully'));

        return response(200);
    }
}
