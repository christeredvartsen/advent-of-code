<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec02::class)]
class Dec02Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        forward 5
        down 5
        forward 8
        up 3
        down 8
        forward 2
    TESTINPUT;

    private Dec02 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec02();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            150,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            1_947_824,
            $this->solver->solvePart1($this->getActualInput(2, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            900,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            1_813_062_561,
            $this->solver->solvePart2($this->getActualInput(2, 2_021)),
        );
    }
}
