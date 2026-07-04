<?php
/**
 * Member Controller - Registration, renewal, suspend
 */

require_once dirname(__DIR__) . '/core/Controller.php';
require_once dirname(__DIR__) . '/models/Member.php';

class MemberController extends Controller
{
    private Member $memberModel;

    public function __construct()
    {
        parent::__construct();
        Auth::requireLogin();
        $this->memberModel = new Member();
    }

    public function index(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $search = $this->input('search', '');
        $status = $this->input('status', '');
        $page   = max(1, (int) $this->input('page', 1));
        $perPage = (int) ($this->config['ITEMS_PER_PAGE'] ?? 10);

        $total = $this->memberModel->countAll($search, $status);
        $pagination = new Pagination($total, $perPage, $page);
        $members = $this->memberModel->getAll($search, $status, $perPage, $pagination->offset);

        $baseUrl = rtrim($this->config['BASE_URL'], '/') . '/member?search=' . urlencode($search) . '&status=' . urlencode($status);

        $this->view('members/index', [
            'members'         => $members,
            'search'          => $search,
            'status'          => $status,
            'pagination'      => $pagination,
            'paginationLinks' => $pagination->links($baseUrl),
        ]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin', 'librarian']);
        $this->view('members/create', ['member' => null]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('member/create');
            return;
        }

        $data = [
            'full_name'          => $this->input('full_name'),
            'email'              => $this->input('email'),
            'phone'              => $this->input('phone'),
            'address'            => $this->input('address'),
            'membership_start'   => $this->input('membership_start', date('Y-m-d')),
            'membership_expiry'  => $this->input('membership_expiry', date('Y-m-d', strtotime('+1 year'))),
            'status'             => 'active',
        ];

        $validator = new Validation();
        $validator->required($data, ['full_name', 'email'])
                  ->email($data['email']);

        if ($validator->fails()) {
            Flash::error($validator->firstError());
            $this->redirect('member/create');
            return;
        }

        $memberId = $this->memberModel->create($data);
        $member = $this->memberModel->findById($memberId);

        Flash::success('Member registered successfully. Member ID: ' . $member['member_code']);
        $this->redirect('member');
    }

    public function edit(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        $member = $this->memberModel->findById($id);
        if (!$member) {
            Flash::error('Member not found.');
            $this->redirect('member');
            return;
        }

        $history = $this->memberModel->getBorrowingHistory($id);
        $this->view('members/edit', ['member' => $member, 'history' => $history]);
    }

    public function update(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('member/edit/' . $id);
            return;
        }

        $member = $this->memberModel->findById($id);
        if (!$member) {
            Flash::error('Member not found.');
            $this->redirect('member');
            return;
        }

        $data = [
            'full_name'          => $this->input('full_name'),
            'email'              => $this->input('email'),
            'phone'              => $this->input('phone'),
            'address'            => $this->input('address'),
            'membership_start'   => $this->input('membership_start'),
            'membership_expiry'  => $this->input('membership_expiry'),
            'status'             => $this->input('status'),
        ];

        $validator = new Validation();
        $validator->required($data, ['full_name', 'email'])
                  ->email($data['email']);

        if ($validator->fails()) {
            Flash::error($validator->firstError());
            $this->redirect('member/edit/' . $id);
            return;
        }

        $this->memberModel->update($id, $data);
        Flash::success('Member updated successfully.');
        $this->redirect('member/edit/' . $id);
    }

    public function renew(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('member');
            return;
        }

        if ($this->memberModel->renew($id)) {
            Flash::success('Membership renewed successfully for 1 year.');
        } else {
            Flash::error('Failed to renew membership.');
        }
        $this->redirect('member/edit/' . $id);
    }

    public function suspend(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('member');
            return;
        }

        $this->memberModel->suspend($id);
        Flash::success('Member suspended successfully.');
        $this->redirect('member/edit/' . $id);
    }

    public function activate(int $id): void
    {
        Auth::requireRole(['admin', 'librarian']);

        if (!$this->verifyCsrf()) {
            Flash::error('Invalid security token.');
            $this->redirect('member');
            return;
        }

        $this->memberModel->activate($id);
        Flash::success('Member activated successfully.');
        $this->redirect('member/edit/' . $id);
    }

    /**
     * Member's own borrowing history
     */
    public function history(): void
    {
        $user = Auth::user();
        if (!$user['member_id']) {
            Flash::error('No member profile linked to your account.');
            $this->redirect('dashboard');
            return;
        }

        $member = $this->memberModel->findById((int) $user['member_id']);
        $history = $this->memberModel->getBorrowingHistory((int) $user['member_id']);

        $this->view('members/history', ['member' => $member, 'history' => $history]);
    }
}
