<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\Solver;

use function AoC\stringToStrings;
use function implode;
use function strlen;

class Dec04 implements Solver
{
    private function minimumInstructions(string $barcode): int
    {
        $length = strlen($barcode);

        for ($numInstructions = 1; $numInstructions < $length; ++$numInstructions) {
            $instructions = [];

            for ($position = 0; $position < $length; ++$position) {
                $color = $barcode[$position];
                if ('?' === $color) {
                    continue;
                }

                $slot = $position % $numInstructions;
                if (isset($instructions[$slot]) && $instructions[$slot] !== $color) {
                    continue 2;
                }

                $instructions[$slot] = $color;
            }

            return $numInstructions;
        }

        return $length;
    }

    public function solvePart1(string $input): int
    {
        return array_sum(
            array_map(
                $this->minimumInstructions(...),
                stringToStrings($input),
            ),
        );
    }

    public function solvePart2(string $input): int
    {
        return $this->minimumInstructions(implode('', stringToStrings($input)));
    }
}
