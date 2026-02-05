<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AnalysisService{
    public static function perDay($subQuery){
        // dd(self::queryAndData($subQuery));
        return self::queryAndData($subQuery);
    }
    public static function perMonth($subQuery){
        // dd(self::queryAndData($subQuery));
        return self::queryAndData($subQuery,'perMonth');
    }
    public static function perYear($subQuery){
        // dd(self::queryAndData($subQuery));
        return self::queryAndData($subQuery,'perYear');
    }

    // データとラベルを出す関数
    private static function queryAndData($subQuery,$date = 'perDay'){
        // 年か月か日を設定
        $separator = '%Y%m%d';
        if($date === 'perMonth'){
            $separator = '%Y%m';
        }else if($date === 'perYear'){
            $separator = '%Y';
        }

        $query = $subQuery->where('status', true)->groupBy('id')
            ->selectRaw("
                    SUM(subtotal) AS totalPerPurchase,
                    DATE_FORMAT(created_at,'{$separator}') AS date
                ")
            ->groupBy('date');

        $data = DB::table($query)
            ->groupBy('date')
            ->selectRaw('date,sum(totalPerPurchase) as total')
            ->orderBy('date')
            ->get();

        $labels = $data->pluck('date');
        $totals = $data->pluck('total');

        return [$data, $labels, $totals];
    }
}
?>
