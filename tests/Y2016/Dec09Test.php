<?php declare(strict_types=1);

namespace AoC\Y2016;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec09::class)]
class Dec09Test extends TestCase
{
    use UsesActualInput;

    private Dec09 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec09();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(6, $this->solver->solvePart1('ADVENT'));
        $this->assertSame(7, $this->solver->solvePart1('A(1x5)BC'));
        $this->assertSame(9, $this->solver->solvePart1('(3x3)XYZ'));
        $this->assertSame(11, $this->solver->solvePart1('A(2x2)BCD(2x2)EFG'));
        $this->assertSame(6, $this->solver->solvePart1('(6x1)(1x3)A'));
        $this->assertSame(18, $this->solver->solvePart1('X(8x2)(3x3)ABCY'));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            112_830,
            $this->solver->solvePart1($this->getActualInput(9, 2_016)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(6, $this->solver->solvePart2('ADVENT'));
        $this->assertSame(9, $this->solver->solvePart2('(3x3)XYZ'));
        $this->assertSame(20, $this->solver->solvePart2('X(8x2)(3x3)ABCY'));
        $this->assertSame(241_920, $this->solver->solvePart2('(27x12)(20x12)(13x14)(7x10)(1x12)A'));
        $this->assertSame(445, $this->solver->solvePart2('(25x3)(3x3)ABC(2x3)XY(5x2)PQRSTX(18x9)(3x2)TWO(5x7)SEVEN'));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            10_931_789_799,
            $this->solver->solvePart2($this->getActualInput(9, 2_016)),
        );
    }
}
