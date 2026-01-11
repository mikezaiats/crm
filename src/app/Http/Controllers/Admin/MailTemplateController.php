<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MailTemplateRequest;
use App\Repositories\Interfaces\MailTemplateRepositoryInterface;
use Illuminate\Http\Request;

class MailTemplateController extends Controller
{
    protected MailTemplateRepositoryInterface $repository;

    protected $user;

    public function __construct(MailTemplateRepositoryInterface $repository)
    {
        $this->repository = $repository;
        $this->user = auth()->user();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$this->user->can('view-mail_templates')) {
            abort(401);
        }

        $templates = $request->get('filter') ? $this->repository->filterForUser($request->all(), $this->user->id)->paginate()
                                                : $this->repository->allForUser($this->user->id)->paginate();

        return view('templates.crm.admin.mail_template.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!$this->user->can('create-mail_templates')) {
            abort(401);
        }

        return view('templates.crm.admin.mail_template.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  MailTemplateRequest  $request
     */
    public function store(MailTemplateRequest $request)
    {
        if (!$this->user->can('create-mail_templates')) {
            abort(401);
        }

        $data = $request->validated();
        $data['user_id'] = $this->user->id;
        $this->repository->create($data);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mail-templates.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     */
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
        if (!$this->user->can('view-mail_templates') && !$this->user->can('edit-mail_templates')) {
            abort(401);
        }

        $canEdit = true;
        if (!$this->user->can('edit-mail_templates')) {
            $canEdit = false;
        }
        $template = $this->repository->findForUser($id, $this->user->id)->firstOrFail();

        return view('templates.crm.admin.mail_template.edit', compact('template', 'canEdit'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  MailTemplateRequest  $request
     * @param  int  $id
     */
    public function update(MailTemplateRequest $request, $id)
    {
        if (!$this->user->can('edit-mail_templates')) {
            abort(401);
        }

        $this->repository->update($this->repository->findForUser($id, $this->user->id)->firstOrFail(), $request->validated());
        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('mail-templates.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     */
    public function destroy(Request $request, $id)
    {
        if (!$this->user->can('delete-mail_templates')) {
            abort(401);
        }

        $this->repository->delete($this->repository->findForUser($id, $this->user->id)->firstOrFail());

        session()->flash('success', trans('content.deleted_successfully'));

        return response(200);
    }
}
