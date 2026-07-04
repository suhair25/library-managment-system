<?php
/**
 * Pagination helper for list views
 */

class Pagination
{
    public int $currentPage;
    public int $totalPages;
    public int $totalItems;
    public int $perPage;
    public int $offset;

    public function __construct(int $totalItems, int $perPage = 10, int $currentPage = 1)
    {
        $this->totalItems = $totalItems;
        $this->perPage    = max(1, $perPage);
        $this->currentPage = max(1, $currentPage);
        $this->totalPages  = max(1, (int) ceil($totalItems / $this->perPage));

        if ($this->currentPage > $this->totalPages) {
            $this->currentPage = $this->totalPages;
        }

        $this->offset = ($this->currentPage - 1) * $this->perPage;
    }

    /**
     * Build pagination HTML links
     */
    public function links(string $baseUrl, array $queryParams = []): string
    {
        if ($this->totalPages <= 1) {
            return '';
        }

        unset($queryParams['page']);
        $queryString = http_build_query($queryParams);
        $separator = $queryString ? '&' : '';
        $base = rtrim($baseUrl, '?') . '?' . $queryString . $separator;

        $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';

        // Previous
        $prevDisabled = $this->currentPage <= 1 ? ' disabled' : '';
        $prevPage = $this->currentPage - 1;
        $html .= "<li class=\"page-item{$prevDisabled}\"><a class=\"page-link\" href=\"{$base}page={$prevPage}\">Previous</a></li>";

        // Page numbers
        $start = max(1, $this->currentPage - 2);
        $end   = min($this->totalPages, $this->currentPage + 2);

        for ($i = $start; $i <= $end; $i++) {
            $active = $i === $this->currentPage ? ' active' : '';
            $html .= "<li class=\"page-item{$active}\"><a class=\"page-link\" href=\"{$base}page={$i}\">{$i}</a></li>";
        }

        // Next
        $nextDisabled = $this->currentPage >= $this->totalPages ? ' disabled' : '';
        $nextPage = $this->currentPage + 1;
        $html .= "<li class=\"page-item{$nextDisabled}\"><a class=\"page-link\" href=\"{$base}page={$nextPage}\">Next</a></li>";

        $html .= '</ul></nav>';

        return $html;
    }

    /**
     * Summary text e.g. "Showing 1-10 of 45"
     */
    public function summary(): string
    {
        if ($this->totalItems === 0) {
            return 'No records found.';
        }
        $from = $this->offset + 1;
        $to   = min($this->offset + $this->perPage, $this->totalItems);
        return "Showing {$from}-{$to} of {$this->totalItems}";
    }
}
