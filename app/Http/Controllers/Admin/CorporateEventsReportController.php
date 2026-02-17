<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CorporateEvent;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Position;
use Exception;

class CorporateEventsReportController extends Controller
{
    public function index()
    {
        $events = CorporateEvent::query()
            ->withAggregate('Instrument', 'name')
            ->withAggregate('productCategory', 'name')
            ->get();

        return view('templates.crm.admin.corporate_events_report.index', compact('events'));
    }

    public function show($id)
    {
        if (!empty($id) && is_numeric($id)) {
            $events = CorporateEvent::query()->with(['Instrument'])->findOrFail($id);
            if ($events) {
                $eventTitle = $events->instrument->name . ' - ' . $events->title;

                $symbol = $events->instrument->symbol ?? null;

                $results = $this->getSymbolPositions($symbol);

                return view('templates.crm.admin.corporate_events_report.details', compact('eventTitle', 'results', 'symbol'));
            }
        }

        return redirect()->route('corporate-events-report.index');
    }

    public function getSymbolPositions($symbol)
    {
        if (!$symbol) {
            return [];
        }

        // create a new collection
        $mt4 = $mt5 = [];

        try {
            $mt4 = MT4Trade::getAuthOpenPositionBySymbol($symbol)->toArray();
            $mt5 = MT5Position::getAuthOpenPositionBySymbol($symbol)->toArray();
        } catch (Exception $e) {
            report_error(['table_name' => 'mt_positions'], $e);
        }

        return collect(array_merge($mt4, $mt5));
    }
}
