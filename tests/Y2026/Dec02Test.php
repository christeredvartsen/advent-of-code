<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec02::class)]
class Dec02Test extends TestCase
{
    use UsesActualInput;

    private Dec02 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec02();
    }

    public static function part1ExampleProvider(): iterable
    {
        yield ['obbvb', 16];
        yield ['roygbv', 11];
        yield ['vbgyor', 30];
        yield ['vvvvvv', 35];
    }

    #[Group('example')]
    #[DataProvider('part1ExampleProvider')]
    public function testSolvePart1(string $example, int $expected): void
    {
        $this->assertSame(
            $expected,
            $this->solver->solvePart1($example),
        );
    }

    public static function part2ExampleProvider(): iterable
    {
        yield ['rybryb', 32];
        yield ['vrvbvg', 33];
        yield ['groovyyoyo', 55];
        yield ['roygbvroygbvroygbv', 103];
    }

    #[Group('example')]
    #[DataProvider('part2ExampleProvider')]
    public function testSolvePart2(string $example, int $expected): void
    {
        $this->assertSame(
            $expected,
            $this->solver->solvePart2($example),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(3_577, $this->solver->solvePart1($this->getActualInput(2, 2_026)));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(5_947, $this->solver->solvePart2($this->getActualInput(2, 2_026)));
    }
}
