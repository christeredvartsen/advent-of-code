<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec07::class)]
class Dec07Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    pbga (66)
    xhth (57)
    ebii (61)
    havc (66)
    ktlj (57)
    fwft (72) -> ktlj, cntj, xhth
    qoyq (66)
    padx (45) -> pbga, havc, qoyq
    tknk (41) -> ugml, padx, fwft
    jptl (61)
    ugml (68) -> gyxo, ebii, jptl
    gyxo (61)
    cntj (57)
    TESTINPUT;

    private Dec07 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec07();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame('tknk', $this->solver->solvePart1($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame('mwzaxaj', $this->solver->solvePart1($this->getActualInput(7, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(60, $this->solver->solvePart2($this->testInput));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(1_219, $this->solver->solvePart2($this->getActualInput(7, 2_017)));
    }
}
