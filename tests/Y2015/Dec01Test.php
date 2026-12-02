<?php declare(strict_types=1);

namespace AoC\Y2015;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec01::class)]
class Dec01Test extends TestCase
{
    use UsesActualInput;

    private Dec01 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec01();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            3,
            $this->solver->solvePart1('(()(()('),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            232,
            $this->solver->solvePart1($this->getActualInput(1, 2_015)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            1,
            $this->solver->solvePart2(')'),
        );

        $this->assertSame(
            5,
            $this->solver->solvePart2('()())'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            1_783,
            $this->solver->solvePart2($this->getActualInput(1, 2_015)),
        );
    }
}
