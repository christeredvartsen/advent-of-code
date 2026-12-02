<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec17::class)]
class Dec17Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = 'target area: x=20..30, y=-10..-5';

    private Dec17 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec17();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            45,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            5_253,
            $this->solver->solvePart1($this->getActualInput(17, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            112,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            1_770,
            $this->solver->solvePart2($this->getActualInput(17, 2_021)),
        );
    }
}
