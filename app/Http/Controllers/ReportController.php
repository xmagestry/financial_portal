<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function incomeStatement(Request $request)
    {
        $from = $request->query('from') ?? now()->startOfMonth()->toDateString();
        $to = $request->query('to') ?? now()->toDateString();
        $income = DB::table('transactions')->whereBetween('occurred_at',[$from,$to])->where('direction','INFLOW')->sum('amount');
        $expense = DB::table('transactions')->whereBetween('occurred_at',[$from,$to])->where('direction','OUTFLOW')->sum('amount');
        $net = $income - $expense;
        return view('reports/income_statement', compact('from','to','income','expense','net'));
    }

    public function cashflow(Request $request)
    {
        $from = $request->query('from') ?? now()->startOfMonth()->toDateString();
        $to = $request->query('to') ?? now()->toDateString();
        $rows = DB::select("
            select occurred_at as date,
                   sum(case when direction='INFLOW' then amount else 0 end) as inflow,
                   sum(case when direction='OUTFLOW' then amount else 0 end) as outflow
            from transactions
            where occurred_at between ? and ?
            group by occurred_at
            order by occurred_at
        ", [$from,$to]);
        return view('reports/cashflow', ['rows'=>$rows, 'from'=>$from, 'to'=>$to]);
    }
}
