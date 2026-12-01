<?php

/**
 * Get the date range for a report.
 *
 * Supported periods:
 * daily, weekly, monthly, custom
 */
function getReportDateRange(
    string $period,
    string $startDate = '',
    string $endDate = ''
): array {

    $today = new DateTimeImmutable('today');

    switch ($period) {

        case 'daily':
            $start = $today;
            $end = $today;
            break;

        case 'weekly':
            $start = $today->modify('monday this week');
            $end = $today;
            break;

        case 'monthly':
            $start = $today->modify('first day of this month');
            $end = $today;
            break;

        case 'custom':

            $start = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $startDate
            );

            $end = DateTimeImmutable::createFromFormat(
                '!Y-m-d',
                $endDate
            );

            if (
                !$start ||
                !$end ||
                $start->format('Y-m-d') !== $startDate ||
                $end->format('Y-m-d') !== $endDate
            ) {
                return [
                    'start' => '',
                    'end' => '',
                    'error' => 'Please select valid start and end dates.'
                ];
            }

            if ($start > $end) {
                return [
                    'start' => '',
                    'end' => '',
                    'error' => 'Start date cannot be after end date.'
                ];
            }

            break;

        default:
            return [
                'start' => '',
                'end' => '',
                'error' => 'Invalid report period.'
            ];
    }

    return [
        'start' => $start->format('Y-m-d'),
        'end' => $end->format('Y-m-d'),
        'error' => ''
    ];
}