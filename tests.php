<?php
declare(strict_types=1);

use function Examples\CalendarGaps\missingDays;

require __DIR__ . '/vendor/autoload.php';

function reject(callable $operation): void
{
    try {
        $operation();
    } catch (InvalidArgumentException $error) {
        return;
    }
    throw new RuntimeException('Expected invalid input rejection');
}

function check(bool $passed): void
{
    if (!$passed) {
        throw new RuntimeException('Check failed');
    }
}

$a = new DateTimeImmutable('2024-02-28');
$b = new DateTimeImmutable('2024-03-01');
check(missingDays($a, $b, ['2024-02-28', '2024-03-01']) === ['2024-02-29']);
check(missingDays($a, $a, []) === ['2024-02-28']);
check(missingDays($a, $a, ['2024-02-28', '2024-02-28']) === []);
reject(fn() => missingDays($b, $a, []));
echo "4 checks passed\n";
