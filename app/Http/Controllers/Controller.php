<?php

namespace App\Http\Controllers;

use DateTimeImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Escape SQL LIKE wildcard characters.
     */
    protected function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    /**
     * Generate the next sequential document number for a given prefix.
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function generateNextDocNo(string $modelClass, string $prefix): string
    {
        $existing = $modelClass::query()
            ->where('doc_no', 'like', $this->escapeLike($prefix).'%')
            ->pluck('doc_no');

        $maxNumber = 0;
        $pattern = '/^'.preg_quote($prefix, '/').'(\d+)$/';

        foreach ($existing as $docNo) {
            if (preg_match($pattern, (string) $docNo, $matches) === 1) {
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }

        $next = $maxNumber + 1;

        do {
            $candidate = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while ($existing->contains($candidate));

        return $candidate;
    }

    /**
     * Validate and extract optional Y-m-d date range query filters.
     *
     * @return array{start_date: ?string, end_date: ?string, invalid: bool}
     */
    protected function parseDateRange(Request $request): array
    {
        $rawStart = $request->query('start_date');
        $rawEnd = $request->query('end_date');

        $startDate = is_string($rawStart) && $rawStart !== '' ? trim($rawStart) : null;
        $endDate = is_string($rawEnd) && $rawEnd !== '' ? trim($rawEnd) : null;

        $isValidDate = static function (?string $value): bool {
            if ($value === null) {
                return true;
            }

            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

            return $parsed !== false && $parsed->format('Y-m-d') === $value;
        };

        if (! $isValidDate($startDate) || ! $isValidDate($endDate)) {
            session()->now('error', 'Format tanggal filter tidak valid.');

            return [
                'start_date' => $isValidDate($startDate) ? $startDate : null,
                'end_date' => $isValidDate($endDate) ? $endDate : null,
                'invalid' => true,
            ];
        }

        if ($startDate !== null && $endDate !== null && $startDate > $endDate) {
            session()->now('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');

            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'invalid' => true,
            ];
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'invalid' => false,
        ];
    }
}
