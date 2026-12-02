<?php declare(strict_types=1);

namespace AoC\Y2016;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec02::class)]
class Dec02Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    ULL
    RRDDD
    LURDL
    UUUUD
    TESTINPUT;

    private Dec02 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec02();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            '1985',
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            '56983',
            $this->solver->solvePart1($this->getActualInput(2, 2_016)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            '5DB3',
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            '8B8B1',
            $this->solver->solvePart2($this->getActualInput(2, 2_016)),
        );
    }
}
