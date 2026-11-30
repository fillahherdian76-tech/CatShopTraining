<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::query()
            ->with('category')
            ->latest()
            ->get();

        return view('transaction.transaction', compact('transactions'));
    }

    public function cetak(): Response
    {
        $transactions = Transaction::query()
            ->with('category')
            ->latest()
            ->get();

        return Pdf::loadView('transaction.transaction-cetak', compact('transactions'))
            ->download('laporan-transaksi.pdf');
    }
}
