# php-date-range-gaps

Find missing reporting days within an inclusive calendar range.

## Setup and verification

1. Install PHP 8.2+ (8.x) and Composer 2.
2. Run `git clone https://github.com/jawadahmed91/php-date-range-gaps.git` and then `cd php-date-range-gaps`.
3. Run `composer install`. The example uses PHP's standard library.
4. Run `composer test` and expect four passing checks.
5. Run `composer demo`. Expected result — An array containing 2024-02-29.

## Add to an existing PHP project

1. Copy `src/functions.php` into your project as `src/CalendarGaps.php`.
2. Add the following to a new `verify.php` in the project root.

```php
<?php
declare(strict_types=1);

use function Examples\CalendarGaps\missingDays;

require_once __DIR__ . '/src/CalendarGaps.php';

$start = new DateTimeImmutable('2024-02-28');
$end = new DateTimeImmutable('2024-03-01');
print_r(missingDays($start, $end, ['2024-02-28', '2024-03-01']));
```

3. Run `php verify.php` and compare with the demo output.
4. Convert both boundaries to the same reporting timezone and supply validated Y-m-d strings from your database. Both boundary dates count. Use the returned dates to request missing reports.
5. Copy the relevant test cases from `tests.php` into your application test suite.
