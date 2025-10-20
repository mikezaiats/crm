<?php

namespace App\Http\Controllers;

use App\Models\TrackEmail;
use App\Models\TrackEmailLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackEmailController extends Controller
{
    /**
     * Increase email open count/link click count
     *
     * @return \Illuminate\Http\Response
     */
    public function track(Request $request, $action, $param)
    {
        $return_url = $request->get('return_url');

        if (!$return_url) {
            return redirect(route('home'));
        }

        if (is_numeric($param)) {
            switch ($action) {
                case 'mail':
                    TrackEmail::query()->where('id', $param)->update(['open_count' => DB::raw('open_count+1')]);

                    break;
                case 'link':
                    if (TrackEmail::find($param)) {
                        TrackEmailLink::query()->updateOrCreate(['track_email_id' => $param, 'link' => $return_url], ['click_count' => DB::raw('click_count+1')]);
                    }

                    break;
            }
        }

        return redirect($return_url);
    }
}
