<?php declare(strict_types=1);

namespace AoC\Y2022;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec01::class)]
class Dec01Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        1000
        2000
        3000

        4000

        5000
        6000

        7000
        8000
        9000

        10000
    TESTINPUT;

    private Dec01 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec01();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            24_000,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            70_369,
            $this->solver->solvePart1($this->getActualInput(1, 2_022)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            45_000,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            203_002,
            $this->solver->solvePart2($this->getActualInput(1, 2_022)),
        );
    }
}
