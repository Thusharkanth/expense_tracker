<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    // Show all expenses
    public function index()
    {
        $expenses = Expense::all();

        return view('dashboard', [
            'expenses' => $expenses
        ]);
    }

    // Store new expense
    public function store(Request $request)
    {
        Expense::create([
            'title' => $request->title,
            'amount' => $request->amount,
            'category' => $request->category,
        ]);

        return redirect('/expenses');
    }
}