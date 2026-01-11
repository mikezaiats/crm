<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use ReflectionClass;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Comment;
use App\Enums\OrderEnum;
use App\Models\ErrorLog;
use App\Enums\TicketEnum;
use App\Models\Complaint;
use App\Models\Transaction;
use App\Enums\ComplaintEnum;
use Illuminate\Http\Request;
use App\Mail\NewCommentAdded;
use App\Enums\TransactionEnum;
use App\Models\PartnershipLead;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Providers\AppServiceProvider;

class CommentController extends Controller
{
    public function index(Request $request)
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'model_id' => 'required|numeric',
            'model_type' => 'required|string|max:191',
            'internal_comment' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpeg,bmp,png,pdf|max:8192',
            'action_type' => 'string|max:191',
        ]);

        $model_type = $request->get('model_type');
        $model_id = $request->get('model_id');
        $comment['comment'] = $request->get('internal_comment');
        $comment['model_id'] = $model_id;
        $comment['model_type'] = $model_type;
        $comment['admin_user_id'] = auth()->user()?->id;
        $comment['action_type'] = $request->get('action_type') ?? Comment::ACTION_TYPE_COMMENT;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $file_name = file_upload('/storage/comments', $file);
            $comment['attachment'] = $file_name;
        }

        $auth_user = auth()->user();

        $new_comment = Comment::query()->create($comment);
        if ($new_comment?->wasRecentlyCreated) {
            try {
                $notify = $receivers = [];
                $leadSource = null;

                // send email to departments when comment added into Order/Ticket/Transaction
                if (in_array($model_type, [
                    'App\Models\Order',
                    'App\Models\Transaction',
                    'App\Models\Ticket',
                    'App\Models\Complaint',
                    'App\Models\PartnershipLead'
                ]) && $model = $model_type::query()->where('id', $model_id)->first()) {
                    if ($model instanceof Ticket || $model instanceof Complaint || $model instanceof PartnershipLead) {
                        $entity = $model->user->application?->affiliate_website_id;
                        $leadSource = $model->user->application?->getLeadSource();
                    } else {
                        $entity = $model->application?->affiliate_website_id;
                        $leadSource = $model->application?->getLeadSource();
                    }

                    if ($model instanceof Order) {
                        $workflow = OrderEnum::getWorkflow();
                        $notify = $workflow[$entity][$model->orderType->key];
                    } elseif ($model instanceof Transaction) {
                        $workflow = TransactionEnum::getWorkflow();
                        $notify = $workflow[$entity][$model->transactionType->name];
                    } elseif ($model instanceof Ticket) {
                        $workflow = TicketEnum::getWorkflow();
                        $notify = $workflow[$entity];
                    } elseif ($model instanceof Complaint) {
                        $workflow = ComplaintEnum::getWorkflow();
                        $notify = $workflow[$entity];
                    }
                }

                if ($notify && isset($notify['notification']) && !empty($notify['notification'])) {
                    // get the department workflow
                    $receivers += Role::query()
                        ->whereIn('name', $notify['notification'])
                        ->where(function ($s) use ($entity) {
                            $s->whereJsonContains('website_ids', (string) $entity)
                                ->orWhereJsonContains('website_ids', ['all']);
                        })
                        ->distinct()
                        ->whereNotNull('department_email')
                        ->pluck('department_email')
                        ->toArray();

                    // get the assignee ticket role email
                    if ($model?->role?->department_email) {
                        $receivers[] = $model?->role?->department_email;
                    }
                }

                // get the account manager
                $accountable_person = $new_comment->commentable?->getCommentAccountableManager();
                if ($accountable_person && $accountable_person->email && $accountable_person->application_id != $auth_user->application_id) {
                    $receivers[] = $accountable_person->email;
                }

                $receivers = array_unique($receivers);

                // remove auth email from the list
                $receivers = array_diff($receivers, [$auth_user->email]);

                if (count($receivers)) {
                    $source = null;
                    $referer_link = AppServiceProvider::getRefererUrl($request);
                    if ($referer_link) {
                        $source = http_host_name($leadSource) . parse_url($referer_link, PHP_URL_PATH);
                    }
                    $new_comment->comment_time = date('Y-m-d h:i A', strtotime($new_comment->created_at));
                    $new_comment->referer_link = $source;
                    $new_comment->source = $leadSource;
                    $new_comment->type = (new ReflectionClass($model_type))->getShortName();

                    Mail::to($receivers)->locale('en')->send(new NewCommentAdded($new_comment));
                }
            } catch (Exception $e) {
                ErrorLog::query()->create([
                    'user_id' => $auth_user->id ?? null,
                    'application_id' => $auth_user->application_id ?? null,
                    'table_name' => 'Comment',
                    'error' => $e->getMessage() ?? '-',
                    'ip_address' => ip_address(),
                    'request' => json_encode(request()->all()),
                ]);
            }
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-comment')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $comment = Comment::findOrFail($id);

        $referrer = AppServiceProvider::getRefererUrl(request());

        $is_approved_trans = false;

        if ($comment->commentable instanceof Transaction && $comment->commentable->status == Transaction::STATUS_APPROVED) {
            $is_approved_trans = true;
        }

        return view('templates.crm.admin.comment.edit', compact('comment', 'referrer', 'readonly', 'is_approved_trans'));
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        $this->validate($request, [
            'comment' => 'required|string|max:1000',
            'attachment' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:8192',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $file_name = file_upload('/storage/comments', $file);

            $comment->attachment = $file_name;
        }

        $comment->comment = $request->comment;
        $comment->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->to($request->referrer);
    }

    public function destroy(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);

        if (auth()->user()->id == $comment->admin_user_id || auth()->user()->isAdmin()) {
            $comment->delete();

            session()->flash('success', trans('content.deleted_successfully'));
        } else {
            session()->flash('fail', trans('content.request_failed'));
        }
    }

    public function showCommentHistory($id)
    {
        $comment = Comment::with('commentLog')->findOrFail($id);

        return view('templates.crm.admin.comment.history', compact('comment'));
    }
}
