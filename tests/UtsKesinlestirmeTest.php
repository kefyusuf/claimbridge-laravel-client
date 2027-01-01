<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Client\ClaimSession;
use ClaimBridge\Medula\Client\FakeTransport;
use ClaimBridge\Medula\Client\MedulaClient;
use ClaimBridge\Medula\Client\PayloadValidationException;
use ClaimBridge\Medula\Dto\FaturaKayit\UtsKesinlestirmeKayitCevapDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\UTSKesinlestirmeKayitDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\UtsKesinlestirmeKayitGirisDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\UTSKesinlestirmeKayitMalzemeDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\UtsKesinlestirmeSorguCevapDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\MalzemeBilgisiDVO;
use ClaimBridge\Medula\Enum\UtsKesinlestirmeDurum;
use ClaimBridge\Medula\Rules\FaturaKayit\UtsKesinlestirmeIptalGirisDVORules;
use ClaimBridge\Medula\Rules\FaturaKayit\UtsKesinlestirmeKayitGirisDVORules;
use ClaimBridge\Medula\Rules\FaturaKayit\UTSKesinlestirmeKayitMalzemeDVORules;
use ClaimBridge\Medula\Rules\HizmetKayit\MalzemeBilgisiDVORules;
use ClaimBridge\Medula\Spec\Bundle;
use ClaimBridge\Medula\Spec\BundleLoader;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.20.0 — the ÜTS kesinleştirme methods (G70): the confirmation,
 * the query and the cancellation of the unit-tracked materials the ÜTS was
 * notified about (guide s.246-249), and the three tracking columns the
 * guide states for a material line (s.48).
 */
final class UtsKesinlestirmeTest extends TestCase
{
    private const CONFIRM = 'medula.hastane.fatura-kayit.uts-kullanim-kesinlestirme';

    private const QUERY = 'medula.hastane.fatura-kayit.uts-kullanim-kesinlestirme-sorgu';

    private const CANCEL = 'medula.hastane.fatura-kayit.uts-kullanim-kesinlestirme-iptal';

    /** Tablo 4.2.5.c (s.248), guide order — eight columns. */
    private const KAYIT_COLUMNS = [
        'kullanimBildirimID',
        'saglikTesisKodu',
        'TCKimlikNo',
        'seriNo',
        'lotNo',
        'hizmetSunucuReferansNo',
        'takipNo',
        'durum',
    ];

    /** One query row the way the sandbox answers it before a confirmation. */
    private const KAYIT_ROW = [
        'kullanimBildirimID' => 'SYNTHETIC_KULLANIM_BILDIRIM_000001',
        'saglikTesisKodu' => 1,
        'TCKimlikNo' => 'SYNTHETIC_TC_000000001',
        'seriNo' => 'SYNTHETIC_SERI_000001',
        'lotNo' => 'SYNTHETIC_LOT_000001',
        'hizmetSunucuReferansNo' => 'SYNTHETIC_MALZEME_REF_000001',
        'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
        'durum' => 'H',
    ];

    #[Test]
    public function the_bundle_carries_the_three_methods_with_their_contracts(): void
    {
        $contracts = [
            self::CONFIRM => ['UtsKesinlestirmeKayitGirisDVO', 'UtsKesinlestirmeKayitCevapDVO'],
            self::QUERY => ['UtsKesinlestirmeSorguGirisDVO', 'UtsKesinlestirmeSorguCevapDVO'],
            self::CANCEL => ['UtsKesinlestirmeIptalGirisDVO', 'UtsKesinlestirmeIptalCevapDVO'],
        ];

        foreach ($contracts as $methodId => [$inputDvo, $outputDvo]) {
            $method = $this->method($methodId);
            $contract = $method['contract'] ?? null;
            $this->assertIsArray($contract, $methodId);
            $this->assertSame($inputDvo, $contract['inputDvo'] ?? null, $methodId);
            $this->assertSame($outputDvo, $contract['outputDvo'] ?? null, $methodId);
            $this->assertSame(
                ['supported' => true, 'defaultScenario' => null],
                $method['sandbox'] ?? null,
                $methodId,
            );
        }
    }

