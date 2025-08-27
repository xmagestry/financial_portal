<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ARController extends Controller
{
    public function index(Request $request)
    {
        $invoices = DB::table('invoices')->orderBy('issue_date','desc')->limit(100)->get();
        return view('ar/invoices_list', compact('invoices'));
    }

    public function create() { return view('ar/invoice_form'); }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'invoice_no' => 'required|unique:invoices',
            'issue_date' => 'required|date',
            'due_date' => 'required|date',
            'total' => 'required|numeric|min:0'
        ]);

        DB::table('invoices')->insert([
            'id' => (string) \Str::uuid(),
            'client_id' => $request->client_id,
            'invoice_no' => $request->invoice_no,
            'issue_date' => $request->issue_date,
            'due_date' => $request->due_date,
            'status' => 'UNPAID',
            'subtotal' => $request->total,
            'tax' => 0,
            'total' => $request->total,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/ar/invoices')->with('ok','Invoice created');
    }

    public function show($id)
    {
        $invoice = DB::table('invoices')->where('id',$id)->first();
        $payments = DB::table('invoice_payments')->where('invoice_id',$id)->orderBy('payment_date','desc')->get();
        $paid = $payments->sum('amount');
        $balance = ($invoice->total ?? 0) - $paid;
        return view('ar/invoice_show', compact('invoice','payments','paid','balance'));
    }

    public function addPayment(Request $request, $id)
    {
        $request->validate([ 'amount' => 'required|numeric|min:0.01', 'payment_date' => 'required|date' ]);
        DB::table('invoice_payments')->insert([
            'id' => (string) \Str::uuid(),
            'invoice_id' => $id,
            'payment_date' => $request->payment_date,
            'amount' => $request->amount,
            'created_at' => now()
        ]);

        // simple status update
        $inv = DB::table('invoices')->where('id',$id)->first();
        $paid = DB::table('invoice_payments')->where('invoice_id',$id)->sum('amount');
        $status = $paid >= $inv->total ? 'PAID' : ($paid > 0 ? 'PARTIAL' : 'UNPAID');
        DB::table('invoices')->where('id',$id)->update(['status'=>$status, 'updated_at'=>now()]);

        // ledger entry
        DB::table('transactions')->updateOrInsert(
            ['source_type'=>'INVOICE_PAYMENT','source_id'=>$id],
            ['transaction_id'=> (string) \Str::uuid(), 'direction'=>'INFLOW','amount'=>$paid, 'occurred_at'=>$request->payment_date, 'created_at'=>now()]
        );

        return back()->with('ok','Payment added');
    }
}
