<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\FaturaKayit\FaturaCevapDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaDetayDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaGirisDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaHataDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaIptalCevapDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaIptalHataliKayitDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\IslemDetayDVO;
use ClaimBridge\Medula\Rules\FaturaKayit\FaturaGirisDVORules;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.16.0 — the invoice contract completed (guide §4.3, s.240-246):
 * the invoice input, the invoice response and the cancellation response.
 */
final class FaturaContractDtoTest extends TestCase
{
    /** Tablo 4.3.1.a (s.240), guide order — sixteen columns. */
    private const GIRIS_COLUMNS = [
        'saglikTesisKodu',
        'faturaTarihi',
        'hastaBasvuruNo',
        'faturaRefNo',
        'hizmetDetaylari',
        'yesilKartSevkEdilenBransKodu',
        'yesilKartSevkEdilenTesisKodu',
        'yesilKartSevkEdilenTesisAdi',
        'yesilKartSevkEdilenTakipTipi',
        'yesilKartSevkEdilenAciklama',
        'trafikKazasiOdemeYuzdesi',
        'ilaveUcret',
        'ktsHbysKodu',
        'hastaTelefon',
        'hastaAdres',
        'muvafakatVar',
    ];

    /** Tablo 4.3.1.b (s.241), guide order. */
    private const CEVAP_COLUMNS = [
        'sonucKodu',
        'sonucMesaji',
        'faturaTeslimNo',
        'faturaTutari',
        'hastaBasvuruNo',
        'faturaRefNo',
        'hataliKayitlar',
        'faturaDetaylari',
    ];

