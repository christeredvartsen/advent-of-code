<?php declare(strict_types=1);

namespace AoC\Y2015;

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
        $this->assertSame(
            58,
            $this->solver->solvePart1('2x3x4'),
        );

        $this->assertSame(
            43,
            $this->solver->solvePart1('1x1x10'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            1_588_178,
            $this->solver->solvePart1($this->getActualInput(2, 2_015)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            34,
            $this->solver->solvePart2('2x3x4'),
        );

        $this->assertSame(
            14,
            $this->solver->solvePart2('1x1x10'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            3_783_758,
            $this->solver->solvePart2($this->getActualInput(2, 2_015)),
        );
    }
}
