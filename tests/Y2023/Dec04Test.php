<?php declare(strict_types=1);

namespace AoC\Y2023;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec04::class)]
class Dec04Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    Card 1: 41 48 83 86 17 | 83 86  6 31 17  9 48 53
    Card 2: 13 32 20 16 61 | 61 30 68 82 17 32 24 19
    Card 3:  1 21 53 59 44 | 69 82 63 72 16 21 14  1
    Card 4: 41 92 73 84 69 | 59 84 76 51 58  5 54 83
    Card 5: 87 83 26 28 32 | 88 30 70 12 93 22 82 36
    Card 6: 31 18 13 56 72 | 74 77 10 23 35 67 36 11
    TESTINPUT;

    private Dec04 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec04();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            13,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            25_183,
            $this->solver->solvePart1($this->getActualInput(4, 2_023)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            30,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            5_667_240,
            $this->solver->solvePart2($this->getActualInput(4, 2_023)),
        );
    }
}
