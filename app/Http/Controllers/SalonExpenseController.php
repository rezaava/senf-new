<?php

namespace App\Http\Controllers;

use App\Models\SalonExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalonExpenseController extends Controller
{
    private function currentOrgan()
    {
        $user = Auth::user();

        abort_unless($user->hasRole('manager'), 403);

        $organ = $user->organSelected;

        abort_unless($organ, 403, 'سالن معتبری انتخاب نشده است.');

        return $organ;
    }

    public function index()
    {
        $organ = $this->currentOrgan();

        $expenses = SalonExpense::where('organ_id', $organ->id)
            ->latest('expense_date')
            ->latest('id')
            ->paginate(20);

        $totalExpenses = SalonExpense::where('organ_id', $organ->id)
            ->sum('amount');

        return view('dashboard.expenses.index', compact(
            'expenses',
            'totalExpenses',
            'organ'
        ));
    }

    public function store(Request $request)
    {
        $organ = $this->currentOrgan();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
            'expense_date' => ['required', 'date'],
        ], [
            'title.required' => 'نام هزینه را وارد کنید.',
            'amount.required' => 'مبلغ هزینه را وارد کنید.',
            'amount.integer' => 'مبلغ باید عددی باشد.',
            'amount.min' => 'مبلغ باید بیشتر از صفر باشد.',
            'expense_date.required' => 'تاریخ هزینه را وارد کنید.',
            'expense_date.date' => 'تاریخ واردشده معتبر نیست.',
        ]);

        SalonExpense::create([
            'organ_id' => $organ->id,
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
        ]);

        return back()->with('success', 'هزینه با موفقیت ثبت شد.');
    }

    public function destroy($id)
    {
        $organ = $this->currentOrgan();

        $expense = SalonExpense::where('organ_id', $organ->id)
            ->findOrFail($id);

        $expense->delete();

        return back()->with('success', 'هزینه با موفقیت حذف شد.');
    }
}