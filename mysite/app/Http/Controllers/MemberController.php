<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');
        $perPage = config('library.items_per_page', 10);

        $members = Member::query()
            ->when($search !== '', function ($q) use ($search) {
                $term = '%'.$search.'%';
                $q->where(function ($query) use ($term) {
                    $query->where('full_name', 'like', $term)
                        ->orWhere('member_code', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('members.index', compact('members', 'search', 'status'));
    }

    public function create(): View
    {
        return view('members.form', ['member' => null, 'history' => collect()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'membership_start' => ['nullable', 'date'],
            'membership_expiry' => ['nullable', 'date'],
        ]);

        $member = Member::create([
            'member_code' => Member::generateMemberCode(),
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'membership_start' => $data['membership_start'] ?? now()->toDateString(),
            'membership_expiry' => $data['membership_expiry'] ?? now()->addYear()->toDateString(),
            'status' => 'active',
        ]);

        return redirect()->route('member.index')
            ->with('success', 'Member registered successfully. Member ID: '.$member->member_code);
    }

    public function edit(Member $member): View
    {
        return view('members.form', [
            'member' => $member,
            'history' => $member->getBorrowingHistory(),
        ]);
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'membership_start' => ['required', 'date'],
            'membership_expiry' => ['required', 'date'],
            'status' => ['required', 'in:active,suspended,expired'],
        ]);

        $member->update($data);

        return redirect()->route('member.edit', $member)->with('success', 'Member updated successfully.');
    }

    public function renew(Member $member): RedirectResponse
    {
        if ($member->renewMembership()) {
            return redirect()->route('member.edit', $member)
                ->with('success', 'Membership renewed successfully for 1 year.');
        }

        return redirect()->route('member.index')->with('error', 'Failed to renew membership.');
    }

    public function suspend(Member $member): RedirectResponse
    {
        $member->update(['status' => 'suspended']);

        return redirect()->route('member.edit', $member)->with('success', 'Member suspended successfully.');
    }

    public function activate(Member $member): RedirectResponse
    {
        $member->update(['status' => 'active']);

        return redirect()->route('member.edit', $member)->with('success', 'Member activated successfully.');
    }

    public function history(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->member_id) {
            return redirect()->route('dashboard')
                ->with('error', 'No member profile linked to your account.');
        }

        $member = Member::findOrFail($user->member_id);

        return view('members.history', [
            'member' => $member,
            'history' => $member->getBorrowingHistory(),
        ]);
    }
}
