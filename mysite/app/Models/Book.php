<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'genre',
        'publisher',
        'publication_year',
        'total_copies',
        'available_copies',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'total_copies' => 'integer',
            'available_copies' => 'integer',
        ];
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        if ($search === '') {
            return $query;
        }

        $term = '%'.$search.'%';

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', $term)
                ->orWhere('author', 'like', $term)
                ->orWhere('isbn', 'like', $term);
        });
    }

    public function scopeGenre(Builder $query, string $genre): Builder
    {
        return $genre !== '' ? $query->where('genre', $genre) : $query;
    }

    public static function getGenresList(): array
    {
        return static::query()
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre')
            ->all();
    }

    public static function getTotalCopiesSum(): int
    {
        return (int) static::sum('total_copies');
    }

    public static function getInventoryStatus(): array
    {
        return [
            'available' => (int) static::sum('available_copies'),
            'borrowed' => (int) static::selectRaw('SUM(total_copies - available_copies) as borrowed')->value('borrowed'),
        ];
    }

    public static function getAvailableBooks()
    {
        return static::where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();
    }

    public function deleteIfAllowed(): array
    {
        $activeCount = $this->borrowings()
            ->whereIn('status', ['borrowed', 'overdue', 'reserved'])
            ->count();

        if ($activeCount > 0) {
            return ['success' => false, 'message' => 'Cannot delete book with active borrowings or reservations.'];
        }

        $this->delete();

        return ['success' => true, 'message' => 'Book deleted successfully.'];
    }

    public function updateWithCopies(array $data): bool
    {
        $borrowed = $this->total_copies - $this->available_copies;
        $totalCopies = (int) $data['total_copies'];
        $data['available_copies'] = max(0, $totalCopies - $borrowed);
        $data['total_copies'] = $totalCopies;

        return $this->update($data);
    }
}
