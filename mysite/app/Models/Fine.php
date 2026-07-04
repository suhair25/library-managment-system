<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'borrowing_id',
        'member_id',
        'days_overdue',
        'amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'days_overdue' => 'integer',
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public static function createFromBorrowing(int $borrowingId, int $memberId, string $dueDate, string $returnDate): bool
    {
        $daysOverdue = (int) ((strtotime($returnDate) - strtotime($dueDate)) / 86400);
        if ($daysOverdue <= 0) {
            return false;
        }

        if (static::where('borrowing_id', $borrowingId)->exists()) {
            return false;
        }

        $fineRate = config('library.fine_rate', 5);

        static::create([
            'borrowing_id' => $borrowingId,
            'member_id' => $memberId,
            'days_overdue' => $daysOverdue,
            'amount' => $daysOverdue * $fineRate,
            'status' => 'unpaid',
        ]);

        return true;
    }

    public static function hasUnpaidFines(int $memberId): bool
    {
        return static::where('member_id', $memberId)
            ->where('status', 'unpaid')
            ->exists();
    }

    public static function getOutstandingTotal(): float
    {
        return (float) static::where('status', 'unpaid')->sum('amount');
    }

    public static function getOutstandingReport()
    {
        return static::with(['member', 'borrowing.book'])
            ->where('status', 'unpaid')
            ->orderByDesc('amount')
            ->get()
            ->map(function (Fine $fine) {
                return (object) [
                    'full_name' => $fine->member->full_name,
                    'member_code' => $fine->member->member_code,
                    'phone' => $fine->member->phone,
                    'email' => $fine->member->email,
                    'book_title' => $fine->borrowing->book->title,
                    'days_overdue' => $fine->days_overdue,
                    'amount' => $fine->amount,
                ];
            });
    }

    public function payFine(): array
    {
        if ($this->status === 'paid') {
            return ['success' => false, 'message' => 'Fine is already paid.'];
        }

        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Fine payment recorded successfully. Amount: Rs.'.number_format((float) $this->amount, 2),
        ];
    }

    public static function filteredQuery(string $search = '', string $status = '', ?int $memberId = null)
    {
        return static::query()
            ->with(['member', 'borrowing.book'])
            ->when($search !== '', function ($q) use ($search) {
                $term = '%'.$search.'%';
                $q->whereHas('member', function ($mq) use ($term) {
                    $mq->where('full_name', 'like', $term)
                        ->orWhere('member_code', 'like', $term);
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($memberId !== null, fn ($q) => $q->where('member_id', $memberId))
            ->orderByDesc('created_at');
    }
}
