<?php

return [
    'fine_rate' => (float) env('FINE_RATE', 5),
    'max_borrowings' => (int) env('MAX_BORROWINGS', 3),
    'loan_days' => (int) env('LOAN_DAYS', 14),
    'items_per_page' => (int) env('ITEMS_PER_PAGE', 10),
];
