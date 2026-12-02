<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec01::class)]
class Dec01Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        57
        57
        55
        57
        76
        78
        57
        45
        43
        78
        43
        76
        43
        78
        57
        45
        57
        76
        43
        43
        76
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
            186_276,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            193_050,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(399_060_480, $this->solver->solvePart1($this->getActualInput(1, 2_026)));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(539_944_710, $this->solver->solvePart2($this->getActualInput(1, 2_026)));
    }
}
