<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec03::class)]
class Dec03Test extends TestCase
{
    use UsesActualInput;

    private Dec03 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec03();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(0, $this->solver->solvePart1('1'));
        $this->assertSame(3, $this->solver->solvePart1('12'));
        $this->assertSame(2, $this->solver->solvePart1('23'));
        $this->assertSame(31, $this->solver->solvePart1('1024'));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(326, $this->solver->solvePart1($this->getActualInput(3, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->markTestSkipped('no example input');
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(363_010, $this->solver->solvePart2($this->getActualInput(3, 2_017)));
    }
}
