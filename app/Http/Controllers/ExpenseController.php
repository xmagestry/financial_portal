<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $q = DB::table('expenses')->orderBy('spend_date','desc')->limit(200);
        if ($request->query('vendor_id')) $q->where('vendor_id',$request->query('vendor_id'));
        if ($request->query('category_id')) $q->where('category_id',$request->query('category_id'));
        $expenses = $q->get();
        return view('expenses/list', compact('expenses'));
    }

    public function create() { return view('expenses/form'); }

    public function store(Request $request)
    {
        $request->validate([
            'spend_date'=>'required|date',
            'amount'=>'required|numeric|min:0.01',
        ]);
        DB::table('expenses')->insert([
            'id' => (string) \Str::uuid(),
            'vendor_id' => $request->vendor_id,
            'category_id' => $request->category_id,
            'spend_date' => $request->spend_date,
            'amount' => $request->amount,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        DB::table('transactions')->insert([
            'transaction_id'=> (string) \Str::uuid(),
            'source_type'=>'EXPENSE',
            'source_id'=> (DB::getPdo()->lastInsertId() ?: (string) \Str::uuid()),
            'direction'=>'OUTFLOW',
            'amount'=>$request->amount,
            'occurred_at'=>$request->spend_date,
            'created_at'=>now()
        ]);
        return redirect('/expenses')->with('ok','Expense added');
    }
}
