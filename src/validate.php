<?php
declare(strict_types=1);
// True when $v is not empty after trimming whitespace.
function validate_required(string $v): bool
{
    return trim($v) !== '';
}

// True when $v is a syntactically valid email address.
function validate_email(string $v): bool
{
    return filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}

// True when the character length of $v is within [$min, $max] (inclusive).
function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v);
    return $len >= $min && $len <= $max;
}