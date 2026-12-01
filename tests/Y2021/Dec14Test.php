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
            1588,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            2988,
            $this->solver->solvePart1($this->getActualInput(14, 2021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            2188189693529,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            3572761917024,
            $this->solver->solvePart2($this->getActualInput(14, 2021)),
        );
    }
}
