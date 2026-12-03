<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\Solver;

use function AoC\stringToStrings;
use function count;
use function strlen;
use function strpos;

class Dec03 implements Solver
{
    private function map(string $input)
    {
        $rows = stringToStrings($input);

        return [$rows, count($rows), strlen($rows[0])];
    }

    public function solvePart1(string $input): int
    {
        [$rows, $height, $width] = $this->map($input);
        $squares = 0;

        for ($y = 0; $y < $height - 1; ++$y) {
            for ($x = 0; $x < $width - 1; ++$x) {
                if ('#' !== $rows[$y][$x]) {
                    continue;
                }

                $maxSide = min($width - 1 - $x, $height - 1 - $y);

                for ($side = 1; $side <= $maxSide; ++$side) {
                    $right = $x + $side;
                    $bottom = $y + $side;

                    if (
                        '#' === $rows[$y][$right]
                        && '#' === $rows[$bottom][$x]
                        && '#' === $rows[$bottom][$right]
                    ) {
                        ++$squares;
                    }
                }
            }
        }

        return $squares;
    }

    public function solvePart2(string $input): int
    {
        [$rows, $height] = $this->map($input);

        $trees = [];

        foreach ($rows as $y => $row) {
            for ($x = strpos($row, '#'); false !== $x; $x = strpos($row, '#', $x + 1)) {
                $trees[] = [$x, $y];
            }
        }

        $squares = 0;
        $numTrees = count($trees);

        foreach ($trees as $i => [$x, $y]) {
            for ($j = $i + 1; $j < $numTrees; ++$j) {
                [$nextX, $nextY] = $trees[$j];
                $dx = $nextX - $x;
                $dy = $nextY - $y;

                $leftX = $x - $dy;
                $bottomY = $nextY + $dx;

                if (
                    $dx > 0
                    && $leftX >= 0
                    && $bottomY < $height
                    && '#' === $rows[$y + $dx][$leftX]
                    && '#' === $rows[$bottomY][$nextX - $dy]
                ) {
                    ++$squares;
                }
            }
        }

        return $squares;
    }
}
