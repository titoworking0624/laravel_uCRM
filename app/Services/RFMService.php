<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RFMService
{
    public static function rfm($subQuery,$rfmPrms){
        //     $rfmPrms = [
        //     // recency（最新購入日）
        //     'r' => ['score5' => 14, 'score4' => 28, 'score3' => 60, 'score2' => 90],
        //     // frequency（類型購入回数）
        //     'f' => ['score5' => 7, 'score4' => 5, 'score3' => 3, 'score2' => 2],
        //     // 'f' => ['score5' => 5, 'score4' => 4, 'score3' => 3, 'score2' => 2],
        //     // monetary（累計購入金額）
        //     'm' => ['score5' => 300000, 'score4' => 200000, 'score3' => 100000, 'score2' => 30000],
        //     // 'm' => ['score5' => 100000, 'score4' => 50000, 'score3' => 30000, 'score2' => 10000],
        // ];
        Log::debug("message",$rfmPrms);
        // 1.購買ID毎にまとめる
        $subQuery = $subQuery
            ->groupBy('id')
            ->selectRaw(
                '
                id,
                customer_id,
                customer_name,
                SUM(subtotal) as totalPerPurchase,
                created_at'
            );

        // 2.RFMに必要な情報を取得
        $subQuery = DB::table($subQuery)
            ->groupBy('customer_id')
            ->selectRaw('
                customer_id,
                customer_name,
                MAX(created_at) as recentDate,
                DATEDIFF(now(),MAX(created_at)) as recency,
                COUNT(customer_id) as frequency,
                SUM(totalPerPurchase) as monetary
            ');

        // 4. 会員ごとのRFMランクを計算
        $subQuery = DB::table($subQuery)
            ->selectRaw("
                customer_id,
                customer_name,
                recentDate,
                recency,
                frequency,
                monetary,
                case
                    when recency < {$rfmPrms['r']['score5']} then 5
                    when recency < {$rfmPrms['r']['score4']} then 4
                    when recency < {$rfmPrms['r']['score3']} then 3
                    when recency < {$rfmPrms['r']['score2']} then 2
                    else 1
                end as r,
                case
                    when {$rfmPrms['f']['score5']} <= frequency then 5
                    when {$rfmPrms['f']['score4']} <= frequency then 4
                    when {$rfmPrms['f']['score3']} <= frequency then 3
                    when {$rfmPrms['f']['score2']} <= frequency then 2
                    else 1
                end as f,
                case
                    when {$rfmPrms['m']['score5']} <= monetary then 5
                    when {$rfmPrms['m']['score4']} <= monetary then 4
                    when {$rfmPrms['m']['score3']} <= monetary then 3
                    when {$rfmPrms['m']['score2']} <= monetary then 2
                    else 1
                end as m
            ");

        // 5.ランクごとの数を計算する
        $rCount = DB::table($subQuery,'sub')
            ->rightJoin('ranks','ranks.rank','=','sub.r')
            ->groupBy('ranks.rank')
            ->selectRaw('ranks.rank as r,count(r) as cnt')
            ->orderBy('r','desc')
            ->pluck('cnt');
        $fCount = DB::table($subQuery,'sub')
            ->rightJoin('ranks', 'ranks.rank', '=', 'f')
            ->groupBy('ranks.rank')
            ->selectRaw('ranks.rank as f,count(f) as cnt')
            ->orderBy('f','desc')
            // ->get();
            ->pluck('cnt');
        $mCount = DB::table($subQuery,'sub')
            ->rightJoin('ranks', 'ranks.rank', '=', 'm')
            // ->groupBy('m')
            ->groupBy('ranks.rank')
            // ->selectRaw('m,count(m)')
            ->selectRaw('ranks.rank as m,count(m) as cnt')
            ->orderBy('m','desc')
            // ->get();
            ->pluck('cnt');

        $totals = DB::table($subQuery)->count();
        // dd($totals,$rCount,$fCount,$mCount);
        $eachCount = [];
        $rank = 5;

        for($i = 0;$i < 5;$i++){
            array_push($eachCount,[
                'rank' => $rank,
                'r' => $rCount[$i],
                'f' => $fCount[$i],
                'm' => $mCount[$i],
            ]);
            $rank--;
        }

        // 6.RとFで2次元で表示してみる
        $data = DB::table($subQuery)
            ->groupBy('r')
            ->selectRaw('
                concat("r_",r) as rRank,
                count(case when f = 5 then 1 end) as f_5,
                count( case when f = 4 then 1 end ) as f_4,
                count( case when f = 3 then 1 end ) as f_3,
                count( case when f = 2 then 1 end ) as f_2,
                count( case when f = 1 then 1 end) as f_1
            ')
            ->orderBy('rRank','desc')
            ->get();

        return [$data,$totals,$eachCount];
    }
}
