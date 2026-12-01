<?php declare(strict_types=1);
namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec06::class)]
class Dec06Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = '3,4,3,1,2';

    private Dec06 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec06();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            5934,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            371379,
            $this->solver->solvePart1($this->getActualInput(6, 2021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            26984457539,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            1674303997472,
            $this->solver->solvePart2($this->getActualInput(6, 2021)),
        );
    }
}
