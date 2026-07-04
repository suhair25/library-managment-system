<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Borrowing extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'member_id',
        'book_id',
        'issue_date',
        'due_date',
        'return_date',
        'status',
        'reserved_for_member_id',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'return_date' => 'date',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function reservedFor(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'reserved_for_member_id');
    }

    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class);
    }

    public static function updateOverdueStatus(): void
    {
        static::where('status', 'borrowed')
            ->where('due_date', '<', now()->toDateString())
            ->whereNull('return_date')
            ->update(['status' => 'overdue']);
    }

    public static function countActiveByMember(int $memberId): int
    {
        return static::where('member_id', $memberId)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->count();
    }

    public static function issueBook(int $memberId, int $bookId): array
    {
        static::updateOverdueStatus();

        $maxBorrowings = config('library.max_borrowings', 3);
        $loanDays = config('library.loan_days', 14);

        $member = Member::find($memberId);
        if (! $member) {
            return ['success' => false, 'message' => 'Member not found.'];
        }
        if ($member->status !== 'active') {
            return ['success' => false, 'message' => 'Member is not active. Cannot issue books.'];
        }
        if ($member->membership_expiry->format('Y-m-d') < date('Y-m-d')) {
            return ['success' => false, 'message' => 'Membership has expired. Please renew first.'];
        }
        if (static::countActiveByMember($memberId) >= $maxBorrowings) {
            return ['success' => false, 'message' => "Member already has {$maxBorrowings} active borrowings."];
        }
        if (Fine::hasUnpaidFines($memberId)) {
            return ['success' => false, 'message' => 'Member has unpaid fines. Payment required before borrowing.'];
        }

        $book = Book::find($bookId);
        if (! $book) {
            return ['success' => false, 'message' => 'Book not found.'];
        }
        if ($book->available_copies <= 0) {
            return ['success' => false, 'message' => 'No copies available. Member can reserve this book.'];
        }

        try {
            DB::transaction(function () use ($memberId, $bookId, $loanDays, &$dueDate) {
                $issueDate = date('Y-m-d');
                $dueDate = date('Y-m-d', strtotime("+{$loanDays} days"));

                static::create([
                    'member_id' => $memberId,
                    'book_id' => $bookId,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'status' => 'borrowed',
                ]);

                $updated = Book::where('id', $bookId)
                    ->where('available_copies', '>', 0)
                    ->decrement('available_copies');

                if (! $updated) {
                    throw new \RuntimeException('Failed to update book availability.');
                }
            });

            return ['success' => true, 'message' => 'Book issued successfully. Due date: '.$dueDate];
        } catch (\Throwable) {
            return ['success' => false, 'message' => 'Failed to issue book. Please try again.'];
        }
    }

    public static function returnBook(int $borrowingId): array
    {
        static::updateOverdueStatus();

        $borrowing = static::with('book')
            ->where('id', $borrowingId)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->first();

        if (! $borrowing) {
            return ['success' => false, 'message' => 'Active borrowing record not found.'];
        }

        try {
            $message = 'Book returned successfully.';

            DB::transaction(function () use ($borrowing, &$message) {
                $returnDate = date('Y-m-d');

                $borrowing->update([
                    'return_date' => $returnDate,
                    'status' => 'returned',
                ]);

                $borrowing->book->increment('available_copies');

                if ($borrowing->due_date->format('Y-m-d') < $returnDate) {
                    Fine::createFromBorrowing(
                        $borrowing->id,
                        $borrowing->member_id,
                        $borrowing->due_date->format('Y-m-d'),
                        $returnDate
                    );
                }

                $reservation = static::where('book_id', $borrowing->book_id)
                    ->where('status', 'reserved')
                    ->orderBy('created_at')
                    ->first();

                if ($reservation) {
                    $message .= ' A reservation exists for this book by member ID '.$reservation->reserved_for_member_id.'.';
                }
            });

            return ['success' => true, 'message' => $message];
        } catch (\Throwable) {
            return ['success' => false, 'message' => 'Failed to return book. Please try again.'];
        }
    }

    public static function reserveBook(int $memberId, int $bookId): array
    {
        $book = Book::find($bookId);
        if (! $book) {
            return ['success' => false, 'message' => 'Book not found.'];
        }
        if ($book->available_copies > 0) {
            return ['success' => false, 'message' => 'Book is available. Please borrow instead of reserving.'];
        }

        $exists = static::where('book_id', $bookId)
            ->where('reserved_for_member_id', $memberId)
            ->where('status', 'reserved')
            ->exists();

        if ($exists) {
            return ['success' => false, 'message' => 'You already have a reservation for this book.'];
        }

        static::create([
            'member_id' => $memberId,
            'book_id' => $bookId,
            'status' => 'reserved',
            'reserved_for_member_id' => $memberId,
        ]);

        return ['success' => true, 'message' => 'Book reserved successfully. You will be notified when available.'];
    }

    public static function getActiveBorrowingsQuery()
    {
        static::updateOverdueStatus();

        return static::with(['member', 'book'])
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderBy('due_date');
    }

    public static function countBorrowedToday(): int
    {
        return static::where('issue_date', now()->toDateString())
            ->where('status', '!=', 'reserved')
            ->count();
    }

    public static function getOverdueBooks()
    {
        static::updateOverdueStatus();

        return static::query()
            ->with(['member', 'book'])
            ->select('borrowings.*')
            ->selectRaw('DATEDIFF(CURDATE(), due_date) AS days_overdue')
            ->whereIn('status', ['borrowed', 'overdue'])
            ->where('due_date', '<', now()->toDateString())
            ->orderBy('due_date')
            ->get();
    }

    public static function getMonthlyActivity(int $months = 12)
    {
        return static::query()
            ->selectRaw("DATE_FORMAT(issue_date, '%Y-%m') AS month, COUNT(*) AS count")
            ->whereNotNull('issue_date')
            ->where('issue_date', '>=', now()->subMonths($months)->toDateString())
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    public static function getMostBorrowed(int $limit = 10)
    {
        return static::query()
            ->selectRaw('books.title, books.author, books.isbn, COUNT(borrowings.id) AS borrow_count')
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->where('borrowings.status', '!=', 'reserved')
            ->groupBy('borrowings.book_id', 'books.title', 'books.author', 'books.isbn')
            ->orderByDesc('borrow_count')
            ->limit($limit)
            ->get();
    }

    public static function getRecent(int $limit = 5)
    {
        return static::with(['member', 'book'])
            ->where('status', '!=', 'reserved')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public static function getReservations()
    {
        return static::with(['reservedFor', 'book'])
            ->where('status', 'reserved')
            ->orderBy('created_at')
            ->get();
    }
}
