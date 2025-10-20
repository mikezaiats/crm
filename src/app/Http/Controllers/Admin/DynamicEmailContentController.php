<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Jobs\MailingJob;
use App\Helpers\DynamicMailHelper;
use Illuminate\Http\Request;
use Illuminate\Mail\Mailable;
use App\Models\DynamicEmailKey;
use App\Models\AffiliateWebsite;
use App\Models\DynamicEmailContent;
use App\Http\Controllers\Controller;
use App\Models\DynamicEmailTemplate;
use Illuminate\Validation\Rule;

class DynamicEmailContentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $contents = DynamicEmailContent::query();

        if ($request->has('subject')) {
            $contents->subject($request->get('subject'));
        }

        $contents = $contents->with([
            'mailKey',
            'template',
        ])->latest('id')->paginate();

        return view('templates.crm.admin.dynamic_email_content.index', compact('contents', 'request'));
    }

    public function create()
    {
        $mailKeys = DynamicEmailKey::query()->whereNotIn('id', function ($query) {
            $query->select('mail_key_id')->from('dynamic_email_contents');
        })->get();

        $mailTemplates = DynamicEmailTemplate::query()->active()->get();

        return view('templates.crm.admin.dynamic_email_content.create', compact('mailKeys', 'mailTemplates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'template_id' => ['required', 'integer', Rule::exists(DynamicEmailTemplate::class, 'id')->withoutTrashed()],
            'mail_key_id' => [
                'required',
                'integer',
                Rule::exists(DynamicEmailKey::class, 'id')->withoutTrashed(),
                Rule::unique('dynamic_email_contents', 'mail_key_id')->where(function ($query) use ($request) {
                    return $query->where('mail_key_id', $request->get('mail_key_id'))->whereNull('deleted_at');
                })
            ],
            'content' => 'required|string',
            'mjml' => 'nullable|string',
            'subject' => 'required|string|max:50000',
        ]);

        $obj = DynamicEmailContent::query()->create([
            'template_id' => $request->get('template_id'),
            'mail_key_id' => $request->get('mail_key_id'),
            'content' => $request->get('content'),
            'subject' => $request->get('subject'),
            'mjml' => $request->get('mjml'),
        ]);

        return redirect(route(
            'dynamic-email-contents.edit',
            $obj->id,
        ))->with('success', trans('content.created_successfully'));
    }

    public function update(Request $request, $id)
    {
        $content = DynamicEmailContent::findOrFail($id);

        $rules = [
            'content' => 'required|string',
            'mjml' => 'nullable|string',
            'subject' => 'required|string|max:50000',
        ];

        if ($request->get('locale') == config('app.default_locale')) {
            $rules['template_id'] = 'required|integer|exists:dynamic_email_templates,id,deleted_at,NULL';
        }

        $this->validate(request(), $rules);

        if ($request->has('template_id')) {
            $content->template_id = $request->get('template_id');
        }

        if ($request->has('subject')) {
            $content->subject = $request->get('subject');
        }

        $content->content = $request->get('content');
        $content->mjml = $request->get('mjml');
        $content->locale = $request->get('locale');

        $content->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('dynamic-email-contents.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-dynamic_email_contents')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $content = DynamicEmailContent::findOrFail($id);

        $mailTemplates = DynamicEmailTemplate::query()->active()->get();

        $content->translationObject($locale);
        $obj = new DynamicEmailContent();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.dynamic_email_content.edit', compact('content', 'translatable_fields', 'readonly', 'mailTemplates'));
    }

    public function destroy($id)
    {
        $content = DynamicEmailContent::findOrFail($id);
        $content->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function mailKeyTags($id)
    {
        $mailKey = DynamicEmailKey::query()->find($id);
        if (!$mailKey) {
            return response()->json(['message' => 'Mail Key not found'], 404);
        }

        $tags = $mailKey->tags;

        return response()->json($tags);
    }

    public function sendTestEmail()
    {
        $rules = [
            'content' => 'required|string',
            'subject' => 'nullable|string|max:50000',
            'template_id' => 'required|string|max:50000',
        ];

        $this->validate(request(), $rules);

        $content = request()->get('content');
        $subject = request()->get('subject') ?? 'Test Email';
        $userEmail = auth()->user()?->email;
        $templateObject = DynamicEmailTemplate::query()->find(request()->get('template_id'));

        if (!$userEmail) {
            return [
                'message' => 'User not found',
                'flash' => 'danger',
            ];
        }

        try {
            $fakerWord = \Faker\Factory::create()->word;
            $source = auth()->user()->application->affiliateWebsite->name ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();
            $content = DynamicMailHelper::getDynamicTestEmail($content, $templateObject, $source);
            $content = preg_replace_callback('/\{(.+?)\}/', function ($matches) use ($fakerWord) {
                return $fakerWord;
            }, $content);

            $convertedSubject = preg_replace_callback('/\{(.+?)\}/', function ($matches) use ($fakerWord) {
                return $fakerWord;
            }, $subject);

            dispatch(new MailingJob($userEmail, (new Mailable())->subject('Test ' . $convertedSubject)->html($content)))
                ->onQueue(config('queue.connections.database.queue_notify'));

            return [
                'message' => 'Test email sent successfully',
                'flash' => 'success',
            ];
        } catch (Exception $e) {
            return [
                'message' => 'Something went wrong',
                'flash' => 'danger',
            ];
        }
    }

    public function preview(Request $request, $id)
    {
        $emailContent = DynamicEmailContent::query()->translated()->findOrFail($id);
        $source = auth()->user()->application->affiliateWebsite->name ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();
        $content = $request->get('content', $emailContent->content);
        $content = DynamicMailHelper::getDynamicTestEmail($content, $emailContent->template, $source);

        return view('templates.crm.admin.dynamic_email_content.preview', compact('content'));
    }
}
