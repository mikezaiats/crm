<?php

namespace App\Libraries\PaymentsApi\Blockchain\Stats;

class Stats
{
    public $blockchain;

    public function __construct($blockchain)
    {
        $this->blockchain = $blockchain;
    }

    public function get()
    {
        return new StatsResponse($this->blockchain->get('stats', ['format' => 'json']));
    }

    public function getChart($chart_type, $timespan = null, $rolling_average = null)
    {
        $params = ['format' => 'json'];
        if (!is_null($timespan)) {
            $params['timespan'] = $timespan;
        }

        if (!is_null($rolling_average)) {
            $params['rollingAverage'] = $rolling_average;
        }

        return new ChartResponse($this->blockchain->get('charts/'.$chart_type, $params));
    }

    public function getPools($timespan = 4)
    {
        $params = [
            'format' => 'json',
            'timespan' => $timespan.'days',
        ];

        return $this->blockchain->get('pools', $params);
    }
}
