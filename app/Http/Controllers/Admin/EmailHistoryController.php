<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\CacheHelper;
use App\Http\Controllers\Controller;
use App\Models\Application;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class EmailHistoryController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function show(Request $request, $applicationId)
    {
        $application = Application::with([
            'mainUser:id,users.application_id,email',
        ])->findOrFail($applicationId);

        abort_if(!Application::isMyApplication($applicationId), 401);

        $fromDate = ($request->date('from_date') ?? today()->subYears(10)->startOfYear())->format('Y-m-d');
        $toDate = ($request->date('to_date') ?? today())->format('Y-m-d');

        $email = $application?->mainUser?->email;

        if (!$email) {
            return back()->with('fail', 'Email not found');
        }

        try {
            $response = resolve(CacheHelper::class)->remember(
                key: "email_history_for_$email",
                callback: function () use ($email) {
                    $data = array_filter([
                        'recipient' => $email,
                        'start_date' => today()->subYears(10)->startOfYear()->format('Y-m-d'),
                        'end_date' => today()->addDay()->format('Y-m-d'),
                    ]);

                    $response = Http::baseUrl(config('services.smtp2go.base_url'))
                        ->acceptJson()
                        ->when(is_local_env(), function ($v) {
                            return $v->withoutVerifying();
                        })
                        ->asJson()
                        ->withHeader('X-Smtp2go-Api-Key', config('services.smtp2go.api_key'))
                        ->post('/archive/search', $data);

                    if ($response->failed()) {
                        return;
                    }

                    if ($response->collect('data')->isEmpty()) {
                        return;
                    }

                    return $response->json();
                },
                ttl: now()->addDay()
            );

            if (blank($response)) {
                return back()->with('fail', 'Emails not found');
            }

            $emails = collect(data_get($response, 'data.emails', []))
                ->when($request->filled('from_date'), function ($collection) use ($fromDate) {
                    return $collection->filter(function ($item) use ($fromDate) {
                        return Carbon::parse($item['sent'])->gte(Carbon::parse($fromDate));
                    });
                })->when($request->filled('to_date'), function ($collection) use ($toDate) {
                    return $collection->filter(function ($item) use ($toDate) {
                        return Carbon::parse($item['sent'])->lte(Carbon::parse($toDate));
                    });
                })
                ->when($request->filled('subject'), function ($collection) use ($request) {
                    return $collection->filter(function ($item) use ($request) {
                        return Str::contains($item['subject'], $request->subject);
                    });
                })->when($request->filled('from'), function ($collection) use ($request) {
                    return $collection->filter(function ($item) use ($request) {
                        return $item['envelope_from'] == $request->from || $item['sender'] == $request->from;
                    });
                })->when($request->filled('has_attachments'), function ($collection) use ($request) {
                    return $collection->filter(function ($item) use ($request) {
                        return $request->has_attachments ? !blank($item['attachments']) : null;
                    });
                });
        } catch (Exception $e) {
            $emails = [];
        }

        return view(
            'templates.crm.admin.email_history.show',
            compact(
                'applicationId',
                'request',
                'emails',
                'fromDate',
                'toDate',
            )
        );
    }

    public function showEmailContent(string $emailId)
    {
        $response = resolve(CacheHelper::class)->remember(
            key: 'email_content_'.$emailId,
            callback: function () use ($emailId) {
                $response = Http::baseUrl(config('services.smtp2go.base_url'))
                    ->acceptJson()
                    ->when(is_local_env(), function ($v) {
                        return $v->withoutVerifying();
                    })
                    ->asJson()
                    ->withHeader('X-Smtp2go-Api-Key', config('services.smtp2go.api_key'))
                    ->post('archive/email', [
                        'email_id' => $emailId,
                    ]);

                if ($response->failed()) {
                    return;
                }

                if ($response->collect('data')->isEmpty()) {
                    return;
                }

                return $response->json();
            },
            ttl: now()->addMonth()
        );

        if (blank($response)) {
            return back()->with('fail', 'Email content not found');
        }

        if (data_get($response, 'data.url') === 'TOO_BIG') {
            $emailContent = null;
        } else {
            $content = file_get_contents(data_get($response, 'data.url'));

            $emailContent = str($content)
                ->whenContains(['<table', '<p'], function (Stringable $str) {
                    if ($str->contains('<table')) {
                        return $str->between('<table', '</table>')
                            ->start('<table')->finish('</table>')->toString();
                    }

                    $matches = $str->matchAll('/<p[^>]*>(.*?)<\/p>/s');
                    $value = '';

                    foreach ($matches as $match) {
                        $value .= '<p>'.nl2br(trim($match)).'</p>';
                    }

                    return $value;
                }, function ($str) {
                    return '';
                });

            $emailContent = quoted_printable_decode($emailContent);
        }

        $attachments = collect(data_get($response, 'data.attachments', []));

        $emailDetails = [
            'from' => data_get($response, 'data.sender'),
            'subject' => data_get($response, 'data.subject'),
            'date' => Carbon::parse(data_get($response, 'data.sent'))->format('Y-m-d H:i:s'),
            'to' => data_get($response, 'data.to'),
        ];

        return view('templates.crm.admin.email_history.show-email-content', compact('emailContent', 'attachments', 'emailDetails'));
    }

    public function clearCacheForList($applicationId)
    {
        $application = Application::with([
            'mainUser:id,users.application_id,email',
        ])->findOrFail($applicationId);

        $email = $application?->mainUser?->email;

        if (!$email) {
            return back()->with('fail', 'Email not found');
        }

        resolve(CacheHelper::class)->forget("email_history_for_$email");

        return to_route('emails-history.show', $applicationId);
    }
}
