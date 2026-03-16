<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public function portfolio($slug)
    {
        $portfolio = Portfolio::query()->where('slug', $slug)->firstOrFail();

        return view('templates.site.portfolio', compact('portfolio'));
    }

    public function vcard(Portfolio $portfolio)
    {
        $info = $portfolio->contact_info ?? [];

        $name = trim((string) $portfolio->name);
        $title = trim((string) ($portfolio->title ?? ''));
        $location = trim((string) ($portfolio->location ?? ''));
        $phone = trim((string) ($info['phone'] ?? ''));
        $email = trim((string) ($info['email'] ?? ''));
        $linkedin = trim((string) ($info['linkedin'] ?? ''));
        $whatsapp = trim((string) ($info['whatsapp'] ?? ''));

        $escape = function (?string $value): string {
            $value = (string) $value;
            $value = str_replace('\\', '\\\\', $value);
            $value = str_replace(';', "\;", $value);
            $value = str_replace(',', "\,", $value);
            $value = preg_replace("/\r\n|\r|\n/", '\\n', $value);

            return $value;
        };

        $normalizePhone = function (string $value): string {
            $value = preg_replace('/(?!^\+)[^\d]/', '', $value);

            return $value ?? '';
        };

        $normalizeUrl = function (string $url): string {
            $url = trim($url);
            if ($url === '') {
                return '';
            }
            if (!preg_match('~^https?://~i', $url)) {
                $url = 'https://' . ltrim($url, '/');
            }

            return $url;
        };

        $normalizeWhatsappUrl = function (string $value) use ($normalizePhone, $normalizeUrl): string {
            $value = trim($value);
            if ($value === '') {
                return '';
            }

            if (preg_match('~^https?://~i', $value) || Str::startsWith($value, ['wa.me', 'api.whatsapp.com'])) {
                return $normalizeUrl($value);
            }

            $p = $normalizePhone($value);
            if ($p === '') {
                return '';
            }

            $p = ltrim($p, '+');

            return "https://wa.me/{$p}";
        };

        $lines = [];
        $lines[] = 'BEGIN:VCARD';
        $lines[] = 'VERSION:3.0';

        // N: Last;First;Middle;Prefix;Suffix
        // If you don't have split name parts, put everything in First slot.
        $lines[] = 'N:;' . $escape($name) . ';;;';
        $lines[] = 'FN:' . $escape($name);

        if ($title !== '') {
            $lines[] = 'TITLE:' . $escape($title);
        }

        if ($location !== '') {
            // ADR: PO Box;Extended;Street;Locality;Region;PostalCode;Country
            $lines[] = 'ADR;TYPE=HOME:;;' . $escape($location) . ';;;;';
        }

        if ($phone !== '') {
            $tel = $normalizePhone($phone);
            if ($tel !== '') {
                // TYPE values that are widely compatible: CELL, VOICE
                $lines[] = 'TEL;TYPE=CELL,VOICE:' . $escape($tel);
            }
        }

        if ($email !== '') {
            $lines[] = 'EMAIL;TYPE=INTERNET:' . $escape($email);
        }

        $item = 1;

        if ($linkedin !== '') {
            $url = $normalizeUrl($linkedin);
            $lines[] = "item{$item}.URL:" . $escape($url);
            $lines[] = "item{$item}.X-ABLabel:LinkedIn"; // iOS label
            $item++;
        }

        if ($whatsapp !== '') {
            $url = $normalizeWhatsappUrl($whatsapp);
            if ($url !== '') {
                $lines[] = "item{$item}.URL:" . $escape($url);
                $lines[] = "item{$item}.X-ABLabel:WhatsApp";
                $item++;
            }
        }

        $lines[] = 'END:VCARD';

        // CRLF line endings required by spec (helps iOS)
        $vcf = implode("\r\n", $lines) . "\r\n";

        // Safe filename
        $base = $name !== '' ? $name : 'contact';
        $filename = Str::slug($base, '_') . '.vcf';

        return response($vcf, 200, [
            // Many clients accept text/vcard; also consider text/x-vcard
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => strlen($vcf),
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function sharepointRedirect(): \Illuminate\Contracts\View\View
    {
        return view('templates.site.sharepoint-redirect');
    }
}
