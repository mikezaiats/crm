<?php

namespace App\Helpers;

use Exception;
use App\Models\DynamicEmailKey;
use App\Models\DynamicEmailLog;
use App\Enums\DynamicEmailStatus;
use App\Models\DynamicEmailContent;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class DynamicMailHelper
{
    private static $locale;

    public function __construct()
    {
        $this->locale = 'en';
    }

    private static function getDynamicBanner($template, $source, $lang = 'en')
    {
        $bannerExist = $template && $template->banner_id;
        $bannerPath = $bannerExist ? asset('/storage/dynamic-email-templates/' . $template->banner_id) : '';
        $text_align = text_align();
        $direction = direction();
        $logo = asset('storage/uploads/' . trans_config('site_dark_logo', $source ?? '', $lang ?? 'en'));
        $email_disclosure = trans_config('email_disclosure', $source ?? '', $lang ?? 'en');
        $regards = __('emails.kind_regards');
        $ingot_brokers_team = __('emails.ingot_brokers_team');
        $html = "
        <table cellspacing='0' cellpadding='0' style='padding:2%; border: 1px solid #eef0ef; background: #eef0ef; border-spacing: 0;' width='100%'>
    <tr>
        <td>
            <table cellspacing='0' cellpadding='0' bgcolor='#ffffff' width='100%'
                style='max-width: 900px; margin: 0 auto; border-spacing: 0;' width='100%'>
                <tr>
                    <td width='100%'
                        style='text-align:center; direction: $direction; padding: 2.5%;'>
                        <img style='max-width: 100px;'  src='$logo' />
                        :TRACK_TOKEN:
                    </td>
                </tr>";
        if (isset($source) && $source && $bannerExist) {
            $html .= "<tr>
                        <td width='100%' style='width:100%'>
                            <img width='100%' src='$bannerPath' />
                        </td>
                    </tr>";
        }

        $html .= "</table>
        </td>
    </tr>
    <tr>
        <td>
            <table cellspacing='0' cellpadding='0' bgcolor='#ffffff' width='100%'
                style='max-width: 900px; margin: 0 auto; border-spacing: 0;' width='100%'>
                <tr>
                    <td width='100%'
                        style='text-align:$text_align; direction: $direction; padding: 2.5%;'>
                        :CONTENT:
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td>
            <table cellspacing='0' cellpadding='0' width='100%'
                style='max-width: 900px; margin: 0 auto; border-spacing: 0; text-align: justify; color: #7a7a7a;'>
                <tr>
                    <td width='100%'
                        style='text-align:$text_align; direction: $direction;'>
                        <p style='font-size: 12px; font-family: calibri; line-height: 1.8em; padding: 10px 0px;'>
                            $email_disclosure</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
        ";

        return $html;
    }

    private static function fixUrlScheme($url)
    {
        // Check if URL already starts with http:// or https://
        if (!preg_match('/^http(s)?:\/\//', $url)) {
            // Determine the correct scheme based on environment
            $scheme = is_local_env() ? 'http://' : 'https://';
            // Prepend the determined scheme to the URL
            $url = $scheme . $url;
        }

        return $url;
    }

    public static function getDynamicEmail($key, $source, $replacements, $track_token = null)
    {
        $keyObj = DynamicEmailKey::query()->where('key', $key)?->first();
        if (!$keyObj) {
            return [null, null];
        }

        $mailContent = DynamicEmailContent::query()
            ->translated()
            ->with([
                'template' => function ($query) use ($source) {
                    $query->translated();
                }
            ])
            ->where('mail_key_id', $keyObj->id)?->first();

        if (!$mailContent) {
            return [null, null];
        }

        $bannerHtml = self::getDynamicBanner($mailContent->template, $source, locale());

        $emailHtml = str_replace(':CONTENT:', $mailContent->content, $bannerHtml);

        //replace track token holder
        $track_url = self::fixUrlScheme($source) . '/en' . DynamicEmailLog::$trackUrlPrefix . $track_token;
        $trackElement = $track_token ? "<img src='$track_url' width='1' height='1' alt='' />" : '';
        $emailHtml = str_replace(':TRACK_TOKEN:', $trackElement, $emailHtml);

        //replace dynamic values in email
        $emailHtml = preg_replace_callback('/\{[^\}]+\}/', function ($matches) use ($replacements) {
            return $replacements[$matches[0]] ?? $matches[0];
        }, $emailHtml);

        $subject = preg_replace_callback('/\{[^\}]+\}/', function ($matches) use ($replacements) {
            return $replacements[$matches[0]] ?? $matches[0];
        }, $mailContent->subject);

        return [$emailHtml, $subject];
    }

    public static function getDynamicTestEmail($content, $template, $source)
    {
        $bannerHtml = self::getDynamicBanner($template, $source, locale());
        $emailHtml = str_replace(':CONTENT:', $content, $bannerHtml);
        $emailHtml = str_replace(':TRACK_TOKEN:', '', $emailHtml);

        return $emailHtml;
    }

    public static function sendDynamicEmail($key, $replacements, $destinations, $source = null)
    {
        $status = null;
        $subject = null;
        $content = null;
        $attachments = null;
        $error = null;

        do {
            $track_token = Str::random(40);
        } while (DynamicEmailLog::where('track_token', $track_token)->exists());

        try {
            $mailable = new \App\Mail\DynamicMailable($key, $replacements, $source, $track_token);
            $subject = $mailable->subject;
            $content = $mailable->render();
            $attachments = $mailable->attachments;
            Mail::to($destinations)->send($mailable);
            $status = DynamicEmailStatus::Delivered->value;
        } catch (Exception $e) {
            $status = DynamicEmailStatus::Failed->value;
            $error = $e->getMessage();
        } finally {
            $attachments = json_encode($attachments) ?? null;
            DynamicEmailLog::createLog($key, $destinations, $subject, $content, $attachments, $track_token, $status, $error);
        }
    }
}
