<?php declare(strict_types=1);

namespace AoC\Y2016;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec06::class)]
class Dec06Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    eedadn
    drvtee
    eandsr
    raavrd
    atevrs
    tsrnev
    sdttsa
    rasrtv
    nssdts
    ntnada
    svetve
    tesnvt
    vntsnd
    vrdear
    dvrsen
    enarar
    TESTINPUT;

    private Dec06 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec06();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            'easter',
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            'agmwzecr',
            $this->solver->solvePart1($this->getActualInput(6, 2_016)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            'advent',
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            'owlaxqvq',
            $this->solver->solvePart2($this->getActualInput(6, 2_016)),
        );
    }
}
