<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HastaKabul\HastaBilgileriDVO;
use ClaimBridge\Medula\Dto\HastaKabul\TakipDVO;
use ClaimBridge\Medula\Dto\HastaKabul\TakipOkuGirisDVO;
use ClaimBridge\Medula\Enum\EvetHayir;
use ClaimBridge\Medula\Enum\IstisnaiHal;
use ClaimBridge\Medula\Enum\ProvizyonTipi;
use ClaimBridge\Medula\Enum\SigortaliTuru;
use ClaimBridge\Medula\Enum\TakipDurumu;
use ClaimBridge\Medula\Enum\TakipTipi;
use ClaimBridge\Medula\Enum\TedaviTipi;
use ClaimBridge\Medula\Enum\TedaviTuru;
use ClaimBridge\Medula\Rules\HastaKabul\TakipOkuGirisDVORules;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.15.0 — the tracking read completed (guide Tablo 4.1.2.a-b,
 * s.164-168). Three parameter names are the guide's own spellings:
 * proviyonTipi, fatutaIptalHakki and HastaBilgileri.
 */
final class TakipReadDtoTest extends TestCase
{
    /** Tablo 4.1.2.b (s.165-168), guide order. */
    private const GUIDE_COLUMNS = [
        'sonucKodu',
        'sonucMesaji',
        'takipNo',
        'ilkTakipNo',
        'takipTarihi',
        'kayitTarihi',
        'tesisKodu',
        'bransKodu',
        'donorTCKimlikNo',
        'hastaBasvuruNo',
        'takipTipi',
        'tedaviTuru',
        'takipDurumu',
        'proviyonTipi',
        'HastaBilgileri',
        'tedaviTipi',
        'faturaTeslimNo',
        'sevkDurumu',
        'yeniDoganDogumTarihi',
        'yeniDoganCocukSiraNo',
        'istisnaiHal',
        'fatutaIptalHakki',
        'faturaTarihi',
        'hastaTelefon',
        'hastaAdres',
        'kurumSevkTalepNo',
        'maluliyetSevkTarihi',
        'ekdsYontemGerekce',
    ];

    /** Columns of Tablo 4.1.2.b the registry had been missing. */
    private const RECOVERED_COLUMNS = [
        'sonucKodu',
        'sonucMesaji',
        'takipTarihi',
        'kayitTarihi',
        'tesisKodu',
        'donorTCKimlikNo',
        'tedaviTuru',
        'proviyonTipi',
        'HastaBilgileri',
        'tedaviTipi',
        'faturaTeslimNo',
        'sevkDurumu',
        'yeniDoganDogumTarihi',
        'yeniDoganCocukSiraNo',
        'istisnaiHal',
        'fatutaIptalHakki',
        'faturaTarihi',
        'hastaTelefon',
        'hastaAdres',
        'kurumSevkTalepNo',
        'maluliyetSevkTarihi',
    ];

    #[Test]
    public function the_read_dtos_are_synced_from_spec_v0_15_0(): void
    {
        $this->assertTrue(
            class_exists(TakipDVO::class),
            'run scripts/sync-dto.mjs to fetch the generated DTO package',
        );
        // Every guide column, in guide order — the seven the registry
        // carried before and the twenty-one recovered ones.
        $this->assertCount(28, self::GUIDE_COLUMNS);
        $this->assertCount(21, self::RECOVERED_COLUMNS);
        $this->assertSame(
            [],
            array_values(array_diff(self::RECOVERED_COLUMNS, self::GUIDE_COLUMNS)),
        );
        $this->assertSame(
            self::GUIDE_COLUMNS,
            array_keys(TakipDVO::fromArray([])->toArray()),
        );
    }

