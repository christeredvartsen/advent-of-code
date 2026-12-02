<?php declare(strict_types=1);

namespace AoC\Y2015;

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
        $this->assertSame(
            2,
            $this->solver->solvePart1('>'),
        );

        $this->assertSame(
            4,
            $this->solver->solvePart1('^>v<'),
        );

        $this->assertSame(
            2,
            $this->solver->solvePart1('^v^v^v^v^v'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            2_565,
            $this->solver->solvePart1($this->getActualInput(3, 2_015)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            3,
            $this->solver->solvePart2('^v'),
        );

        $this->assertSame(
            3,
            $this->solver->solvePart2('^>v<'),
        );

        $this->assertSame(
            11,
            $this->solver->solvePart2('^v^v^v^v^v'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            2_639,
            $this->solver->solvePart2($this->getActualInput(3, 2_015)),
        );
    }
}
