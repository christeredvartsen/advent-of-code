<?php declare(strict_types=1);

namespace AoC\Y2015;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec08::class)]
class Dec08Test extends TestCase
{
    use UsesActualInput;

    private Dec08 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec08();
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
            1_350,
            $this->solver->solvePart1($this->getActualInput(8, 2_015)),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            2_085,
            $this->solver->solvePart2($this->getActualInput(8, 2_015)),
        );
    }
}
