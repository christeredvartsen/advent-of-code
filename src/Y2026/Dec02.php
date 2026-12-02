<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\Solver;

use function ord;
use function strlen;

class Dec02 implements Solver
{
    private function distance(string $input)
    {
        $wheel = 'roygbv';
        $current = 0;
        $wraps = 0;

        for ($i = 0, $length = strlen($input); $i < $length; ++$i) {
            $next = strpos($wheel, $input[$i]);
            if ($next <= $current) {
                ++$wraps;
            }
            $current = $next;
        }

        return 6 * $wraps + $current;
    }

    private function sortColors(string $colors): string
    {
        $counts = count_chars($colors, 1);
        $sorted = '';

        foreach (str_split('rvbgyo') as $color) {
            $sorted .= str_repeat($color, $counts[ord($color[0])] ?? 0);
        }

        return $sorted;
    }

    public function solvePart1(string $input)
    {
        return $this->distance($input);
    }

    public function solvePart2(string $input)
    {
        return $this->distance($this->sortColors($input));
    }
}
