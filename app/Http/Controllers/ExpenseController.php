<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Expense;


class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->expenses();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('month')) {              // format: 2026-11
            [$y, $m] = explode('-', $request->month);
            $query->whereYear('spent_on', $y)->whereMonth('spent_on', $m);
        }

        return Inertia::render('Expenses/Index', [
            'expenses' => (clone $query)->latest('spent_on')->get(),
            'total'    => (clone $query)->sum('amount'),
            'filters'  => $request->only('category', 'month'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0.01',
        'category' => 'required|string|max:50',
        'spent_on' => 'required|date',

        ]);

        $request->user()->expenses()->create($data);

        return redirect()->route('expenses.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);

        $expense->update($request->validate([
           'title'    => 'required|string|max:255',
            'amount'   => 'required|numeric|min:0.01',
            'category' => 'required|string|max:50',
            'spent_on' => 'required|date',

        ]));

        return redirect()->route('expenses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Expense $expense)
    {
        abort_unless($expense->user_id === $request->user()->id, 403);
        $expense->delete();
        return redirect()->route('expenses.index');
    }
}
