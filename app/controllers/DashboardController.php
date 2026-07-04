<?php
/**
 * Dashboard Controller - KPIs and charts data
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/Member.php';
require_once dirname(__DIR__) . '/models/Borrowing.php';
require_once dirname(__DIR__) . '/models/Fine.php';

class DashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
    }

    public function index(): void
    {
        $bookModel = new Book();
        $memberModel = new Member();
        $borrowingModel = new Borrowing();
        $fineModel = new Fine();

        $stats = [
            'totalBooks'      => $bookModel->getTotalCopies(),
            'activeMembers'   => $memberModel->countActive(),
            'borrowedToday'   => $borrowingModel->countBorrowedToday(),
            'outstandingFines'=> $fineModel->getOutstandingTotal(),
        ];

        $monthlyActivity = $borrowingModel->getMonthlyActivity(12);
        $mostBorrowed = $borrowingModel->getMostBorrowed(10);
        $inventory = $bookModel->getInventoryStatus();
        $recentBorrowings = $borrowingModel->getRecent(5);

        // Count reserved books
        $reservations = $borrowingModel->getReservations();
        $inventory['reserved'] = count($reservations);

        $this->view('dashboard/index', [
            'stats'           => $stats,
            'monthlyActivity' => $monthlyActivity,
            'mostBorrowed'    => $mostBorrowed,
            'inventory'       => $inventory,
            'recentBorrowings'=> $recentBorrowings,
        ]);
    }
}
