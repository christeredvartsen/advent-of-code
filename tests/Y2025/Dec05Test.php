<?php declare(strict_types=1);

namespace AoC\Y2025;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec05::class)]
class Dec05Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    3-5
    10-14
    16-20
    12-18

    1
    5
    8
    11
    17
    32
    TESTINPUT;

    private Dec05 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec05();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            3,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            661,
            $this->solver->solvePart1($this->getActualInput(5, 2_025)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            14,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            359_526_404_143_208,
            $this->solver->solvePart2($this->getActualInput(5, 2_025)),
        );
    }
}
