<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec14::class)]
class Dec14Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        NNCB

        CH -> B
        HH -> N
        CB -> H
        NH -> C
        HB -> C
        HC -> B
        HN -> C
        NN -> C
        BH -> H
        NC -> B
        NB -> B
        BN -> B
        BB -> N
        BC -> B
        CC -> N
        CN -> C
    TESTINPUT;

    private Dec14 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec14();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            1_588,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            2_988,
            $this->solver->solvePart1($this->getActualInput(14, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            2_188_189_693_529,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            3_572_761_917_024,
            $this->solver->solvePart2($this->getActualInput(14, 2_021)),
        );
    }
}
