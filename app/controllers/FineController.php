<?php
/**
 * Fine Controller - View and pay fines
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Fine.php';

class FineController extends Controller
{
    private Fine $fineModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        $this->fineModel = new Fine();
    }

    public function index(): void
    {
        $search = $this->input('search', '');
        $status = $this->input('status', '');
        $page   = max(1, (int) $this->input('page', 1));
        $perPage = (int) ($this->config['ITEMS_PER_PAGE'] ?? 10);

        $memberId = null;
        if (Auth::role() === 'member') {
            $memberId = (int) (Auth::user()['member_id'] ?? 0);
        }

        $total = $this->fineModel->countAll($search, $status, $memberId);
        $pagination = new Pagination($total, $perPage, $page);
        $fines = $this->fineModel->getAll($search, $status, $memberId, $perPage, $pagination->offset);

        $baseUrl = rtrim($this->config['BASE_URL'], '/') . '/fine?search=' . urlencode($search) . '&status=' . urlencode($status);

        $this->view('fines/index', [
            'fines'           => $fines,
            'search'          => $search,
            'status'          => $status,
            'pagination'      => $pagination,
            'paginationLinks' => $pagination->links($baseUrl),
            'canManage'       => Auth::hasRole(['admin', 'librarian']),
            'fineRate'        => $this->config['FINE_RATE'] ?? 5,
        ]);
    }

    public function pay(int $id): void
    {
        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('fine');
            return;
        }

        $fine = $this->fineModel->findById($id);
        if (!$fine) {
            Flash::error('Fine not found.');
            $this->redirect('fine');
            return;
        }

        // Members can only pay their own fines
        if (Auth::role() === 'member') {
            $memberId = (int) (Auth::user()['member_id'] ?? 0);
            if ((int) $fine['member_id'] !== $memberId) {
                Flash::error('You can only pay your own fines.');
                $this->redirect('fine');
                return;
            }
        }

        $result = $this->fineModel->pay($id);
        Flash::set($result['success'] ? 'success' : 'error', $result['message']);
        $this->redirect('fine');
    }
}
