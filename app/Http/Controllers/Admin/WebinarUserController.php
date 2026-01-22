<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NotifyWebinarOnRegister;
use App\Models\AffiliateWebsite;
use App\Models\Webinar;
use App\Models\WebinarUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WebinarUserController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $user_affiliate = $this->user->application->affiliate_website_id;

        $affiliate = AffiliateWebsite::findOrFail($user_affiliate);

        $user_webinars = WebinarUser::query()->where('user_id', $this->user->id)->pluck('webinar_id')->toArray();

        $webinars = Webinar::with(['webinarAssignee', 'webinarAssignee.assignee', 'webinarUsers'])->where('status', '1')
            ->whereHas('webinarRegulationEntities', function ($w) use ($affiliate) {
                $w->where('entity_id', $affiliate->regulation_entity_id);
            })->latest('id')->paginate();

        $webinar = Webinar::getTranslatedContent($webinars, session('locale'));

        return view('templates.crm.members.user-webinars', compact('webinars', 'user_webinars'));
    }

    public function registerInWebinar(Request $request)
    {
        $webinar = Webinar::query()->where('id', $request->webinar_id)->withCount('webinarUsers')->get();
        $webinars = Webinar::getTranslatedContent($webinar, session('locale'));

        $locale = locale();
        $first_name = $this->user->first_name;
        $host = $this->user->application->affiliateWebsite->name;

        foreach ($webinars as $webinar) {
            if (!isset($webinar->limit) || $webinar->webinar_users_count < $webinar->limit) {
                WebinarUser::updateOrCreate([
                    'webinar_id' => $webinar->id,
                    'user_id' => $this->user->id,
                    'affiliate_website_id' => $this->user->application->affiliate_website_id ?? null,
                ]);
            }
        }

        Mail::to($this->user->email)->locale($locale)->send(new NotifyWebinarOnRegister($webinars, $first_name, $host, $locale));

        $request->session()->flash('success', trans('content.webinar_registered_successfully'));

        return redirect()->back();
    }

    public function cancelWebinarJoin(Request $request)
    {
        $user_data = json_decode($request->user_data);

        WebinarUser::query()->where('user_id', $user_data->id)->where('webinar_id', $request->webinar_id)->first()->delete();

        return redirect()->back();
    }

    public function webinarDetails(Request $request, $id, $rate = null)
    {
        $webinar = Webinar::query()->where('status', '1')->where('id', $id)->with(['webinarRegulationEntities'])->withCount('webinarUsers')->get();
        $webinar = Webinar::getTranslatedContent($webinar, session('locale'))->first();

        $webinarRegulationEntities = $webinar->webinarRegulationEntities?->pluck('entity_id')->toArray() ?? [];

        $user = $this->user;

        abort_if(!in_array($this->user->application->affiliateWebsite->regulation_entity_id, $webinarRegulationEntities), 403);

        $registered_user = $user->webinarUsers->where('webinar_id', $id)->first();

        $disabled = null;
        if ($registered_user && $registered_user->rate) {
            $rate = $registered_user->rate;
            $disabled = 'disabled';
        } else {
            $rate = $request->get('rate');
        }

        return view('templates.crm.members.user-webinar-details', compact('webinar', 'request', 'disabled', 'registered_user', 'rate'));
    }

    public function webinarFeedback(Request $request, $id)
    {
        $request->validate(
            ['rate' => 'required'],
        );

        $user_webinar = WebinarUser::query()->where('webinar_id', $id)->where('user_id', auth()->user()?->id)->first();
        $user_webinar->rate = $request->rate;
        $user_webinar->feedback_text = $request->feedback_text;
        $user_webinar->save();

        $request->session()->flash('success', trans('content.rated_successfully'));

        return redirect(route('webinar-details', $id));
    }
}
