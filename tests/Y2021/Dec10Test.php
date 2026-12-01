<?php declare(strict_types=1);
namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec10::class)]
class Dec10Test extends TestCase
{
    use UsesActualInput;

    private string $testInput = <<<TESTINPUT
        [({(<(())[]>[[{[]{<()<>>
        [(()[<>])]({[<{<<[]>>(
        {([(<{}[<>[]}>{[]{[(<()>
        (((({<>}<{<{<>}{[]{[]{}
        [[<[([]))<([[{}[[()]]]
        [{[{({}]{}}([{[{{{}}([]
        {<[[]]>}<{[{[{[]{()[[[]
        [<(<(<(<{}))><([]([]()
        <{([([[(<>()){}]>(<<{{
        <{([{{}}[<[[[<>{}]]]>[]]
    TESTINPUT;

    private Dec10 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec10();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            26397,
            $this->solver->solvePart1($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            339411,
            $this->solver->solvePart1($this->getActualInput(10, 2021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            288957,
            $this->solver->solvePart2($this->testInput),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            2289754624,
            $this->solver->solvePart2($this->getActualInput(10, 2021)),
        );
    }
}
