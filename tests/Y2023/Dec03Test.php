<?php declare(strict_types=1);

namespace AoC\Y2023;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec03::class)]
class Dec03Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    467..114..
    ...*......
    ..35..633.
    ......#...
    617*......
    .....+.58.
    ..592.....
    ......755.
    ...$.*....
    .664.598..
    TESTINPUT;

    private Dec03 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec03();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            4_361,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            521_601,
            $this->solver->solvePart1($this->getActualInput(3, 2_023)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            467_835,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            80_694_070,
            $this->solver->solvePart2($this->getActualInput(3, 2_023)),
        );
    }
}
