<?php declare(strict_types=1);

namespace AoC\Y2026;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec03::class)]
class Dec03Test extends TestCase
{
    private Dec03 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec03();
    }

    public static function part1ExampleProvider(): iterable
    {
        yield [<<<MAP
        #...#
        .....
        .....
        .....
        #...#
        MAP, 1];

        yield [<<<MAP
        .#..#
        .....
        .....
        .#..#
        .....
        MAP, 1];

        yield [<<<MAP
        .....
        .....
        .##..
        .##..
        .....
        MAP, 1];

        yield [<<<MAP
        #.###
        .##.#
        ##.##
        .#.#.
        .##.#
        MAP, 1];

        yield [<<<MAP
        #..#
        .##.
        .##.
        #..#
        MAP, 2];

        yield [<<<MAP
        #...#
        .....
        ..#.#
        .....
        #.#.#
        MAP, 2];

        yield [<<<MAP
        #...#..
        .......
        ..#...#
        .......
        #...#..
        .......
        ..#...#
        MAP, 2];

        yield [<<<MAP
        .##..
        .##.#
        .....
        #.##.
        ..##.
        MAP, 2];

        yield [<<<MAP
        #.#.#
        .....
        #.#.#
        .....
        #.#.#
        MAP, 5];

        yield [<<<MAP
        #####
        #####
        #####
        #####
        #####
        MAP, 30];
    }

    #[Group('example')]
    #[DataProvider('part1ExampleProvider')]
    public function testSolvePart1(string $map, int $expected): void
    {
        $this->assertSame($expected, $this->solver->solvePart1($map));
    }

    public static function part2ExampleProvider(): iterable
    {
        yield [<<<MAP
        #...#
        .....
        .....
        .....
        #...#
        MAP, 1];

        yield [<<<MAP
        .#...
        ....#
        .....
        #....
        ...#.
        MAP, 1];

        yield [<<<MAP
        ..#..
        .....
        #...#
        .....
        ..#..
        MAP, 1];

        yield [<<<MAP
        ....#..
        .......
        #......
        .......
        ......#
        .......
        ..#....
        MAP, 1];

        yield [<<<MAP
        #..#..#
        .......
        .......
        #..#..#
        .......
        .......
        #..#..#
        MAP, 6];

        yield [<<<MAP
        ..#....
        ....#..
        .#....#
        ...#...
        #....#.
        ..#....
        ....#..
        MAP, 6];

        yield [<<<MAP
        #.###
        .##.#
        ##.##
        .#.#.
        .##.#
        MAP, 5];

        yield [<<<MAP
        #######
        #######
        #######
        #######
        #######
        #######
        #######
        MAP, 196];
    }

    #[Group('example')]
    #[DataProvider('part2ExampleProvider')]
    public function testSolvePart2(string $map, int $expected): void
    {
        $this->assertSame($expected, $this->solver->solvePart2($map));
    }
}
