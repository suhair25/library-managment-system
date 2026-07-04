<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Member;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'totalBooks' => Book::getTotalCopiesSum(),
            'activeMembers' => Member::countActive(),
            'borrowedToday' => Borrowing::countBorrowedToday(),
            'outstandingFines' => Fine::getOutstandingTotal(),
        ];

        $monthlyActivity = Borrowing::getMonthlyActivity(12);
        $mostBorrowed = Borrowing::getMostBorrowed(10);
        $inventory = Book::getInventoryStatus();
        $recentBorrowings = Borrowing::getRecent(5);
        $inventory['reserved'] = Borrowing::getReservations()->count();

        return view('dashboard.index', compact(
            'stats',
            'monthlyActivity',
            'mostBorrowed',
            'inventory',
            'recentBorrowings'
        ));
    }
}