    #[Test]
    public function the_four_result_codes_are_values_of_the_result_code_enum(): void
    {
        // Error catalog s.43-44: 0963 invoice before confirmation, 0964 data
        // differing from the notification, 0965 missing notification number,
        // 0966 notification sent with another service line.
        $enum = $this->bundle()->enumById('sonuc-kodu');
        $this->assertIsArray($enum);
        $values = $enum['values'] ?? null;
        $this->assertIsArray($values);
        $this->assertSame(
            ['0963', '0964', '0965', '0966'],
            array_values(array_filter(
                array_column($values, 'code'),
                static fn (mixed $code): bool => in_array($code, ['0963', '0964', '0965', '0966'], true),
            )),
        );
    }

    #[Test]
    public function the_confirmation_input_carries_its_rows_in_the_guide_order(): void
    {
        // Tablo 4.2.4.b (s.246-247) prints the service-line reference first.
        $row = UTSKesinlestirmeKayitMalzemeDVO::fromArray([
            'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
            'hizmetSunucuRefNo' => 'SYNTHETIC_MALZEME_REF_000001',
        ]);
        $this->assertSame(['hizmetSunucuRefNo', 'takipNo'], array_keys($row->toArray()));
        $this->assertSame('SYNTHETIC_MALZEME_REF_000001', $row->hizmetSunucuRefNo);

        $dto = UtsKesinlestirmeKayitGirisDVO::fromArray([
            'saglikTesisKodu' => 1,
            'utsKesinlestirmeKayitMalzemeDVO' => [$row->toArray()],
        ]);
        $array = $dto->toArray();
        $this->assertSame(
            ['saglikTesisKodu', 'utsKesinlestirmeKayitMalzemeDVO'],
            array_keys($array),
        );
        $this->assertSame(
            [['hizmetSunucuRefNo' => 'SYNTHETIC_MALZEME_REF_000001', 'takipNo' => 'SYNTHETIC_TAKIPNO_000001']],
            $array['utsKesinlestirmeKayitMalzemeDVO'] ?? null,
        );
    }

    #[Test]
    public function the_request_rules_follow_the_guide(): void
    {
        $this->assertSame(
            [
                'saglikTesisKodu' => ['required', 'integer'],
                'utsKesinlestirmeKayitMalzemeDVO' => ['required', 'array'],
            ],
            UtsKesinlestirmeKayitGirisDVORules::rules(),
        );
        $this->assertSame(
            [
                'hizmetSunucuRefNo' => ['required', 'string'],
                'takipNo' => ['required', 'string'],
            ],
            UTSKesinlestirmeKayitMalzemeDVORules::rules(),
        );
        // Tablo 4.2.6.a: the notification number is 36 characters at most.
        $this->assertSame(
            [
                'saglikTesisKodu' => ['required', 'integer'],
                'kullanimBildirimID' => ['required', 'string', 'max:36'],
            ],
            UtsKesinlestirmeIptalGirisDVORules::rules(),
        );
    }

