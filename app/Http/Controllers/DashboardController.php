<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from') ?? now()->startOfMonth()->toDateString();
        $to = $request->query('to') ?? now()->toDateString();

        $income = DB::table('transactions')->whereBetween('occurred_at', [$from, $to])
                   ->where('direction','INFLOW')->sum('amount');

        $expenses = DB::table('transactions')->whereBetween('occurred_at', [$from, $to])
                   ->where('direction','OUTFLOW')->sum('amount');

        $ar_outstanding = DB::table('invoices as i')
             ->leftJoin(DB::raw('(SELECT invoice_id, SUM(amount) paid FROM invoice_payments GROUP BY invoice_id) p'), 'p.invoice_id', '=', 'i.id')
             ->select(DB::raw('SUM(i.total - COALESCE(p.paid,0)) as bal'))
             ->value('bal');

        $ap_outstanding = DB::table('bills as b')
             ->leftJoin(DB::raw('(SELECT bill_id, SUM(amount) paid FROM bill_payments GROUP BY bill_id) p'), 'p.bill_id', '=', 'b.id')
             ->select(DB::raw('SUM(b.total - COALESCE(p.paid,0)) as bal'))
             ->value('bal');

        $pending_receivables = DB::table('invoices')->whereIn('status',['UNPAID','PARTIAL','OVERDUE'])
                                  ->orderBy('due_date')->limit(10)->get();

        return view('dashboard', compact('from','to','income','expenses','ar_outstanding','ap_outstanding','pending_receivables'));
    }
}