    #[Test]
    public function invoice_input_carries_the_sixteen_guide_columns(): void
    {
        $dto = FaturaGirisDVO::fromArray([
            'saglikTesisKodu' => 1,
            'faturaTarihi' => '18.12.2026',
            'hastaBasvuruNo' => 'SYNTHETIC_HASTABASVURUNO_000001',
            'faturaRefNo' => 'SYNTHETIC_FATURA_REF_001',
            'hizmetDetaylari' => [['takipNo' => 'SYNTHETIC_TAKIPNO_000001']],
            'yesilKartSevkEdilenBransKodu' => '0101',
            'yesilKartSevkEdilenTesisKodu' => 'SYNTHETIC_TESIS',
            'yesilKartSevkEdilenTesisAdi' => 'SYNTHETIC_TESIS_ADI',
            'yesilKartSevkEdilenTakipTipi' => 'N',
            'yesilKartSevkEdilenAciklama' => 'SYNTHETIC_ACIKLAMA',
            'trafikKazasiOdemeYuzdesi' => 0,
            'ilaveUcret' => 0,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $array = $dto->toArray();
        $this->assertSame(self::GIRIS_COLUMNS, array_keys($array));
        // The five green-card referral columns the registry had been missing.
        $this->assertSame('0101', $dto->yesilKartSevkEdilenBransKodu);
        $this->assertSame('SYNTHETIC_TESIS_ADI', $array['yesilKartSevkEdilenTesisAdi']);
        $this->assertSame('SYNTHETIC_ACIKLAMA', $array['yesilKartSevkEdilenAciklama']);
        // Columns the request did not carry stay null, never dropped.
        $this->assertNull($array['muvafakatVar']);
    }

    #[Test]
    public function invoice_input_rules_follow_the_guide(): void
    {
        $rules = FaturaGirisDVORules::rules();

        // The guide marks the KTS code "Evet" and the consent flag "Hayir"
        // (mandatory only for uncontracted institutions) on Tablo 4.3.1.a.
        $this->assertSame(['required', 'string'], $rules['ktsHbysKodu'] ?? null);
        $this->assertSame(['nullable', 'string'], $rules['muvafakatVar'] ?? null);
        $this->assertSame(['nullable', 'string', 'max:100'], $rules['hastaAdres'] ?? null);
        $this->assertSame(['nullable', 'string', 'max:10'], $rules['hastaTelefon'] ?? null);
        $this->assertSame(['nullable', 'string'], $rules['yesilKartSevkEdilenAciklama'] ?? null);
    }

    #[Test]
    public function invoice_response_parses_its_detail_rows(): void
    {
        $dto = FaturaCevapDVO::fromArray([
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
            'faturaTeslimNo' => 'SYNTHETIC_FATURATESLIMNO_000001',
            'faturaTutari' => '0',
            'hastaBasvuruNo' => 'SYNTHETIC_HASTABASVURUNO_000001',
            'faturaRefNo' => 'SYNTHETIC_FATURA_REF_001',
            'hataliKayitlar' => [],
            'faturaDetaylari' => [
                [
                    'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
                    'takipToplamTutar' => '0',
                    'islemDetaylari' => [
                        ['islemSiraNo' => 'SYNTHETIC_ISLEMSIRANO_000001', 'islemTutari' => '0'],
                    ],
                ],
            ],
        ]);

        $this->assertSame(self::CEVAP_COLUMNS, array_keys($dto->toArray()));
        $this->assertSame('SYNTHETIC_HASTABASVURUNO_000001', $dto->hastaBasvuruNo);
        $this->assertSame('SYNTHETIC_FATURA_REF_001', $dto->faturaRefNo);
        $this->assertSame([], $dto->hataliKayitlar);

        // Tablo 4.3.1.e: one FaturaDetayDVO row per takip ...
        $rawRow = $dto->faturaDetaylari[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $row = FaturaDetayDVO::fromArray($rawRow);
        $this->assertSame(
            ['takipNo', 'takipToplamTutar', 'islemDetaylari'],
            array_keys($row->toArray()),
        );
        // ... whose operations are IslemDetayDVO rows (Tablo 4.3.1.f).
        $rawLine = $row->islemDetaylari[0] ?? null;
        $this->assertIsArray($rawLine);
        /** @var array<string, mixed> $rawLine */
        $line = IslemDetayDVO::fromArray($rawLine);
        $this->assertSame('SYNTHETIC_ISLEMSIRANO_000001', $line->islemSiraNo);
    }

    #[Test]
    public function cancellation_response_returns_its_errors_as_rows(): void
    {
        $dto = FaturaIptalCevapDVO::fromArray([
            'sonucKodu' => 'SANDBOX_1001',
            'sonucMesaji' => 'Fatura bulunamadi.',
            'hataliKayitlar' => [
                [
                    'hataKodu' => 'SANDBOX_1001',
                    'hataMesaji' => 'Fatura bulunamadi.',
                    'faturaTeslimNo' => 'SYNTHETIC_FATURATESLIMNO_000001',
                ],
            ],
        ]);

        // Tablo 4.3.2.b has three columns; the error columns belong to the
        // row table and are no longer flattened onto the response.
        $this->assertSame(
            ['sonucKodu', 'sonucMesaji', 'hataliKayitlar'],
            array_keys($dto->toArray()),
        );
        $rawRow = $dto->hataliKayitlar[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $row = FaturaIptalHataliKayitDVO::fromArray($rawRow);
        $this->assertSame('SANDBOX_1001', $row->hataKodu);
        $this->assertSame('SYNTHETIC_FATURATESLIMNO_000001', $row->faturaTeslimNo);
    }

    #[Test]
    public function invoice_error_row_dto_round_trips(): void
    {
        $dto = FaturaHataDVO::fromArray([
            'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
            'hataKodu' => '0001',
            'hataMesaji' => 'SYNTHETIC_HATA',
            'hizmetSunucuRefNo' => 'SYNTHETIC_REF_001',
        ]);

        $this->assertSame(
            ['takipNo', 'hataKodu', 'hataMesaji', 'hizmetSunucuRefNo'],
            array_keys($dto->toArray()),
        );
        $this->assertSame('0001', $dto->hataKodu);
    }

    #[Test]
    public function the_placeholder_service_line_dto_is_gone(): void
    {
        // FaturaHizmetDetayDVO was a v0.1 placeholder with no table in
        // edition 3.1.1; the invoice's service lines are HizmetDetayDVO.
        $this->assertFalse(
            class_exists('ClaimBridge\Medula\Dto\FaturaKayit\FaturaHizmetDetayDVO'),
        );
    }
}
