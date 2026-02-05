<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class AnalysisController extends Controller
{
    public function index()
    {
        $startDate = '2025-02-04';
        $endDate = '2026-02-04';

        // $period = Order::betweenDate($startDate,$endDate)
        //     ->groupBy('id')
        //     ->selectRaw('
        //         id,
        //         sum(subtotal) as total,
        //         customer_name,
        //         status,
        //         created_at
        //     ')
        //     ->orderBy('created_at')
        //     ->paginate(50);

        // dd($period);
        // $subQuery = Order::betweenDate($startDate,$endDate)
        //     ->where('status',true)
        //     ->groupBy('id')
        //     ->selectRaw('
        //         id,
        //         sum(subtotal) as totalPerPurchase,
        //         DATE_FORMAT(created_at,"%Y%m%d") as date
        //     ');

        // $data = DB::table($subQuery)
        //     ->groupBy('date')
        //     ->selectRaw('date,sum(totalPerPurchase) as total')
        //     ->get();

        // dd($data);

        //RFM分析
        // $rfmPrms = [
        //     // recency（最新購入日）
        //     'r' => ['score5' => 14, 'score4' => 28, 'score3' => 60, 'score2' => 90],
        //     // frequency（類型購入回数）
        //     'f' => ['score5' => 7, 'score4' => 5, 'score3' => 3, 'score2' => 2],
        //     // 'f' => ['score5' => 5, 'score4' => 4, 'score3' => 3, 'score2' => 2],
        //     // monetary（累計購入金額）
        //     'm' => ['score5' => 300000, 'score4' => 200000, 'score3' => 100000, 'score2' => 30000],
        //     // 'm' => ['score5' => 100000, 'score4' => 50000, 'score3' => 30000, 'score2' => 10000],
        // ];
        // // 1.購買ID毎にまとめる
        // $subQuery = Order::betweenDate($startDate, $endDate)
        //     ->groupBy('id')
        //     ->selectRaw(
        //         '
        //         id,
        //         customer_id,
        //         customer_name,
        //         SUM(subtotal) as totalPerPurchase,
        //         created_at'
        //     );

        // // 2.RFMに必要な情報を取得
        // $subQuery = DB::table($subQuery)
        //     ->groupBy('customer_id')
        //     ->selectRaw('
        //         customer_id,
        //         customer_name,
        //         MAX(created_at) as recentDate,
        //         DATEDIFF(now(),MAX(created_at)) as recency,
        //         COUNT(customer_id) as frequency,
        //         SUM(totalPerPurchase) as monetary
        //     ');

        // // 4. 会員ごとのRFMランクを計算
        // $subQuery = DB::table($subQuery)
        //     ->selectRaw("
        //         customer_id,
        //         customer_name,
        //         recentDate,
        //         recency,
        //         frequency,
        //         monetary,
        //         case
        //             when recency < {$rfmPrms['r']['score5']} then 5
        //             when recency < {$rfmPrms['r']['score4']} then 4
        //             when recency < {$rfmPrms['r']['score3']} then 3
        //             when recency < {$rfmPrms['r']['score2']} then 2
        //             else 1
        //         end as r,
        //         case
        //             when {$rfmPrms['f']['score5']} <= frequency then 5
        //             when {$rfmPrms['f']['score4']} <= frequency then 4
        //             when {$rfmPrms['f']['score3']} <= frequency then 3
        //             when {$rfmPrms['f']['score2']} <= frequency then 2
        //             else 1
        //         end as f,
        //         case
        //             when {$rfmPrms['m']['score5']} <= monetary then 5
        //             when {$rfmPrms['m']['score4']} <= monetary then 4
        //             when {$rfmPrms['m']['score3']} <= monetary then 3
        //             when {$rfmPrms['m']['score2']} <= monetary then 2
        //             else 1
        //         end as m
        //     ");

        // // 5.ランクごとの数を計算する
        // $rCount = Db::table($subQuery)
        //     ->groupBy('r')
        //     ->selectRaw('r,count(r)')
        //     ->orderBy('r','desc')
        //     ->get();
        // $fCount = Db::table($subQuery)
        //     ->groupBy('f')
        //     ->selectRaw('f,count(f)')
        //     ->orderBy('f','desc')
        //     ->get();
        // $mCount = Db::table($subQuery)
        //     ->groupBy('m')
        //     ->selectRaw('m,count(m)')
        //     ->orderBy('m','desc')
        //     ->get();

        // // $total = DB::table($subQuery)->count();
        // // dd($total,$rCount,$fCount,$mCount);

        // // 6.RとFで2次元で表示してみる
        // $data = DB::table($subQuery)
        //     ->groupBy('r')
        //     ->selectRaw('
        //         concat("r_",r) as rRank,
        //         count(case when f = 5 then 1 end) as f_5,
        //         count( case when f = 4 then 1 end ) as f_4,
        //         count( case when f = 3 then 1 end ) as f_3,
        //         count( case when f = 2 then 1 end ) as f_2,
        //         count( case when f = 1 then 1 end) as f_1
        //     ')
        //     ->orderBy('rRank','desc')
        //     ->get();


        return Inertia::render('Analysis');
    }
}
