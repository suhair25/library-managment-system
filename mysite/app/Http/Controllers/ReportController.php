<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index');
    }

    public function mostBorrowed(): View
    {
        return view('reports.most_borrowed', [
            'reportTitle' => 'Most Borrowed Books Report',
            'data' => Borrowing::getMostBorrowed(20),
        ]);
    }

    public function overdue(): View
    {
        return view('reports.overdue', [
            'reportTitle' => 'Overdue Books Report',
            'data' => Borrowing::getOverdueBooks(),
            'fineRate' => config('library.fine_rate', 5),
        ]);
    }

    public function monthly(): View
    {
        return view('reports.monthly', [
            'reportTitle' => 'Monthly Borrowing Activity Report',
            'data' => Borrowing::getMonthlyActivity(12),
        ]);
    }

    public function inventory(): View
    {
        return view('reports.inventory', [
            'reportTitle' => 'Inventory Status Report',
            'books' => Book::orderBy('title')->limit(500)->get(),
        ]);
    }

    public function outstandingFines(): View
    {
        return view('reports.outstanding_fines', [
            'reportTitle' => 'Outstanding Fines Report',
            'data' => Fine::getOutstandingReport(),
        ]);
    }
}
