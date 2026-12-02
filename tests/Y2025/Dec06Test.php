<?php declare(strict_types=1);

namespace AoC\Y2025;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec06::class)]
class Dec06Test extends TestCase
{
    use UsesActualInput;

    // Part 2 reads fixed-width columns, so the padding spaces are significant.
    private string $testInput = "123 328  51 64 \n"
        ." 45 64  387 23 \n"
        ."  6 98  215 314\n"
        .'*   +   *   +  ';

    private Dec06 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec06();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            4_277_556,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            4_583_860_641_327,
            $this->solver->solvePart1($this->getActualInput(6, 2_025)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            3_263_827,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            11_602_774_058_280,
            $this->solver->solvePart2($this->getActualInput(6, 2_025)),
        );
    }
}
