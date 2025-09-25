<?php

use App\Models\Sale;

if (!function_exists('calculateSaleTotal')) {
    /**
     * Calculate the total of sale items.
     *
     * @param  iterable  $items
     * @return float
     */
    function calculatePageTotalSales($sales): string
    {
        return number_format($sales->sum('total_amount'), 2);
    }
}

if (!function_exists('getTotalSales')) {
    /**
     * Get the total sales amount from the database.
     *
     * @return string
     */
    function getTotalSales(): string
    {
        return number_format(Sale::sum('total_amount'), 2);
    }
}
