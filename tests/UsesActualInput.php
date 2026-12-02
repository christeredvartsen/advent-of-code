<?php declare(strict_types=1);

namespace AoC;

use InvalidArgumentException;
use PHPUnit\Framework\Assert;

trait UsesActualInput
{
    private function getActualInput(int $day, int $year): string
    {
        try {
            return getInputFile($day, $year);
        } catch (InvalidArgumentException $exception) {
            Assert::markTestSkipped($exception->getMessage());
        }
    }
}
