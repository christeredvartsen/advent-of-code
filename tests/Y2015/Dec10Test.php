<?php declare(strict_types=1);

namespace AoC\Y2015;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec10::class)]
class Dec10Test extends TestCase
{
    use UsesActualInput;

    private Dec10 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec10();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->markTestSkipped('no example input');
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->markTestSkipped('no example input');
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            360_154,
            $this->solver->solvePart1($this->getActualInput(10, 2_015)),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            5_103_798,
            $this->solver->solvePart2($this->getActualInput(10, 2_015)),
        );
    }
}
