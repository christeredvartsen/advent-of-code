<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec11::class)]
class Dec11Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        5483143223
        2745854711
        5264556173
        6141336146
        6357385478
        4167524645
        2176841721
        6882881134
        4846848554
        5283751526
    TESTINPUT;

    private Dec11 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec11();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            1_656,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            1_665,
            $this->solver->solvePart1($this->getActualInput(11, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            195,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            235,
            $this->solver->solvePart2($this->getActualInput(11, 2_021)),
        );
    }
}
