<?php

if (! function_exists('rupiah')) {
    /**
     * Format a numeric value as Indonesian Rupiah without decimals.
     */
    function rupiah(float|int|string|null $value): string
    {
        return 'Rp '.number_format((float) ($value ?? 0), 0, ',', '.');
    }
}

if (! function_exists('qty_label')) {
    /**
     * Prefix a signed quantity for stock movement labels.
     */
    function qty_label(string $type, int $qty): string
    {
        return match ($type) {
            'in' => '+'.$qty,
            'out' => '-'.$qty,
            default => (string) $qty,
        };
    }
}
