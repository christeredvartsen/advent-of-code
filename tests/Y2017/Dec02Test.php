<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec02::class)]
class Dec02Test extends TestCase
{
    use UsesActualInput;

    private Dec02 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec02();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $testInput = <<<TESTINPUT
        5 1 9 5
        7 5 3
        2 4 6 8
        TESTINPUT;

        $this->assertSame(18, $this->solver->solvePart1($testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(48_357, $this->solver->solvePart1($this->getActualInput(2, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $testInput = <<<TESTINPUT
        5 9 2 8
        9 4 7 3
        3 8 6 5
        TESTINPUT;

        $this->assertSame(9, $this->solver->solvePart2($testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(351, $this->solver->solvePart2($this->getActualInput(2, 2_017)));
    }
}
