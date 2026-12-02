<?php declare(strict_types=1);

namespace AoC\Y2025;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec03::class)]
class Dec03Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    987654321111111
    811111111111119
    234234234234278
    818181911112111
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
            357,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            17_766,
            $this->solver->solvePart1($this->getActualInput(3, 2_025)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            3_121_910_778_619,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            176_582_889_354_075,
            $this->solver->solvePart2($this->getActualInput(3, 2_025)),
        );
    }
}
