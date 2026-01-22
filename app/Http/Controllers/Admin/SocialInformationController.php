<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserExtra;
use Exception;
use Illuminate\Http\Request;

class SocialInformationController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'experience_level' => 'nullable',
            'religion' => 'nullable',
            'job_title' => 'nullable',
            'marital_status_id' => 'nullable|numeric|exists:marital_statuses,id',
            'interests' => 'nullable',
        ]);

        $data['interests'] = explode(',', $data['interests']);

        try {
            UserExtra::query()->updateOrCreate([
                'user_id' => $request->get('user_id'),
            ], $data);

            $request->session()->flash('success', trans('content.updated_successfully'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.request_failed'));
        }

        return back();
    }

    public function show($id)
    {
        abort(404);
    }

    public function edit($id)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy($id)
    {
        abort(404);
    }
}
