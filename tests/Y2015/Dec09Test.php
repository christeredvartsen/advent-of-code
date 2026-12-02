<?php declare(strict_types=1);

namespace AoC\Y2015;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec09::class)]
class Dec09Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
    London to Dublin = 464
    London to Belfast = 518
    Dublin to Belfast = 141
    TESTINPUT;

    private Dec09 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec09();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            605,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            251,
            $this->solver->solvePart1($this->getActualInput(9, 2_015)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            982,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            898,
            $this->solver->solvePart2($this->getActualInput(9, 2_015)),
        );
    }
}
