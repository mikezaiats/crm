<?php

namespace App\Jobs;

use App\Libraries\Manaf\ErrorCodes;
use App\Models\ErrorLog;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;
use App\Traits\TracksJobMemory;

class ManafIntegrationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $tries = 3;

    public $timeout = 120;

    public $backoff = [60, 120, 180];

    public function __construct(
        protected $class,
        protected $object,
        protected $method,
        protected $determine_by_method = false
    ) {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();
        try {
            $manaf_class = new $this->class();

            if ($this->object instanceof Model) {
                $this->object->refresh();
            }

            $params = $this->method == 'delete'
                ? $this->object->id
                : $manaf_class->getParametersFromObject($this->object, $this->determine_by_method ? $this->method : null);

            if (!empty($params)) {
                $response = $manaf_class->{Str::camel($this->method)}($params);
                if (array_key_exists('success', $response)
                    && array_key_exists('code', $response)
                    && !in_array($response['code'], [0, 15, 9, 10])) {
                    $errorLog = ErrorLog::query()->create([
                        'user_id' => request()->user()->id ?? null,
                        'application_id' => request()->user()->application_id ?? null,
                        'table_name' => 'Manaf',
                        'error' => ErrorCodes::getMessage($response['code']).' ( class: '.$this->class.' => method: '.$this->method.' )',
                        'debug' => json_encode([
                            'response' => $response,
                            'params' => $params,
                        ], JSON_UNESCAPED_UNICODE),
                        'request' => request() ? json_encode(request()->all()) : null,
                        'ip_address' => ip_address(),
                    ]);

                    $this->fail(
                        new Exception('Manaf Integration Error Log ID: ' . $errorLog->id)
                    );
                }
            }
        } finally {
            $this->stopMemoryTracking();
        }
    }
}
