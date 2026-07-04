<?php
/**
 * Borrowing Controller - Issue, return, reserve
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Borrowing.php';
require_once dirname(__DIR__) . '/models/Book.php';
require_once dirname(__DIR__) . '/models/Member.php';

class BorrowingController extends Controller
{
    private Borrowing $borrowingModel;
    private Book $bookModel;
    private Member $memberModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        $this->borrowingModel = new Borrowing();
        $this->bookModel = new Book();
        $this->memberModel = new Member();
    }

    /**
     * List active borrowings and reservations
     */
    public function index(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $page = max(1, (int) $this->input('page', 1));
        $perPage = (int) ($this->config['ITEMS_PER_PAGE'] ?? 10);

        $total = $this->borrowingModel->countActiveBorrowings();
        $pagination = new Pagination($total, $perPage, $page);
        $borrowings = $this->borrowingModel->getActiveBorrowings($perPage, $pagination->offset);
        $reservations = $this->borrowingModel->getReservations();

        $baseUrl = rtrim($this->config['BASE_URL'], '/') . '/borrowing';

        $this->view('borrowings/index', [
            'borrowings'      => $borrowings,
            'reservations'    => $reservations,
            'pagination'      => $pagination,
            'paginationLinks' => $pagination->links($baseUrl),
        ]);
    }

    /**
     * Issue book form
     */
    public function issue(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $members = $this->memberModel->getActiveMembers();
        $books = $this->bookModel->getAvailable();

        $this->view('borrowings/issue', [
            'members' => $members,
            'books'   => $books,
        ]);
    }

    /**
     * Process book issue
     */
    public function storeIssue(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('borrowing/issue');
            return;
        }

        $memberId = (int) $this->input('member_id');
        $bookId   = (int) $this->input('book_id');

        $result = $this->borrowingModel->issueBook($memberId, $bookId);
        Flash::set($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('borrowing/issue');
    }

    /**
     * Return book page
     */
    public function returnPage(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $borrowings = $this->borrowingModel->getActiveBorrowings(100, 0);
        $this->view('borrowings/return', ['borrowings' => $borrowings]);
    }

    /**
     * Process book return
     */
    public function storeReturn(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('borrowing/returnPage');
            return;
        }

        $borrowingId = (int) $this->input('borrowing_id');
        $result = $this->borrowingModel->returnBook($borrowingId);
        Flash::set($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('borrowing/returnPage');
    }

    /**
     * Reserve book form
     */
    public function reserve(): void
    {
        $user = Auth::user();
        $memberId = null;

        if (Auth::hasRole(['admin', 'librarian'])) {
            $members = $this->memberModel->getActiveMembers();
        } else {
            $memberId = $user['member_id'];
            $members = [];
        }

        // Books with no available copies
        $allBooks = $this->bookModel->getAll('', '', 100, 0);
        $unavailableBooks = array_filter($allBooks, fn($b) => (int) $b['available_copies'] === 0);

        $this->view('borrowings/reserve', [
            'members'           => $members ?? [],
            'books'             => $unavailableBooks,
            'defaultMemberId'   => $memberId,
            'isStaff'           => Auth::hasRole(['admin', 'librarian']),
        ]);
    }

    /**
     * Process reservation
     */
    public function storeReserve(): void
    {
        Auth::requireLogin();

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('borrowing/reserve');
            return;
        }

        $user = Auth::user();
        if (Auth::hasRole(['admin', 'librarian'])) {
            $memberId = (int) $this->input('member_id');
        } else {
            $memberId = (int) ($user['member_id'] ?? 0);
        }

        $bookId = (int) $this->input('book_id');

        if (!$memberId) {
            Flash::error('Member not specified.');
            $this->redirect('borrowing/reserve');
            return;
        }

        $result = $this->borrowingModel->reserveBook($memberId, $bookId);
        Flash::set($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('borrowing/reserve');
    }
}
