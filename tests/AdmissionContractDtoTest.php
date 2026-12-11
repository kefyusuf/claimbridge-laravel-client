<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HastaKabul\HastaBilgileriDVO;
use ClaimBridge\Medula\Dto\HastaKabul\ProvizyonCevapDVO;
use ClaimBridge\Medula\Dto\HastaKabul\ProvizyonGirisDVO;
use ClaimBridge\Medula\Dto\HastaKabul\SigortaliAdliGecmisDVO;
use ClaimBridge\Medula\Dto\HastaKabul\YeniDoganBilgiDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\MalzemeBilgisiDVO;
use ClaimBridge\Medula\Enum\Cinsiyet;
use ClaimBridge\Medula\Enum\DevredilenKurum;
use ClaimBridge\Medula\Enum\ProvizyonTipi;
use ClaimBridge\Medula\Enum\SigortaliTuru;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.14.0 — the admission contract completed (guide Tablo 4.1.1.a-d,
 * s.154-164) and the material row completed (Tablo 4.2.1.h, s.224-226).
 * Column names are guide-verbatim.
 */
final class AdmissionContractDtoTest extends TestCase
{
    /** Tablo 4.1.1.c (s.162-164), guide order. */
    private const HASTA_COLUMNS = [
        'tcKimlikNo',
        'ad',
        'soyad',
        'cinsiyet',
        'dogumTarihi',
        'sigortaliTuru',
        'devredilenKurum',
        'katilimPayindanMuaf',
        'kapsamAdi',
        'ilaveUcrettenMuaf',
    ];

    /** Tablo 4.1.1.b.1 (s.161), guide order. */
    private const HISTORY_COLUMNS = [
        'tckNo',
        'provTipi',
        'provTarihi',
        'vakaTarihi',
        'plakaNo',
        'vakaIl',
        'vakaIlce',
    ];

    /** Columns of Tablo 4.1.1.a the registry had been missing. */
    private const RECOVERED_INPUT_COLUMNS = [
        'yeniDoganBilgisi',
        'yatisBitisTarihi',
        'donorTCKimlikNo',
        'yakinlikKodu',
        'plakaNo',
        'yesilKartSevkEdenTesisKodu',
        'vakaTarihi',
        'kurumSevkTalepNo',
        'maluliyetSevkTarihi',
        'vakaIl',
        'vakaIlce',
    ];

    #[Test]
    public function the_new_dtos_are_synced_from_spec_v0_14_0(): void
    {
        $this->assertTrue(
            class_exists(HastaBilgileriDVO::class),
            'run scripts/sync-dto.mjs to fetch the generated DTO package',
        );
        $this->assertTrue(class_exists(SigortaliAdliGecmisDVO::class));
        $this->assertTrue(class_exists(YeniDoganBilgiDVO::class));
    }

    #[Test]
    public function patient_dto_coerces_enum_bound_columns_and_round_trips(): void
    {
        $dto = HastaBilgileriDVO::fromArray([
            'tcKimlikNo' => 'SYNTHETIC_TC_000000001',
            'ad' => 'SYNTHETIC_AD',
            'soyad' => 'SYNTHETIC_SOYAD',
            'cinsiyet' => 'E',
            'dogumTarihi' => '01.01.1990',
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'katilimPayindanMuaf' => 'H',
            'kapsamAdi' => 'SYNTHETIC_KAPSAM_ADI',
            'ilaveUcrettenMuaf' => 'H',
        ]);

        $this->assertSame(Cinsiyet::from('E'), $dto->cinsiyet);
        $this->assertSame(SigortaliTuru::from('1'), $dto->sigortaliTuru);
        $this->assertSame(DevredilenKurum::from('1'), $dto->devredilenKurum);
        $array = $dto->toArray();
        $this->assertSame(self::HASTA_COLUMNS, array_keys($array));
        $this->assertSame('E', $array['cinsiyet']);
        $this->assertSame('1', $array['sigortaliTuru']);
        $this->assertSame('1', $array['devredilenKurum']);
    }

    #[Test]
    public function forensic_history_dto_round_trips_the_guide_columns(): void
    {
        $dto = SigortaliAdliGecmisDVO::fromArray([
            'tckNo' => 'SYNTHETIC_TC_000000001',
            'provTipi' => 'T',
            'provTarihi' => '10.12.2026',
            'vakaTarihi' => '10.12.2026',
            'plakaNo' => 'SYNTHETIC_PLAKA',
            'vakaIl' => '34',
            'vakaIlce' => 11,
        ]);

        $this->assertSame(ProvizyonTipi::from('T'), $dto->provTipi);
        // A numeric string is cast to the guide's Integer.
        $this->assertSame(34, $dto->vakaIl);
        $this->assertSame(11, $dto->vakaIlce);
        $this->assertSame(self::HISTORY_COLUMNS, array_keys($dto->toArray()));
    }

