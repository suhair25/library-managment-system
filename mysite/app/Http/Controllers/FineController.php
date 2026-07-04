<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FineController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');
        $perPage = config('library.items_per_page', 10);
        $canManage = Auth::user()->hasRole(['admin', 'librarian']);

        $memberId = Auth::user()->role === 'member'
            ? (int) (Auth::user()->member_id ?? 0)
            : null;

        $fines = Fine::filteredQuery($search, $status, $memberId)
            ->paginate($perPage)
            ->withQueryString();

        return view('fines.index', [
            'fines' => $fines,
            'search' => $search,
            'status' => $status,
            'canManage' => $canManage,
            'fineRate' => config('library.fine_rate', 5),
        ]);
    }

    public function pay(Fine $fine): RedirectResponse
    {
        if (Auth::user()->role === 'member') {
            $memberId = (int) (Auth::user()->member_id ?? 0);
            if ((int) $fine->member_id !== $memberId) {
                return redirect()->route('fine.index')
                    ->with('error', 'You can only pay your own fines.');
            }
        }

        $result = $fine->payFine();

        return redirect()->route('fine.index')->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
