<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HastaKabul\EKDSBelgeGerekenTakipDVO;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.13.0 row DVO behind the ekdsBelgeGerekenTakipSorgu response
 * (guide Tablo 4.1.22.c, s.188): thirteen guide columns, two of them
 * integer, and each row carrying its own result pair. Column names are
 * guide-verbatim — the identity columns use the "TCKimlikNo" spelling.
 */
final class EkdsRowDtoTest extends TestCase
{
    /** Tablo 4.1.22.c, guide order. */
    private const GUIDE_COLUMNS = [
        'siraNo',
        'dogrulananTCKimlikNo',
        'dogrulamaSaati',
        'dogrulamaTarihi',
        'araciTCKimlikNo',
        'dogrulayanTCKimlikNo',
        'dogrulamaYontemi',
        'brans',
        'takipReceteNo',
        'evrakID',
        'bkdsBelgeYuklendi',
        'sonucKodu',
        'sonucMesaji',
    ];

    /** @return array<string, mixed> */
    private function row(): array
    {
        return [
            'siraNo' => '1',
            'dogrulananTCKimlikNo' => 'SYNTHETIC_TC_000000001',
            'dogrulamaSaati' => '10:30',
            'dogrulamaTarihi' => '01.12.2026',
            'araciTCKimlikNo' => 'SYNTHETIC_TC_000000002',
            'dogrulayanTCKimlikNo' => 'SYNTHETIC_TC_000000003',
            'dogrulamaYontemi' => 'SYNTHETIC_EKDS_YONTEMI',
            'brans' => '1',
            'takipReceteNo' => 'SYNTHETIC_TAKIPNO_000001',
            'evrakID' => 202611,
            'bkdsBelgeYuklendi' => 'SYNTHETIC_EKDS_BELGE_DURUMU',
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
        ];
    }

    #[Test]
    public function the_row_dto_is_synced_from_spec_v0_13_0(): void
    {
        $this->assertTrue(
            class_exists(EKDSBelgeGerekenTakipDVO::class),
            'run scripts/sync-dto.mjs to fetch the generated DTO package',
        );
    }

    #[Test]
    public function fromarray_keeps_the_guide_column_types(): void
    {
        $dto = EKDSBelgeGerekenTakipDVO::fromArray($this->row());

        // siraNo arrives as a numeric string and is cast to the guide's Integer.
        $this->assertSame(1, $dto->siraNo);
        $this->assertSame(202611, $dto->evrakID);
        $this->assertSame('SYNTHETIC_TC_000000001', $dto->dogrulananTCKimlikNo);
        $this->assertSame('10:30', $dto->dogrulamaSaati);
        $this->assertSame('0000', $dto->sonucKodu);
    }

    #[Test]
    public function toarray_round_trips_exactly_the_guide_columns(): void
    {
        $array = EKDSBelgeGerekenTakipDVO::fromArray($this->row())->toArray();

        $this->assertSame(self::GUIDE_COLUMNS, array_keys($array));
        $this->assertSame(202611, $array['evrakID']);
        $this->assertSame('SYNTHETIC_EKDS_BELGE_DURUMU', $array['bkdsBelgeYuklendi']);
    }

    #[Test]
    public function non_numeric_integer_columns_coerce_to_null(): void
    {
        $row = $this->row();
        $row['siraNo'] = 'not-a-number';

        $dto = EKDSBelgeGerekenTakipDVO::fromArray($row);

        $this->assertNull($dto->siraNo);
    }

    #[Test]
    public function an_empty_payload_leaves_every_column_null(): void
    {
        $dto = EKDSBelgeGerekenTakipDVO::fromArray([]);

        $this->assertSame(
            array_fill_keys(self::GUIDE_COLUMNS, null),
            $dto->toArray(),
        );
    }
}
