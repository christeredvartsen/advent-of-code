<?php declare(strict_types=1);

namespace AoC\Y2016;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec07::class)]
class Dec07Test extends TestCase
{
    use UsesActualInput;

    private string $testInputForPart1 = <<<TESTINPUT
    abba[mnop]qrst
    abcd[bddb]xyyx
    aaaa[qwer]tyui
    ioxxoj[asdfgh]zxcvbn
    TESTINPUT;

    private string $testInputForPart2 = <<<TESTINPUT
    aba[bab]xyz
    xyx[xyx]xyx
    aaa[kek]eke
    zazbz[bzb]cdb
    TESTINPUT;

    private Dec07 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec07();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            2,
            $this->solver->solvePart1($this->testInputForPart1),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            115,
            $this->solver->solvePart1($this->getActualInput(7, 2_016)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            3,
            $this->solver->solvePart2($this->testInputForPart2),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            231,
            $this->solver->solvePart2($this->getActualInput(7, 2_016)),
        );
    }
}
