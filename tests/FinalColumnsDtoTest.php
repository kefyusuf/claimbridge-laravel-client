<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HastaKabul\KemikIligiIslemDuzeltmeCevapDVO;
use ClaimBridge\Medula\Dto\ImzaliRapor\EngellilikRaporDVO;
use ClaimBridge\Medula\Rules\ImzaliRapor\EngellilikRaporDVORules;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.19.0 — the last candidate columns (G68): four recovered columns;
 * the field audit's candidate list is closed.
 */
final class FinalColumnsDtoTest extends TestCase
{
    #[Test]
    public function correction_response_carries_the_old_operation_code(): void
    {
        // Tablo 4.1.19.b (s.183-184): seven columns, in the guide's order.
        $dto = KemikIligiIslemDuzeltmeCevapDVO::fromArray([
            'hastaTcNo' => 'SYNTHETIC_TC_000001',
            'islemTarihi' => '01.01.2026',
            'islemKodu' => 'SYNTHETIC_SUT_000001',
            'yeniIslemKodu' => 'SYNTHETIC_SUT_000002',
            'bildirimNo' => 7,
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
        ]);

        $this->assertSame('SYNTHETIC_SUT_000001', $dto->islemKodu);
        $this->assertSame(
            ['hastaTcNo', 'islemTarihi', 'islemKodu', 'yeniIslemKodu', 'bildirimNo', 'sonucKodu', 'sonucMesaji'],
            array_keys($dto->toArray()),
        );
    }

    #[Test]
    public function disability_report_requires_its_three_dates(): void
    {
        // Tablo 4.9.1.g (s.333): String 10, Evet, between takipNo and raporNo.
        $dto = EngellilikRaporDVO::fromArray([
            'muracaatTarihi' => '02.01.2026',
            'raporTarihi' => '03.01.2026',
            'raporBitisTarihi' => '03.01.2027',
        ]);

        $this->assertSame('03.01.2026', $dto->raporTarihi);
        $this->assertSame('03.01.2027', $dto->raporBitisTarihi);
        $keys = array_keys($dto->toArray());
        $this->assertCount(30, $keys);
        $this->assertSame(
            ['takipNo', 'muracaatTarihi', 'raporTarihi', 'raporBitisTarihi', 'raporNo'],
            array_slice($keys, 4, 5),
        );

        $rules = EngellilikRaporDVORules::rules();
        foreach (['muracaatTarihi', 'raporTarihi', 'raporBitisTarihi'] as $name) {
            $this->assertSame(['required', 'date', 'max:10'], $rules[$name] ?? null, $name);
        }
    }
}
