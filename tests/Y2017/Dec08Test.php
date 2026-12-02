<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec08::class)]
class Dec08Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    b inc 5 if a > 1
    a inc 1 if b < 5
    c dec -10 if a >= 1
    c inc -20 if c == 10
    TESTINPUT;

    private Dec08 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec08();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(1, $this->solver->solvePart1($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(5_966, $this->solver->solvePart1($this->getActualInput(8, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(10, $this->solver->solvePart2($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(6_347, $this->solver->solvePart2($this->getActualInput(8, 2_017)));
    }
}
