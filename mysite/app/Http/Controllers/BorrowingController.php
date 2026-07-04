<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = config('library.items_per_page', 10);

        $borrowings = Borrowing::getActiveBorrowingsQuery()
            ->paginate($perPage)
            ->withQueryString();

        return view('borrowings.index', [
            'borrowings' => $borrowings,
            'reservations' => Borrowing::getReservations(),
        ]);
    }

    public function issue(): View
    {
        return view('borrowings.issue', [
            'members' => Member::getActiveMembersList(),
            'books' => Book::getAvailableBooks(),
        ]);
    }

    public function storeIssue(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'integer', 'exists:members,id'],
            'book_id' => ['required', 'integer', 'exists:books,id'],
        ]);

        $result = Borrowing::issueBook((int) $data['member_id'], (int) $data['book_id']);

        return redirect()->route('borrowing.issue')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function returnPage(): View
    {
        return view('borrowings.return', [
            'borrowings' => Borrowing::getActiveBorrowingsQuery()->limit(100)->get(),
        ]);
    }

    public function storeReturn(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'borrowing_id' => ['required', 'integer', 'exists:borrowings,id'],
        ]);

        $result = Borrowing::returnBook((int) $data['borrowing_id']);

        return redirect()->route('borrowing.returnPage')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function reserve(): View
    {
        $user = Auth::user();
        $isStaff = $user->hasRole(['admin', 'librarian']);

        $unavailableBooks = Book::query()
            ->search('')
            ->where('available_copies', 0)
            ->orderBy('title')
            ->limit(100)
            ->get();

        return view('borrowings.reserve', [
            'members' => $isStaff ? Member::getActiveMembersList() : collect(),
            'books' => $unavailableBooks,
            'defaultMemberId' => $user->member_id,
            'isStaff' => $isStaff,
        ]);
    }

    public function storeReserve(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->hasRole(['admin', 'librarian'])) {
            $data = $request->validate([
                'member_id' => ['required', 'integer', 'exists:members,id'],
                'book_id' => ['required', 'integer', 'exists:books,id'],
            ]);
            $memberId = (int) $data['member_id'];
            $bookId = (int) $data['book_id'];
        } else {
            $data = $request->validate([
                'book_id' => ['required', 'integer', 'exists:books,id'],
            ]);
            $memberId = (int) ($user->member_id ?? 0);
            $bookId = (int) $data['book_id'];
        }

        if (! $memberId) {
            return redirect()->route('borrowing.reserve')->with('error', 'Member not specified.');
        }

        $result = Borrowing::reserveBook($memberId, $bookId);

        return redirect()->route('borrowing.reserve')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
