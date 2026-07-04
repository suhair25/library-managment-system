<?php
/**
 * Report Controller - Various library reports
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Borrowing.php';
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/Fine.php';

class ReportController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        Auth::requireRole(['admin', 'librarian']);
    }

    /**
     * Reports index / menu
     */
    public function index(): void
    {
        $this->view('reports/index');
    }

    /**
     * Most borrowed books report
     */
    public function mostBorrowed(): void
    {
        $borrowingModel = new Borrowing();
        $data = $borrowingModel->getMostBorrowed(20);

        $this->view('reports/most_borrowed', [
            'reportTitle' => 'Most Borrowed Books Report',
            'data'        => $data,
        ]);
    }

    /**
     * Overdue books report
     */
    public function overdue(): void
    {
        $borrowingModel = new Borrowing();
        $data = $borrowingModel->getOverdueBooks();

        $this->view('reports/overdue', [
            'reportTitle' => 'Overdue Books Report',
            'data'        => $data,
            'fineRate'    => $this->config['FINE_RATE'] ?? 5,
        ]);
    }

    /**
     * Monthly borrowing activity report
     */
    public function monthly(): void
    {
        $borrowingModel = new Borrowing();
        $data = $borrowingModel->getMonthlyActivity(12);

        $this->view('reports/monthly', [
            'reportTitle' => 'Monthly Borrowing Activity Report',
            'data'        => $data,
        ]);
    }

    /**
     * Inventory status report
     */
    public function inventory(): void
    {
        $bookModel = new Book();
        $books = $bookModel->getAll('', '', 500, 0);

        $this->view('reports/inventory', [
            'reportTitle' => 'Inventory Status Report',
            'books'       => $books,
        ]);
    }

    /**
     * Outstanding fines report
     */
    public function outstandingFines(): void
    {
        $fineModel = new Fine();
        $data = $fineModel->getOutstandingReport();

        $this->view('reports/outstanding_fines', [
            'reportTitle' => 'Outstanding Fines Report',
            'data'        => $data,
        ]);
    }
}
