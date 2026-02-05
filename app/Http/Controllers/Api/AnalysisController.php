<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\AnalysisService;
use App\Services\DecileService;
use App\Services\RFMService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    public function index(Request $request)
    {
        $subQuery = Order::betweenDate($request->startDate, $request->endDate);

        if($request->type === 'rfm'){
            // list($data,$totals,$eachCount) = RFMService::rfm($subQuery,$request->rfmPrms);
            [$data,$totals,$eachCount] = RFMService::rfm($subQuery,$request->rfmPrms);
            return response()->json([
                'data' => $data,
                'eachCount' => $eachCount,
                'totals' => $totals,
                'type' => $request->type,
            ], Response::HTTP_OK);
        }

        if ($request->type === 'perDay') {
            // list($data, $labels, $totals) = AnalysisService::perDay($subQuery);
            [$data, $labels, $totals] = AnalysisService::perDay($subQuery);
        } elseif ($request->type === 'perMonth') {
            [$data, $labels, $totals] = AnalysisService::perMOnth($subQuery);
        } elseif ($request->type === 'perYear') {
            [$data, $labels, $totals] = AnalysisService::perYear($subQuery);
        } elseif ($request->type === 'decile') {
            [$data, $labels, $totals] = DecileService::decile($subQuery);
        }

        return response()->json([
            'data' => $data,
            'labels' => $labels,
            'totals' => $totals,
            'type' => $request->type,
        ], Response::HTTP_OK);
    }
}
