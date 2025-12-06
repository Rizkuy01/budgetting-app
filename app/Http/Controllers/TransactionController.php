<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use DateTime;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $transactions = Transaction::where('user_id', Auth::id())->with('category')->latest()->get();
    return view('transactions.index', compact('transactions'));
}

    public function create()
    {
        $categories = Category::where('user_id', Auth::id())->get();
        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:income,expense',
            'date' => 'required|date',
            'amount' => 'required|numeric',
        ]);

        $userId = Auth::id();

        // Jika PENGELUARAN: buat kategori baru otomatis
        if ($request->type === 'expense') {

            // Buat kategori baru jika kategori manual diisi
            $category = Category::create([
                'user_id' => $userId,
                'name' => $request->manual_category,
                'type' => 'expense'
            ]);

            $categoryId = $category->id;

        } else {
            // PEMASUKAN → gunakan category_id dari dropdown
            $categoryId = $request->category_id;
        }

        // Simpan transaksi
        Transaction::create([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'date' => $request->date,
            'amount' => $request->amount,
            'description' => $request->description,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function dashboard()
    {
        $userId = Auth::id();
        
        // Card Data
        $income = Transaction::whereHas('category', fn($q) => $q->where('type', 'income'))
        ->where('user_id', $userId)->sum('amount');

        $expense = Transaction::whereHas('category', fn($q) => $q->where('type', 'expense'))
            ->where('user_id', $userId)->sum('amount');

        $balance = $income - $expense;

        // ============================
        // DATA PIE CHART
        // ============================
        $allMonths = [];
        $incomeMonthly = [];

        for ($i = 1; $i <= 12; $i++) {
            
            $monthName = \DateTime::createFromFormat('!m', $i)->format('F');
            
            $inc = Transaction::whereMonth('date', $i)
            ->whereYear('date', date('Y'))
            ->whereHas('category', fn($q) => $q->where('type', 'income'))
            ->where('user_id', $userId)
            ->sum('amount');
            
            // Opsi C → Hilangkan bulan dengan pemasukan 0
            if ($inc > 0) {
                $allMonths[] = $monthName;
                $incomeMonthly[] = $inc;
            }
        }
        $recentTransactions = Transaction::where('user_id', $userId)
        ->with('category')
        ->latest()
        ->take(5)
        ->get();

        // DATA BAR CHART (INCOME VS EXPENSE PER BULAN)
        $incomeBar = [];
        $expenseBar = [];
        $monthLabels = [];

        for ($i = 1; $i <= 12; $i++) {
            $monthLabels[] = \DateTime::createFromFormat('!m', $i)->format('M');

            $incomeBar[] = Transaction::whereMonth('date', $i)
                ->whereYear('date', date('Y'))
                ->whereHas('category', fn($q) => $q->where('type', 'income'))
                ->where('user_id', $userId)
                ->sum('amount');

            $expenseBar[] = Transaction::whereMonth('date', $i)
                ->whereYear('date', date('Y'))
                ->whereHas('category', fn($q) => $q->where('type', 'expense'))
                ->where('user_id', $userId)
                ->sum('amount');
        }

        return view('dashboard', compact(
            'income', 'expense', 'balance',
            'allMonths', 'incomeMonthly', 'recentTransactions',
            'incomeBar', 'expenseBar', 'monthLabels'
        ));
    }
}
