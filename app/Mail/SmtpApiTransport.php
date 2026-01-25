<?php

namespace App\Mail;

use Exception;
use App\Models\AffiliateWebsite;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\Part\DataPart;
use Illuminate\Http\Client\PendingRequest;
use Symfony\Component\Mime\MessageConverter;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use App\Repositories\Interfaces\AffiliateWebsiteConfigRepositoryInterface;
use Throwable;

class SmtpApiTransport extends AbstractTransport
{
    public function __construct(protected PendingRequest $client)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        // Determine the default source
        $defaultSource = app()->runningInConsole()
            ? AffiliateWebsite::getDefaultAffiliateWebsiteName()
            : host_name();

        $source = $email->getHeaders()->getHeaderBody('x-metadata-source') ?? $defaultSource;

        // Fetch configuration based on the source
        $config = $this->getConfigBySource($source);

        if (empty($config)) {
            return;
        }

        try {
            $payload = [
                'custom_headers' => [
                    [
                        'header' => 'Reply-To',
                        'value' => "{$config['mail_from_name']} <{$config['mail_from_address']}>"
                    ]
                ],
                'api_key' => config('services.smtp2go.api_key'),
                'to' => collect($email->getTo())->map(fn (Address $address) => $address->getName() ? "{$address->getName()} <{$address->getAddress()}>" : $address->getAddress())->all(),
                'cc' => collect($email->getCc())->map(fn (Address $address) => $address->getName() ? "{$address->getName()} <{$address->getAddress()}>" : $address->getAddress())->all(),
                'bcc' => collect($email->getBcc())->map(fn (Address $address) => $address->getName() ? "{$address->getName()} <{$address->getAddress()}>" : $address->getAddress())->all(),
                'sender' => "{$config['mail_from_name']} <{$config['mail_from_address']}>",
                'subject' => $email->getSubject() . (is_local_env() ? ' | Test Dev' : ''),
                'html_body' => $email->getHtmlBody() ? mb_convert_encoding($email->getHtmlBody(), 'UTF-8') : null,
                'text_body' => 'Auto email from INGOT Brokers',
                'attachments' => collect($email->getAttachments())->map(fn (DataPart $attachment) => [
                    'filename' => $attachment->getFilename(),
                    'fileblob' => base64_encode($attachment->getBody()),
                    'mimetype' => $attachment->getMediaType(),
                ])->all(),
            ];

            $payload = array_filter($payload, fn ($value) => !is_null($value));

            // Make API request
            $response = $this->client
                ->when(is_local_env(), function ($http) {
                    return $http->withoutVerifying()->withOptions(['verify' => false]);
                })
                ->timeout(60)
                ->baseUrl(config('services.smtp2go.base_url'))
                ->post('/email/send', $payload);

            if ($response->failed()) {
                report_error([
                    'request' => json_encode([
                        'default_source' => $defaultSource,
                        'subject' => $email->getSubject() ?? null,
                    ]),
                    'table_name' => 'Portal SmtpApiTransport > failed',
                    'error' => json_encode($response->json() ?? null),
                    'application_id' => auth()?->user()?->application_id ?? null,
                    'user_id' => auth()?->id() ?? null,
                    'ip_address' => ip_address(),
                ]);

                throw new Exception('SMTP2GO API request failed.');
            }
        } catch (Throwable $e) {
            report_error([
                'request' => json_encode([
                    'default_source' => $defaultSource,
                    'subject' => $email->getSubject() ?? null,
                ]),
                'table_name' => 'Portal SmtpApiTransport > Exception',
                'error' => json_encode($e->getMessage()),
                'application_id' => auth()?->user()?->application_id ?? null,
                'user_id' => auth()?->id() ?? null,
                'ip_address' => ip_address(),
            ]);

            throw $e;
        }
    }

    public function __toString(): string
    {
        return 'smtp_api';
    }

    private function getConfigBySource($source): array
    {
        return resolve(AffiliateWebsiteConfigRepositoryInterface::class)->getConfigForWebsite($source);
    }
}
