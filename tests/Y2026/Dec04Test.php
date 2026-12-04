<?php declare(strict_types=1);

namespace AoC\Y2026;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec04::class)]
class Dec04Test extends TestCase
{
    use UsesActualInput;

    public static function part1ExampleProvider(): iterable
    {
        yield ['rgbrgbrgbr', 3];
        yield ['?rv', 2];
        yield ['o??v???y', 5];
        yield ['??bg?v??', 4];
        yield ['??b?????', 1];
        yield ['???', 1];
    }

    #[Group('example')]
    #[DataProvider('part1ExampleProvider')]
    public function testSolvePart1(string $example, int $expected): void
    {
        $this->assertSame($expected, new Dec04()->solvePart1($example));
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(7_971, new Dec04()->solvePart1($this->getActualInput(4, 2_026)));
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(16, new Dec04()->solvePart2(<<<BARCODE
        rro??
        ?g
        ?g???
        ??r?????
        ??g?
        ??
        yy?v?o
        ???v
        b?g??
        ?y??v?or
        ????r?o
        ??
        ?????
        ?r??v?r
        BARCODE,
        ));
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(1_655, new Dec04()->solvePart2($this->getActualInput(4, 2_026)));
    }
}