    #[Test]
    public function newborn_dto_round_trips(): void
    {
        $dto = YeniDoganBilgiDVO::fromArray([
            'dogumTarihi' => '10.12.2026',
            'cocukSira' => '1',
        ]);

        $this->assertSame('10.12.2026', $dto->dogumTarihi);
        $this->assertSame(1, $dto->cocukSira);
        $this->assertSame(
            ['dogumTarihi' => '10.12.2026', 'cocukSira' => 1],
            $dto->toArray(),
        );
    }

    #[Test]
    public function admission_input_dto_round_trips_the_recovered_columns(): void
    {
        $newborn = ['dogumTarihi' => '10.12.2026', 'cocukSira' => 1];
        $dto = ProvizyonGirisDVO::fromArray([
            'saglikTesisKodu' => 1,
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'provizyonTipi' => 'T',
            'tedaviTuru' => 'A',
            'tedaviTipi' => '0',
            'takipTipi' => 'N',
            'vakaTarihi' => '10.12.2026',
            'vakaIl' => '34',
            'vakaIlce' => 11,
            'donorTCKimlikNo' => 'SYNTHETIC_TC_000000002',
            'yatisBitisTarihi' => '01.12.2026',
            'yeniDoganBilgisi' => $newborn,
            'kurumSevkTalepNo' => 'SYNTHETIC_SEVK_TALEP',
            'maluliyetSevkTarihi' => '09.12.2026',
            'plakaNo' => 'SYNTHETIC_PLAKA',
            'yakinlikKodu' => 'SYNTHETIC_YAKINLIK',
            'yesilKartSevkEdenTesisKodu' => 2,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $array = $dto->toArray();
        foreach (self::RECOVERED_INPUT_COLUMNS as $name) {
            $this->assertArrayHasKey($name, $array);
        }
        $this->assertSame(34, $dto->vakaIl);
        $this->assertSame(11, $dto->vakaIlce);
        $this->assertSame(2, $dto->yesilKartSevkEdenTesisKodu);
        $this->assertSame('10.12.2026', $dto->vakaTarihi);
        $this->assertSame($newborn, $dto->yeniDoganBilgisi);
        $this->assertSame('T', $array['provizyonTipi']);
    }

    #[Test]
    public function admission_response_parses_its_patient_composite(): void
    {
        $dto = ProvizyonCevapDVO::fromArray([
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
            'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
            'hastaBilgileri' => [
                'ad' => 'SYNTHETIC_AD',
                'cinsiyet' => 'K',
                'sigortaliTuru' => '2',
                'kapsamAdi' => 'SYNTHETIC_KAPSAM_ADI',
            ],
            'hastaBasvuruNo' => 'SYNTHETIC_BASVURU_000001',
            'sigortaliAdliGecmisi' => [
                ['tckNo' => 'SYNTHETIC_TC_000000001', 'provTipi' => 'T'],
            ],
        ]);

        /** @var array<string, mixed> $rawHasta */
        $rawHasta = $dto->hastaBilgileri;
        $hasta = HastaBilgileriDVO::fromArray($rawHasta);
        $this->assertSame(Cinsiyet::from('K'), $hasta->cinsiyet);
        $this->assertSame(SigortaliTuru::from('2'), $hasta->sigortaliTuru);

        $this->assertCount(1, $dto->sigortaliAdliGecmisi);
        $rawRow = $dto->sigortaliAdliGecmisi[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $this->assertSame(
            'T',
            SigortaliAdliGecmisDVO::fromArray($rawRow)->toArray()['provTipi'],
        );
    }

    #[Test]
    public function material_dto_round_trips_the_recovered_columns(): void
    {
        $dto = MalzemeBilgisiDVO::fromArray([
            'adet' => 1,
            'bransKodu' => '1',
            'drTescilNo' => 'SYNTHETIC_TESCIL',
            'firmaTanimlayiciNo' => 'SYNTHETIC_FIRMA',
            'kdv' => '8',
        ]);

        $this->assertSame('1', $dto->bransKodu);
        $this->assertSame('SYNTHETIC_TESCIL', $dto->drTescilNo);
        $this->assertSame('SYNTHETIC_FIRMA', $dto->firmaTanimlayiciNo);
        $this->assertSame(8, $dto->kdv);
    }
}
