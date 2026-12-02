<?php declare(strict_types=1);

namespace AoC\Y2016;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec05::class)]
class Dec05Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = 'abc';

    private Dec05 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec05();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            '18f47a30',
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            'f77a0e6e',
            $this->solver->solvePart1($this->getActualInput(5, 2_016)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            '05ace8e3',
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            '999828ec',
            $this->solver->solvePart2($this->getActualInput(5, 2_016)),
        );
    }
}
