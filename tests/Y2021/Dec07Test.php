<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec07::class)]
class Dec07Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = '16,1,2,0,4,2,7,1,2,14';

    private Dec07 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec07();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            37,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            336_131,
            $this->solver->solvePart1($this->getActualInput(7, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            168,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            92_676_646,
            $this->solver->solvePart2($this->getActualInput(7, 2_021)),
        );
    }
}
