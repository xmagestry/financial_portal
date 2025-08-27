<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class APController extends Controller
{
    public function index()
    {
        $bills = DB::table('bills')->orderBy('bill_date','desc')->limit(100)->get();
        return view('ap/bills_list', compact('bills'));
    }

    public function create() { return view('ap/bill_form'); }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required',
            'bill_no' => 'required|unique:bills',
            'bill_date' => 'required|date',
            'due_date' => 'required|date',
            'total' => 'required|numeric|min:0'
        ]);

        DB::table('bills')->insert([
            'id' => (string) \Str::uuid(),
            'vendor_id' => $request->vendor_id,
            'bill_no' => $request->bill_no,
            'bill_date' => $request->bill_date,
            'due_date' => $request->due_date,
            'status' => 'UNPAID',
            'subtotal' => $request->total,
            'tax' => 0,
            'total' => $request->total,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/ap/bills')->with('ok','Bill created');
    }

    public function show($id)
    {
        $bill = DB::table('bills')->where('id',$id)->first();
        $payments = DB::table('bill_payments')->where('bill_id',$id)->orderBy('payment_date','desc')->get();
        $paid = $payments->sum('amount');
        $balance = ($bill->total ?? 0) - $paid;
        return view('ap/bill_show', compact('bill','payments','paid','balance'));
    }

    public function addPayment(Request $request, $id)
    {
        $request->validate([ 'amount' => 'required|numeric|min:0.01', 'payment_date' => 'required|date' ]);
        DB::table('bill_payments')->insert([
            'id' => (string) \Str::uuid(),
            'bill_id' => $id,
            'payment_date' => $request->payment_date,
            'amount' => $request->amount,
            'created_at' => now()
        ]);

        $b = DB::table('bills')->where('id',$id)->first();
        $paid = DB::table('bill_payments')->where('bill_id',$id)->sum('amount');
        $status = $paid >= $b->total ? 'PAID' : ($paid > 0 ? 'PARTIAL' : 'UNPAID');
        DB::table('bills')->where('id',$id)->update(['status'=>$status, 'updated_at'=>now()]);

        DB::table('transactions')->updateOrInsert(
            ['source_type'=>'BILL_PAYMENT','source_id'=>$id],
            ['transaction_id'=> (string) \Str::uuid(), 'direction'=>'OUTFLOW','amount'=>$paid, 'occurred_at'=>$request->payment_date, 'created_at'=>now()]
        );

        return back()->with('ok','Payment recorded');
    }
}
