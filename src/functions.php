<?php
declare(strict_types=1);

namespace Examples\CalendarGaps;

function missingDays(\DateTimeImmutable $start, \DateTimeImmutable $end, array $received): array
{
    if ($start->getTimezone()->getName() !== $end->getTimezone()->getName()) {
        throw new \InvalidArgumentException('Use one reporting time zone');
    }
    $day = $start->setTime(12, 0);
    $last = $end->setTime(12, 0);
    if ($day > $last) {
        throw new \InvalidArgumentException('Reversed range');
    }
    $seen = array_fill_keys($received, true);
    $missing = [];
    for (; $day <= $last; $day = $day->modify('+1 day')) {
        $key = $day->format('Y-m-d');
        if (!isset($seen[$key])) {
            $missing[] = $key;
        }
    }
    return $missing;
}
