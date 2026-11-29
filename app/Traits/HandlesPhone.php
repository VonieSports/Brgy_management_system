<?php

namespace App\Traits;

trait HandlesPhone
{
    protected function formatPhoneForDb(?string $phone): ?string
    {
        if (! $phone) return null;

        $clean = preg_replace('/[\s\-\(\)]+/', '', $phone);

        if (str_starts_with($clean, '+639') && strlen($clean) === 13) {
            return $clean;
        }

        if (str_starts_with($clean, '639') && strlen($clean) === 12) {
            return '+' . $clean;
        }

        if (str_starts_with($clean, '09') && strlen($clean) === 11) {
            return '+63' . substr($clean, 1);
        }

        return $phone;
    }

    protected function formatPhoneForDisplay(?string $phone): ?string
    {
        if (! $phone) return null;

        $clean = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($clean, '639') && strlen($clean) === 12) {
            return '0' . substr($clean, 2);
        }

        return $phone;
    }

    protected function formatPhoneForPaymongo(?string $phone): ?string
    {
        if (! $phone) return null;

        $digits = preg_replace('/\D+/', '', $phone);

        if (blank($digits)) return null;

        if (str_starts_with($digits, '63') && strlen($digits) === 12) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = substr($digits, 1);
        }

        if (strlen($digits) === 10 && str_starts_with($digits, '9')) {
            return $digits;
        }

        return null;
    }
}