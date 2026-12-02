<?php declare(strict_types=1);

namespace AoC\Y2025;

use AoC\Solver;

use function AoC\stringToStrings;
use function count;

class Dec04 implements Solver
{
    public function grid(string $input): array
    {
        $grid = array_map(
            str_split(...),
            stringToStrings($input),
        );

        return [$grid, count($grid), count($grid[0])];
    }

    public function solvePart1(string $input)
    {
        [$grid, $height, $len] = $this->grid($input);
        $accessible = 0;

        for ($y = 0; $y < $height; ++$y) {
            for ($x = 0; $x < $len; ++$x) {
                if ('@' !== $grid[$y][$x]) {
                    continue;
                }

                $surrounding = 0;

                for ($yy = -1; $yy <= 1; ++$yy) {
                    for ($xx = -1; $xx <= 1; ++$xx) {
                        if (0 === $yy && 0 === $xx) {
                            continue;
                        }

                        if (($grid[$y + $yy][$x + $xx] ?? null) === '@') {
                            ++$surrounding;
                        }

                        if (4 === $surrounding) {
                            continue 3;
                        }
                    }
                }

                ++$accessible;
            }
        }

        return $accessible;
    }

    public function solvePart2(string $input)
    {
        [$grid, $height, $len] = $this->grid($input);
        $totalCleared = 0;

        while (true) {
            $cleared = 0;

            for ($y = 0; $y < $height; ++$y) {
                for ($x = 0; $x < $len; ++$x) {
                    if ('@' !== $grid[$y][$x]) {
                        continue;
                    }

                    $surrounding = 0;

                    for ($yy = -1; $yy <= 1; ++$yy) {
                        for ($xx = -1; $xx <= 1; ++$xx) {
                            if (0 === $yy && 0 === $xx) {
                                continue;
                            }

                            if (($grid[$y + $yy][$x + $xx] ?? null) === '@') {
                                ++$surrounding;
                            }

                            if (4 === $surrounding) {
                                continue 3;
                            }
                        }
                    }

                    $grid[$y][$x] = '.';
                    ++$cleared;
                }
            }

            if (0 === $cleared) {
                break;
            }

            $totalCleared += $cleared;
        }

        return $totalCleared;
    }
}
