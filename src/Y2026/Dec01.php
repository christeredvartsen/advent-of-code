<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\Solver;

use function AoC\stringToInts;
use function array_slice;

class Dec01 implements Solver
{
    public function solvePart1(string $input)
    {
        $counts = array_count_values(stringToInts($input));
        arsort($counts);

        return array_product(array_slice(array_keys($counts), 0, 3));
    }

    public function solvePart2(string $input)
    {
        $counts = array_count_values(stringToInts($input));
        asort($counts);

        return array_product(array_slice(array_keys($counts), 0, 3));
    }
}
