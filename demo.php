<?php
declare(strict_types=1);

use function Examples\CalendarGaps\missingDays;

require __DIR__ . '/vendor/autoload.php';

$start = new DateTimeImmutable('2024-02-28');
$end = new DateTimeImmutable('2024-03-01');
print_r(missingDays($start, $end, ['2024-02-28', '2024-03-01']));