    #[Test]
    public function the_query_response_parses_its_rows_and_the_state_enum(): void
    {
        $dto = UtsKesinlestirmeSorguCevapDVO::fromArray([
            'sonucKodu' => '0000',
            'sonucMesaji' => 'Islem basari ile tamamlandi.',
            'utsKesinlestirmeKayitDVO' => [self::KAYIT_ROW],
        ]);
        $this->assertSame(
            ['sonucKodu', 'sonucMesaji', 'utsKesinlestirmeKayitDVO'],
            array_keys($dto->toArray()),
        );

        $rows = $dto->utsKesinlestirmeKayitDVO;
        $this->assertCount(1, $rows);
        $raw = $rows[0] ?? null;
        $this->assertIsArray($raw);
        /** @var array<string, mixed> $raw */
        $row = UTSKesinlestirmeKayitDVO::fromArray($raw);
        // Eight columns; the identity column keeps the guide's capital T.
        $this->assertSame(self::KAYIT_COLUMNS, array_keys($row->toArray()));
        $this->assertSame(UtsKesinlestirmeDurum::from('H'), $row->durum);
        $this->assertSame('SYNTHETIC_TC_000000001', $row->TCKimlikNo);
        $this->assertSame(self::KAYIT_ROW, $row->toArray());

        // Tablo 4.2.5.c: E = kesinleştirilmiş ürün, H = kesinleştirilmemiş
        // ürün — fromArray resolves the code, toArray gives it back.
        $confirmed = UTSKesinlestirmeKayitDVO::fromArray(array_replace(self::KAYIT_ROW, ['durum' => 'E']));
        $this->assertSame(UtsKesinlestirmeDurum::KesinlestirilmisUrun, $confirmed->durum);
        $this->assertSame(
            array_replace(self::KAYIT_ROW, ['durum' => 'E']),
            $confirmed->toArray(),
        );
    }

    #[Test]
    public function a_material_line_carries_the_three_tracking_columns(): void
    {
        $dto = MalzemeBilgisiDVO::fromArray([
            'hizmetSunucuRefNo' => 'SYNTHETIC_MALZEME_REF_000001',
            'seriNo' => 'SYNTHETIC_SERI_000001',
            'lotNo' => 'SYNTHETIC_LOT_000001',
            'kullanimBildirimID' => 'SYNTHETIC_KULLANIM_BILDIRIM_000001',
        ]);
        $keys = array_keys($dto->toArray());
        // Guide s.48: the three columns were added to the material line; the
        // line's table (4.2.1.h) prints only bayiNo, so they follow it.
        $at = array_search('bayiNo', $keys, true);
        $this->assertIsInt($at);
        $this->assertSame(
            ['bayiNo', 'seriNo', 'lotNo', 'kullanimBildirimID'],
            array_slice($keys, $at, 4),
        );
        $this->assertSame('SYNTHETIC_KULLANIM_BILDIRIM_000001', $dto->kullanimBildirimID);
        $rules = MalzemeBilgisiDVORules::rules();
        $this->assertSame(['nullable', 'string', 'max:36'], $rules['kullanimBildirimID'] ?? null);
    }

    #[Test]
    public function the_identity_columns_are_sensitive_and_recommend_synthetic_values(): void
    {
        $columns = [
            ['UtsKesinlestirmeSorguGirisDVO', 'tckNo'],
            ['UTSKesinlestirmeKayitDVO', 'TCKimlikNo'],
        ];

        foreach ($columns as [$dvoId, $name]) {
            $field = $this->field($dvoId, $name);
            $this->assertTrue(($field['sensitive'] ?? null) === true, "{$dvoId}.{$name}");
            $this->assertTrue(
                ($field['syntheticOnlyRecommended'] ?? null) === true,
                "{$dvoId}.{$name}",
            );
        }
    }

    #[Test]
    public function a_confirmation_without_material_rows_fails_validation_before_the_transport(): void
    {
        $transport = new FakeTransport([]);
        $client = new MedulaClient($transport, $this->bundle());

        try {
            $client->call(self::CONFIRM, ['saglikTesisKodu' => 1]);
            $this->fail('a confirmation without material rows must not reach the transport');
        } catch (PayloadValidationException $e) {
            $this->assertSame('utsKesinlestirmeKayitMalzemeDVO', $e->missingFieldPath);
        }

        $this->assertSame([], $transport->recordedCalls());
    }

