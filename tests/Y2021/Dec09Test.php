<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec09::class)]
class Dec09Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        2199943210
        3987894921
        9856789892
        8767896789
        9899965678
    TESTINPUT;

    private Dec09 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec09();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            15,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            489,
            $this->solver->solvePart1($this->getActualInput(9, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            1_134,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            1_056_330,
            $this->solver->solvePart2($this->getActualInput(9, 2_021)),
        );
    }
}
