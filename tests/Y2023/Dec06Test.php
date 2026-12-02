<?php declare(strict_types=1);

namespace AoC\Y2023;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec06::class)]
class Dec06Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    Time:      7  15   30
    Distance:  9  40  200
    TESTINPUT;

    private Dec06 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec06();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            288,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            303_600,
            $this->solver->solvePart1($this->getActualInput(6, 2_023)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            71_503,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            23_654_842,
            $this->solver->solvePart2($this->getActualInput(6, 2_023)),
        );
    }
}
