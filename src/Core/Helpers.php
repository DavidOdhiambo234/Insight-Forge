<?php
declare(strict_types=1);

/**
 * Escape a string for safe HTML output.
 * Use e() on every value that comes from the database or user input.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format a price the way the site shows it: "2,900.99 sh".
 */
function price(float $amount): string
{
    return number_format($amount, 2) . ' sh';
}