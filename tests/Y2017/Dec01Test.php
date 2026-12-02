<?php declare(strict_types=1);

namespace AoC\Y2017;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec01::class)]
class Dec01Test extends TestCase
{
    use UsesActualInput;

    private Dec01 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec01();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(3, $this->solver->solvePart1('1122'));
        $this->assertSame(4, $this->solver->solvePart1('1111'));
        $this->assertSame(0, $this->solver->solvePart1('1234'));
        $this->assertSame(9, $this->solver->solvePart1('91212129'));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(1_034, $this->solver->solvePart1($this->getActualInput(1, 2_017)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(6, $this->solver->solvePart2('1212'));
        $this->assertSame(0, $this->solver->solvePart2('1221'));
        $this->assertSame(4, $this->solver->solvePart2('123425'));
        $this->assertSame(12, $this->solver->solvePart2('123123'));
        $this->assertSame(4, $this->solver->solvePart2('12131415'));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(1_356, $this->solver->solvePart2($this->getActualInput(1, 2_017)));
    }
}
