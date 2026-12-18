<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HizmetKayit\MajistralHamMaddeDVO;
use ClaimBridge\Medula\Dto\ImzaliRapor\ImzaliRaporDVO;
use ClaimBridge\Medula\Dto\TakipFormu\TakipFormuDiabetEgitimiDVO;
use ClaimBridge\Medula\Enum\HamMaddeBirimi;
use ClaimBridge\Medula\Enum\MajistralHamMadde;
use ClaimBridge\Medula\Rules\HizmetKayit\MajistralHamMaddeDVORules;
use ClaimBridge\Medula\Rules\Rapor\AnalikRaporDVORules;
use ClaimBridge\Medula\Rules\TakipFormu\TakipFormuDiabetEgitimiDVORules;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.17.0 — the attribute audit (G66): two parameter names the guide
 * prints differently, three lengths and four required flags.
 */
final class AttributeAuditDtoTest extends TestCase
{
    #[Test]
    public function raw_material_is_named_as_the_guide_prints_it(): void
    {
        // Tablo 4.2.1.f.1.1 (s.201): the parameter is "majistralHamMadde";
        // "kodu" belongs to the guide's plain-language column.
        $dto = MajistralHamMaddeDVO::fromArray([
            'majistralHamMadde' => '1',
            'miktar' => 2,
            'hamMaddeBirimi' => '1',
        ]);

        $this->assertSame(MajistralHamMadde::from('1'), $dto->majistralHamMadde);
        $this->assertSame(HamMaddeBirimi::from('1'), $dto->hamMaddeBirimi);
        $this->assertSame(
            ['islemSiraNo', 'majistralHamMadde', 'miktar', 'hamMaddeBirimi'],
            array_keys($dto->toArray()),
        );
        $this->assertSame('1', $dto->toArray()['majistralHamMadde']);
        // The name the registry used to carry is gone from the wire shape.
        $this->assertArrayNotHasKey('majistralHamMaddeKodu', $dto->toArray());
    }

    #[Test]
    public function raw_material_rules_follow_the_guide(): void
    {
        $rules = MajistralHamMaddeDVORules::rules();

        $this->assertArrayHasKey('majistralHamMadde', $rules);
        $this->assertArrayNotHasKey('majistralHamMaddeKodu', $rules);
        $this->assertSame('required', $rules['majistralHamMadde'][0]);
        // 1 Gram / 2 Miligram on Tablo 4.2.1.f.1.1; the guide's "String 1"
        // is the one-character code itself.
        $this->assertSame(['required', 'string', 'in:1,2'], $rules['hamMaddeBirimi']);
    }

    #[Test]
    public function group_education_count_is_named_as_the_guide_prints_it(): void
    {
        // Tablo 4.6.1.f (s.319): "grupEgitimiSayisi".
        $dto = TakipFormuDiabetEgitimiDVO::fromArray([
            'bireyselEgitimSayisi' => 1,
            'grupEgitimiSayisi' => 2,
            'dmEgitimiAlmisMi' => 'E',
        ]);

        $this->assertSame(2, $dto->grupEgitimiSayisi);
        $this->assertSame(
            ['bireyselEgitimSayisi', 'grupEgitimiSayisi', 'dmEgitimiAlmisMi'],
            array_keys($dto->toArray()),
        );
        $this->assertArrayNotHasKey('grupEgitimSayisi', $dto->toArray());
        $rules = TakipFormuDiabetEgitimiDVORules::rules();
        $this->assertArrayHasKey('grupEgitimiSayisi', $rules);
        $this->assertArrayNotHasKey('grupEgitimSayisi', $rules);
    }

    #[Test]
    public function return_to_work_date_is_optional_in_the_maternity_report(): void
    {
        // Tablo 4.4.1.f (s.259): "hayır" - mandatory only while the hospital
        // stay continues; the condition is the request layer's to apply.
        $this->assertSame(
            ['nullable', 'string', 'max:10'],
            AnalikRaporDVORules::rules()['isKontTarihi'] ?? null,
        );
    }

    #[Test]
    public function signed_report_objects_stay_parseable(): void
    {
        // Tablo 4.9.7.c (s.343): maluliyetRaporu and engellilikRaporu are
        // required on the response; the objects themselves are optional
        // per report type, so a response may carry them empty.
        $dto = ImzaliRaporDVO::fromArray(['turu' => '1']);

        $this->assertSame(
            ['turu', 'maluliyetRaporu', 'engellilikRaporu', 'tibbiGereklilikRaporu'],
            array_keys($dto->toArray()),
        );
        $this->assertSame([], $dto->maluliyetRaporu);
    }
}
