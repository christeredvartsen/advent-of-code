<?php declare(strict_types=1);

namespace AoC\Y2015;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec06::class)]
class Dec06Test extends TestCase
{
    use UsesActualInput;

    private Dec06 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec06();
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
            543_903,
            $this->solver->solvePart1($this->getActualInput(6, 2_015)),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            14_687_245,
            $this->solver->solvePart2($this->getActualInput(6, 2_015)),
        );
    }
}
