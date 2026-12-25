<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HizmetKayit\DisBilgisiDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\HastaYatisBilgisiDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\MajistralIlacDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\TahlilBilgisiDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\TahlilSonucDVO;
use ClaimBridge\Medula\Enum\AyniFarkliKesi;
use ClaimBridge\Medula\Enum\TahlilTipi;
use ClaimBridge\Medula\Rules\HizmetKayit\DisBilgisiDVORules;
use ClaimBridge\Medula\Rules\HizmetKayit\HastaYatisBilgisiDVORules;
use ClaimBridge\Medula\Rules\HizmetKayit\MajistralIlacDVORules;
use ClaimBridge\Medula\Rules\HizmetKayit\TahlilBilgisiDVORules;
use ClaimBridge\Medula\Rules\HizmetKayit\TahlilSonucDVORules;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.18.0 — the hizmet-kayit columns completed (G67): eight recovered
 * columns and five result columns that move to their own row.
 */
final class HizmetKayitColumnsDtoTest extends TestCase
{
    #[Test]
    public function dental_record_carries_the_four_recovered_columns(): void
    {
        // Tablo 4.2.1.e (s.194-195): twenty-five columns; the incision column
        // is bound to the enum its five printed values match.
        $dto = DisBilgisiDVO::fromArray([
            'sutKodu' => 'SYNTHETIC_SUT_000001',
            'ayniFarkliKesi' => '1',
            'ozelDurum' => '1',
            'disTaahhutNo' => '12',
            'cokluOzelDurum' => ['1', '2'],
            'raporTakipNo' => 'SYNTHETIC_RAPOR_000001',
        ]);

        $this->assertSame(AyniFarkliKesi::from('1'), $dto->ayniFarkliKesi);
        $this->assertSame('1', $dto->toArray()['ayniFarkliKesi']);
        $this->assertSame(12, $dto->disTaahhutNo);
        $this->assertCount(25, $dto->toArray());
        $this->assertSame(
            ['sutKodu', 'ayniFarkliKesi', 'ozelDurum', 'disTaahhutNo', 'cokluOzelDurum', 'raporTakipNo'],
            array_slice(array_keys($dto->toArray()), -6),
        );

        $rules = DisBilgisiDVORules::rules();
        $this->assertSame(['nullable', 'string', 'in:1,2,3,4,5'], $rules['ayniFarkliKesi']);
        // Optional now; mandatory once the commitment system goes live.
        $this->assertSame(['nullable', 'integer'], $rules['disTaahhutNo']);
    }

    #[Test]
    public function magistral_drug_and_stay_carry_their_recovered_columns(): void
    {
        // Tablo 4.2.1.f.1 (s.199): preparatAdet, String(4).
        $drug = MajistralIlacDVO::fromArray(['preparatTuru' => '3', 'preparatAdet' => '2']);

        $this->assertSame('2', $drug->preparatAdet);
        $this->assertSame(
            ['islemSiraNo', 'preparatTuru', 'bolunmusTozTuru', 'preparatAdet', 'ambalajTuru', 'ambalajBoyutu', 'ambalajAdet', 'hamMaddeler', 'eklenenIlaclar'],
            array_keys($drug->toArray()),
        );
        // Required when preparatTuru is 3 or 4 — the condition is the request
        // layer's to apply.
        $this->assertSame(['required', 'string', 'max:4'], MajistralIlacDVORules::rules()['preparatAdet']);

        // Tablo 4.2.1.o (s.234): yatakKodu, String(15).
        $stay = HastaYatisBilgisiDVO::fromArray(['yatakKodu' => 'SYNTHETIC_YATAK_01']);

        $this->assertSame('SYNTHETIC_YATAK_01', $stay->yatakKodu);
        $this->assertSame(['required', 'string', 'max:15'], HastaYatisBilgisiDVORules::rules()['yatakKodu']);
    }

    #[Test]
    public function lab_result_row_carries_the_five_result_columns(): void
    {
        // Tablo 4.2.1.j.1 (s.228-231): the columns had sat on the parent.
        $row = TahlilSonucDVO::fromArray([
            'sonuc' => '+',
            'tahlilTipi' => 'HEM102',
            'birim' => '10^3/uL',
            'sagSol' => 'R',
            'ayniFarkliKesi' => '2',
        ]);

        $this->assertSame(TahlilTipi::from('HEM102'), $row->tahlilTipi);
        $this->assertSame(AyniFarkliKesi::from('2'), $row->ayniFarkliKesi);
        $this->assertSame(
            ['islemSiraNo', 'sonuc', 'tahlilTipi', 'birim', 'sagSol', 'ayniFarkliKesi', 'aciklama'],
            array_keys($row->toArray()),
        );

        // A row of TahlilBilgisiDVO.tahlilSonuclari, sent with the service
        // record — it has a rule class of its own now.
        $rules = TahlilSonucDVORules::rules();
        $this->assertSame(['required', 'string', 'max:15'], $rules['birim']);
        $this->assertSame(['nullable', 'string', 'in:1,2,3,4,5'], $rules['ayniFarkliKesi']);
    }

    #[Test]
    public function lab_test_carries_the_quantity_and_the_result_rows(): void
    {
        // Tablo 4.2.1.j (s.227): the guide prints the quantity "Adet" with a
        // capital first letter, and tahlilSonuclari opens the result rows.
        $dto = TahlilBilgisiDVO::fromArray([
            'Adet' => '1',
            'tahlilSonuclari' => [['sonuc' => '+', 'tahlilTipi' => 'HEM102', 'birim' => '10^3/uL']],
        ]);

        $this->assertSame(1, $dto->Adet);
        $this->assertCount(14, $dto->toArray());
        $this->assertArrayNotHasKey('adet', $dto->toArray());
        foreach (['tahlilTipi', 'birim', 'sagSol', 'aciklama'] as $moved) {
            $this->assertArrayNotHasKey($moved, $dto->toArray());
        }
        $this->assertCount(1, $dto->tahlilSonuclari);

        $rules = TahlilBilgisiDVORules::rules();
        $this->assertSame(['required', 'integer'], $rules['Adet']);
        // The Gerekli cell prints a condition (inpatient, or outpatient
        // EK10C / molecular genetics) — the request layer's to apply.
        $this->assertSame(['nullable', 'array'], $rules['tahlilSonuclari']);
        $this->assertArrayNotHasKey('tahlilTipi', $rules);
    }
}
