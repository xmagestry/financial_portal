<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = DB::table('budgets')->orderBy('period_start','desc')->get();
        return view('budgets/list', compact('budgets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'period_start'=>'required|date',
            'period_end'=>'required|date',
        ]);
        DB::table('budgets')->insert([
            'id'=>(string) \Str::uuid(),
            'name'=>$request->name,
            'period_start'=>$request->period_start,
            'period_end'=>$request->period_end,
            'created_at'=>now()
        ]);
        return back()->with('ok','Budget created');
    }
}