    #[Test]
    public function the_session_calls_the_three_methods_and_parses_the_failed_rows(): void
    {
        $failedRow = [
            'hataKodu' => 'SANDBOX_5001',
            'hataMesaji' => 'Kayitli malzeme bulunamadi - SYNTHETIC_MALZEME_REF_000002',
            'hizmetSunucuRefNo' => 'SYNTHETIC_MALZEME_REF_000002',
        ];
        $transport = new FakeTransport([
            self::CONFIRM => [
                'sonucKodu' => 'SANDBOX_5001',
                'sonucMesaji' => 'Kayitli malzeme bulunamadi - SYNTHETIC_MALZEME_REF_000002',
                'hataliIslemBilgisiDVO' => [$failedRow],
            ],
            self::QUERY => [
                'sonucKodu' => '0000',
                'sonucMesaji' => 'Islem basari ile tamamlandi.',
                'utsKesinlestirmeKayitDVO' => [self::KAYIT_ROW],
            ],
            self::CANCEL => [
                // Guide s.43, code 0966.
                'sonucKodu' => '0966',
                'sonucMesaji' => 'Göndermiş olduğunuz kullanım bildirimi, hizmet sunucu referans '
                    .'numarası SYNTHETIC_MALZEME_REF_000002 olan işlem ile beraber gönderilmiştir. '
                    .'Önce bu işlemi silmelisiniz.',
            ],
        ]);
        $bundle = $this->bundle();
        $session = new ClaimSession(new MedulaClient($transport, $bundle), $bundle);

        $rejected = $session->call(self::CONFIRM, [
            'saglikTesisKodu' => 1,
            'utsKesinlestirmeKayitMalzemeDVO' => [[
                'takipNo' => 'SYNTHETIC_TAKIPNO_000001',
                'hizmetSunucuRefNo' => 'SYNTHETIC_MALZEME_REF_000002',
            ]],
        ]);
        $this->assertSame('SANDBOX_5001', $rejected->sonucKodu);
        $this->assertFalse($rejected->isSuccess());
        // Tablo 4.2.4.c: one failed-service row per requested line (4.2.1.n).
        $cevap = UtsKesinlestirmeKayitCevapDVO::fromArray($rejected->raw());
        $this->assertSame([$failedRow], $cevap->hataliIslemBilgisiDVO);

        $queried = $session->call(self::QUERY, [
            'saglikTesisKodu' => 1,
            'tckNo' => 'SYNTHETIC_TC_000000001',
        ]);
        $this->assertSame('0000', $queried->sonucKodu);
        $rows = $queried->raw()['utsKesinlestirmeKayitDVO'] ?? null;
        $this->assertIsArray($rows);
        $this->assertSame([self::KAYIT_ROW], $rows);

        $cancelled = $session->call(self::CANCEL, [
            'saglikTesisKodu' => 1,
            'kullanimBildirimID' => 'SYNTHETIC_KULLANIM_BILDIRIM_000001',
        ]);
        $this->assertSame('0966', $cancelled->sonucKodu);
        $this->assertFalse($cancelled->isSuccess());

        $this->assertSame(
            [self::CONFIRM, self::QUERY, self::CANCEL],
            array_column($transport->recordedCalls(), 'methodId'),
        );
    }

    private function bundle(): Bundle
    {
        return BundleLoader::load(__DIR__.'/../resources/bundle.json');
    }

    /** @return array<string, mixed> */
    private function method(string $methodId): array
    {
        $method = $this->bundle()->methodById($methodId);
        $this->assertIsArray($method, $methodId);

        /** @var array<string, mixed> $method */
        return $method;
    }

    /** @return array<string, mixed> */
    private function field(string $dvoId, string $name): array
    {
        $dvo = $this->bundle()->dvoById($dvoId);
        $this->assertIsArray($dvo, $dvoId);
        $fields = $dvo['fields'] ?? null;
        $this->assertIsArray($fields, $dvoId);

        foreach ($fields as $field) {
            if (is_array($field) && ($field['name'] ?? null) === $name) {
                /** @var array<string, mixed> $field */
                return $field;
            }
        }

        $this->fail("{$dvoId}.{$name} must exist");
    }
}
