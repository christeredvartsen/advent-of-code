<?php declare(strict_types=1);

namespace AoC\Y2023;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec01::class)]
class Dec01Test extends TestCase
{
    use UsesActualInput;

    private string $testInput1 = <<<TESTINPUT1
        1abc2
        pqr3stu8vwx
        a1b2c3d4e5f
        treb7uchet
    TESTINPUT1;

    private string $testInput2 = <<<TESTINPUT2
        two1nine
        eightwothree
        abcone2threexyz
        xtwone3four
        4nineeightseven2
        zoneight234
        7pqrstsixteen
    TESTINPUT2;

    private Dec01 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec01();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            142,
            $this->solver->solvePart1($this->testInput1),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            54_338,
            $this->solver->solvePart1($this->getActualInput(1, 2_023)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            281,
            $this->solver->solvePart2($this->testInput2),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            53_389,
            $this->solver->solvePart2($this->getActualInput(1, 2_023)),
        );
    }
}
