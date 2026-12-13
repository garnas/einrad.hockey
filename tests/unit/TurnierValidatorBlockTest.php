<?php

namespace unit;

use App\Team\Entity\Team;
use App\Turnier\Entity\Turnier;
use App\Turnier\Service\TurnierValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Prüft die Kombinationen aus Turnierart und Turnierblock, die der Ligaausschuss
 * in lc_turnier_bearbeiten.php getrennt auswählen kann.
 */
class TurnierValidatorBlockTest extends TestCase
{
    private const AUSRICHTER_BLOCK = 'BC';

    protected function setUp(): void
    {
        $_SESSION['messages'] = [];
    }

    public static function provideHasValidBlock(): array
    {
        return [
            // Blockeigenes Turnier: nur der Ausrichterblock
            'I im Ausrichterblock' => ['I', 'BC', true],
            'I in anderem Block' => ['I', 'CD', false],
            'I in erweitertem Block' => ['I', 'BCD', false],
            'I ohne Block' => ['I', null, false],

            // Blockhöheres Turnier: nur Blöcke über dem Ausrichterblock
            'II einen Block höher' => ['II', 'AB', true],
            'II zwei Blöcke höher' => ['II', 'A', true],
            'II im Ausrichterblock' => ['II', 'BC', false],
            'II in niedrigerem Block' => ['II', 'CD', false],
            'II ohne Block' => ['II', null, false],

            // Fixiert, Abschluss und Spaß: jeder Turnierblock oder kein Block
            'fixed in fremdem Block' => ['fixed', 'EF', true],
            'fixed in erweitertem Block' => ['fixed', 'ABCDEF', true],
            'fixed ohne Block' => ['fixed', null, true],
            'fixed in unbekanntem Block' => ['fixed', 'XY', false],
            'final ohne Block' => ['final', null, true],
            'final mit Block' => ['final', 'A', true],
            'spass ohne Block' => ['spass', null, true],
            'spass in unbekanntem Block' => ['spass', 'XY', false],
        ];
    }

    #[DataProvider('provideHasValidBlock')]
    public function testHasValidBlock(string $art, ?string $block, bool $expected): void
    {
        $turnier = $this->turnier($art, $block);

        $this->assertSame($expected, (new TurnierValidator($turnier))->hasValidBlock());
    }

    public function testUngueltigeKombinationErzeugtFehlermeldung(): void
    {
        $turnier = $this->turnier('I', 'A');

        (new TurnierValidator($turnier))->hasValidBlock();

        $this->assertCount(1, $_SESSION['messages']);
        $this->assertSame('error', $_SESSION['messages'][0]['type']);
        $this->assertStringContainsString('passen nicht zusammen', $_SESSION['messages'][0]['text']);
    }

    private function turnier(string $art, ?string $block): Turnier
    {
        // Team::getBlock() liest aus der Rangtabelle (DB), daher wird der Ausrichter gestubbt.
        $ausrichter = $this->createStub(Team::class);
        $ausrichter->method('getBlock')->willReturn(self::AUSRICHTER_BLOCK);
        $ausrichter->method('getName')->willReturn('Ausrichter');

        return (new Turnier())
            ->setAusrichter($ausrichter)
            ->setArt($art)
            ->setBlock($block);
    }
}
