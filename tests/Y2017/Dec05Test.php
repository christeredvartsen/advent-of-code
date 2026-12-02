<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec05::class)]
class Dec05Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    0
    3
    0
    1
    -3
    TESTINPUT;

    private Dec05 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec05();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(5, $this->solver->solvePart1($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(356_945, $this->solver->solvePart1($this->getActualInput(5, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(10, $this->solver->solvePart2($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(28_372_145, $this->solver->solvePart2($this->getActualInput(5, 2_017)));
    }
}
