<?php

namespace Mahavirtech\Mudra\Services;

class ClassFeeStructureService
{
    public static function calculateFromFeeBreakdown(?array $feeBreakdown): float
    {
        if (empty($feeBreakdown)) {
            return 0;
        }

        return (float) collect($feeBreakdown)->sum(function (array $item): float {
            $amount = (float) ($item['amount'] ?? 0);
            $frequency = (string) ($item['frequency'] ?? 'yearly');

            $multiplier = match ($frequency) {
                'monthly' => 12,
                'quarterly', 'quaterly' => 4,
                'half_yearly' => 2,
                'yearly' => 1,
                default => 1,
            };

            return $amount * $multiplier;
        });
    }

    public static function syncAmount(array $data): array
    {
        $data['amount'] = self::calculateFromFeeBreakdown($data['fee_breakdown'] ?? []);

        return $data;
    }
}