    #[Test]
    public function tracking_record_coerces_enum_bound_columns_and_round_trips(): void
    {
        $dto = TakipDVO::fromArray([
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
            'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
            'takipTarihi' => '11.12.2026',
            'kayitTarihi' => '11.12.2026',
            'tesisKodu' => '1',
            'bransKodu' => '0101',
            'donorTCKimlikNo' => 'SYNTHETIC_TC_000000002',
            'hastaBasvuruNo' => 'SYNTHETIC_HASTABASVURUNO_000001',
            'takipTipi' => 'N',
            'tedaviTuru' => 'A',
            'takipDurumu' => '0',
            'proviyonTipi' => 'T',
            'HastaBilgileri' => ['ad' => 'SYNTHETIC_AD', 'sigortaliTuru' => '2'],
            'tedaviTipi' => '1',
            'faturaTeslimNo' => 'SYNTHETIC_FATURATESLIMNO_000001',
            'sevkDurumu' => 'H',
            'istisnaiHal' => '1',
            'fatutaIptalHakki' => '1',
            'hastaTelefon' => '0000000000',
            'hastaAdres' => 'SYNTHETIC_ADRES',
            'kurumSevkTalepNo' => 'SYNTHETIC_SEVK_TALEP_001',
            'maluliyetSevkTarihi' => '09.12.2026',
            'ekdsYontemGerekce' => '10',
        ]);

        $this->assertSame(TakipTipi::from('N'), $dto->takipTipi);
        $this->assertSame(TedaviTuru::from('A'), $dto->tedaviTuru);
        $this->assertSame(TakipDurumu::from('0'), $dto->takipDurumu);
        $this->assertSame(ProvizyonTipi::from('T'), $dto->proviyonTipi);
        $this->assertSame(TedaviTipi::from('1'), $dto->tedaviTipi);
        $this->assertSame(EvetHayir::from('H'), $dto->sevkDurumu);
        $this->assertSame(IstisnaiHal::from('1'), $dto->istisnaiHal);
        // Numeric strings are cast to the guide's Integer.
        $this->assertSame(1, $dto->tesisKodu);
        $this->assertSame(1, $dto->fatutaIptalHakki);

        $array = $dto->toArray();
        $this->assertSame(self::GUIDE_COLUMNS, array_keys($array));
        $this->assertSame('T', $array['proviyonTipi']);
        $this->assertSame('H', $array['sevkDurumu']);
        // Columns the response did not carry stay null, never dropped.
        $this->assertNull($array['ilkTakipNo']);
        $this->assertArrayHasKey('ilkTakipNo', $array);
    }

    #[Test]
    public function patient_composite_rides_under_the_guide_s_capital_letter_key(): void
    {
        $dto = TakipDVO::fromArray([
            'HastaBilgileri' => [
                'tcKimlikNo' => 'SYNTHETIC_TC_000000001',
                'sigortaliTuru' => '2',
            ],
        ]);

        /** @var array<string, mixed> $rawHasta */
        $rawHasta = $dto->HastaBilgileri;
        $hasta = HastaBilgileriDVO::fromArray($rawHasta);
        $this->assertSame(SigortaliTuru::from('2'), $hasta->sigortaliTuru);

        $array = $dto->toArray();
        // The wire key is the guide's spelling — the admission response's
        // lowercase hastaBilgileri (Tablo 4.1.1.b) is not repeated.
        $this->assertArrayHasKey('HastaBilgileri', $array);
        $this->assertArrayNotHasKey('hastaBilgileri', $array);
        $this->assertSame(['tcKimlikNo', 'sigortaliTuru'], array_keys($rawHasta));
    }

    #[Test]
    public function read_input_carries_the_treatment_type_update_column(): void
    {
        $dto = TakipOkuGirisDVO::fromArray([
            'saglikTesisKodu' => 1,
            'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
            'yeniTedaviTipi' => '1',
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        // A numeric string is cast to the guide's Integer.
        $this->assertSame(1, $dto->yeniTedaviTipi);
        $this->assertSame(
            ['saglikTesisKodu', 'takipNo', 'yeniTedaviTipi', 'ktsHbysKodu'],
            array_keys($dto->toArray()),
        );
    }

    #[Test]
    public function read_input_rules_keep_the_update_column_optional(): void
    {
        $rules = TakipOkuGirisDVORules::rules();

        // Optional for the read (guide: Hayir); the treatment-type update
        // sends it — its own request layer makes it required.
        $this->assertSame(['nullable', 'integer'], $rules['yeniTedaviTipi'] ?? null);
        $this->assertSame(['required', 'integer'], $rules['saglikTesisKodu'] ?? null);
    }
}
