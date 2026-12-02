<?php declare(strict_types=1);

namespace AoC\Y2021;

use AoC\UsesActualInput;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[CoversClass(Dec16::class)]
class Dec16Test extends TestCase
{
    use UsesActualInput;

    private Dec16 $solver;

    protected function setUp(): void
    {
        $this->solver = new Dec16();
    }

    #[Group('example')]
    public function testSolvePart1(): void
    {
        $this->assertSame(
            6,
            $this->solver->solvePart1('D2FE28'),
        );

        $this->assertSame(
            16,
            $this->solver->solvePart1('8A004A801A8002F478'),
        );

        $this->assertSame(
            12,
            $this->solver->solvePart1('620080001611562C8802118E34'),
        );

        $this->assertSame(
            23,
            $this->solver->solvePart1('C0015000016115A2E0802F182340'),
        );

        $this->assertSame(
            31,
            $this->solver->solvePart1('A0016C880162017C3686B18A3D4780'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart1WithActualInput(): void
    {
        $this->assertSame(
            989,
            $this->solver->solvePart1($this->getActualInput(16, 2_021)),
        );
    }

    #[Group('example')]
    public function testSolvePart2(): void
    {
        $this->assertSame(
            3,
            $this->solver->solvePart2('C200B40A82'),
        );

        $this->assertSame(
            54,
            $this->solver->solvePart2('04005AC33890'),
        );

        $this->assertSame(
            7,
            $this->solver->solvePart2('880086C3E88112'),
        );

        $this->assertSame(
            9,
            $this->solver->solvePart2('CE00C43D881120'),
        );

        $this->assertSame(
            1,
            $this->solver->solvePart2('D8005AC2A8F0'),
        );

        $this->assertSame(
            0,
            $this->solver->solvePart2('F600BC2D8F'),
        );

        $this->assertSame(
            0,
            $this->solver->solvePart2('9C005AC2F8F0'),
        );

        $this->assertSame(
            1,
            $this->solver->solvePart2('9C0141080250320F1802104A08'),
        );
    }

    #[Group('actual-input')]
    public function testSolvePart2WithActualInput(): void
    {
        $this->assertSame(
            7_936_430_475_134,
            $this->solver->solvePart2($this->getActualInput(16, 2_021)),
        );
    }
}
