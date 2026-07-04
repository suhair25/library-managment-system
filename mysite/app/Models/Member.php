<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Member extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'member_code',
        'full_name',
        'email',
        'phone',
        'address',
        'membership_start',
        'membership_expiry',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'membership_start' => 'date',
            'membership_expiry' => 'date',
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public static function generateMemberCode(): string
    {
        $year = date('Y');
        $prefix = "MEM-{$year}-";

        $last = static::where('member_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('member_code');

        $num = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix.str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    public function renewMembership(): bool
    {
        $baseDate = max(date('Y-m-d'), $this->membership_expiry->format('Y-m-d'));
        $newExpiry = date('Y-m-d', strtotime($baseDate.' +1 year'));

        return $this->update([
            'membership_expiry' => $newExpiry,
            'status' => 'active',
        ]);
    }

    public function getBorrowingHistory()
    {
        return Borrowing::query()
            ->with('book')
            ->where('member_id', $this->id)
            ->where('status', '!=', 'reserved')
            ->orderByDesc('created_at')
            ->get();
    }

    public static function countActive(): int
    {
        return static::where('status', 'active')->count();
    }

    public static function getActiveMembersList()
    {
        return static::where('status', 'active')
            ->orderBy('full_name')
            ->get(['id', 'member_code', 'full_name']);
    }
}
