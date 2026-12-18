<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests\Integration;

use ClaimBridge\Medula\Client\ClaimSession;
use ClaimBridge\Medula\Client\MedulaClient;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaCevapDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaDetayDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaIptalCevapDVO;
use ClaimBridge\Medula\Dto\FaturaKayit\FaturaIptalHataliKayitDVO;
use ClaimBridge\Medula\Dto\HastaKabul\EKDSBelgeGerekenTakipCevapDVO;
use ClaimBridge\Medula\Dto\HastaKabul\EKDSBelgeGerekenTakipDVO;
use ClaimBridge\Medula\Dto\HastaKabul\HastaBilgileriDVO;
use ClaimBridge\Medula\Dto\HastaKabul\ProvizyonCevapDVO;
use ClaimBridge\Medula\Dto\HastaKabul\TakipDVO;
use ClaimBridge\Medula\Dto\HizmetKayit\HizmetKayitCevapDVO;
use ClaimBridge\Medula\Enum\DevredilenKurum;
use ClaimBridge\Medula\Enum\ProvizyonTipi;
use ClaimBridge\Medula\Enum\SigortaliTuru;
use ClaimBridge\Medula\Enum\SonucKodu;
use ClaimBridge\Medula\Enum\TakipDurumu;
use ClaimBridge\Medula\Enum\TakipTipi;
use ClaimBridge\Medula\Spec\BundleLoader;
use ClaimBridge\Medula\Transport\SandboxHttpTransport;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Output-DTO enrichment: the sandbox's DVO-driven generic response
 * composition must stay compatible with the generated output DTO
 * contracts — every HTTP result parses back into its output DVO via
 * fromArray with the guide fields populated. Skipped unless SANDBOX_URL
 * is set (CI e2e job / local compose flow).
 */
final class OutputDtoTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        if (getenv('SANDBOX_URL') === false || getenv('SANDBOX_URL') === '') {
            self::markTestSkipped('SANDBOX_URL not set — sandbox HTTP service not running');
        }
    }

    private function session(): ClaimSession
    {
        $transport = SandboxHttpTransport::discover((string) getenv('SANDBOX_URL'));
        $bundle = BundleLoader::load(__DIR__.'/../../resources/bundle.json');

        return new ClaimSession(new MedulaClient($transport, $bundle), $bundle);
    }

    private function admit(ClaimSession $session): string
    {
        $admission = $session->hastaKabul([
            'saglikTesisKodu' => 1,
            'hastaTCKimlikNo' => 'SYNTHETIC_TC_000000001',
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'provizyonTarihi' => '2026-11-27',
            'provizyonTipi' => 'N',
            'tedaviTuru' => 'A',
            'tedaviTipi' => '0',
            'takipTipi' => 'N',
            'bransKodu' => '1',
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);
        $this->assertSame('0000', $admission->sonucKodu);

        return $session->identifiers()['takipNo'] ?? '';
    }

    #[Test]
    public function admission_response_parses_into_provizyon_cevap_dvo(): void
    {
        $session = $this->session();
        $admission = $session->hastaKabul([
            'saglikTesisKodu' => 1,
            'hastaTCKimlikNo' => 'SYNTHETIC_TC_000000001',
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'provizyonTarihi' => '2026-11-27',
            'provizyonTipi' => 'N',
            'tedaviTuru' => 'A',
            'tedaviTipi' => '0',
            'takipTipi' => 'N',
            'bransKodu' => '1',
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = ProvizyonCevapDVO::fromArray($admission->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertNotEmpty($dto->hastaBasvuruNo);
        $this->assertNotEmpty($dto->takipNo);
        // M1 composite: the takipler rows echo the generated takip state.
        $this->assertNotEmpty($dto->takipler);
        $row = $dto->takipler[0] ?? null;
        $this->assertIsArray($row);
        $this->assertSame($dto->takipNo, $row['takipNo'] ?? null);
    }

    #[Test]
    public function admission_response_parses_its_patient_composite(): void
    {
        $session = $this->session();
        $admission = $session->hastaKabul([
            'saglikTesisKodu' => 1,
            'hastaTCKimlikNo' => 'SYNTHETIC_TC_000000001',
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'provizyonTarihi' => '2026-12-11',
            'provizyonTipi' => 'N',
            'tedaviTuru' => 'A',
            'tedaviTipi' => '0',
            'takipTipi' => 'N',
            'bransKodu' => '1',
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = ProvizyonCevapDVO::fromArray($admission->raw());

        // Sandbox v0.8.1: the patient composite carries exactly the guide's
        // columns (Tablo 4.1.1.c) and its enum columns echo the request.
        /** @var array<string, mixed> $rawHasta */
        $rawHasta = $dto->hastaBilgileri;
        $hasta = HastaBilgileriDVO::fromArray($rawHasta);
        $this->assertSame(array_keys($hasta->toArray()), array_keys($rawHasta));
        $this->assertSame(SigortaliTuru::from('1'), $hasta->sigortaliTuru);
        $this->assertSame(DevredilenKurum::from('1'), $hasta->devredilenKurum);
        // A plain admission carries no forensic history.
        $this->assertSame([], $dto->sigortaliAdliGecmisi);
    }

    #[Test]
    public function service_registration_response_parses_into_hizmet_kayit_cevap_dvo(): void
    {
        $session = $this->session();
        $takipNo = $this->admit($session);

        $hizmet = $session->hizmetKayit([
            'saglikTesisKodu' => 1,
            'takipNo' => $takipNo,
            'hastaBasvuruNo' => $session->identifiers()['hastaBasvuruNo'] ?? '',
            'tanilar' => [['taniKodu' => 'J06.9', 'taniTipi' => '1']],
            'ilacBilgileri' => [
                ['hizmetSunucuRefNo' => 'SYNTHETIC_REF_001', 'barkod' => '8699546010016'],
                ['hizmetSunucuRefNo' => 'SYNTHETIC_REF_002', 'barkod' => '8699546020013'],
            ],
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = HizmetKayitCevapDVO::fromArray($hizmet->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertNotEmpty($dto->takipNo);
        // Guide composite (sandbox v0.7.2): one KayitliIslemBilgisiDVO row
        // per submitted service line — refNo echoes the caller, each row
        // carries a freshly generated islemSiraNo.
        $this->assertCount(2, $dto->islemBilgileri);
        $row0 = $dto->islemBilgileri[0] ?? null;
        $row1 = $dto->islemBilgileri[1] ?? null;
        $this->assertIsArray($row0);
        $this->assertIsArray($row1);
        $this->assertSame('SYNTHETIC_REF_001', $row0['hizmetSunucuRefNo'] ?? null);
        $this->assertNotEmpty($row0['islemSiraNo'] ?? null);
        // The last generated row value stays on the session state.
        $this->assertSame(
            $row1['islemSiraNo'] ?? null,
            $session->identifiers()['islemSiraNo'] ?? null,
        );
        // M2 composite: hataliKayitlar is an empty array on success.
        $this->assertSame([], $dto->hataliKayitlar);
    }

    #[Test]
    public function invoice_response_parses_into_fatura_cevap_dvo(): void
    {
        $session = $this->session();
        $takipNo = $this->admit($session);

        $hizmet = $session->hizmetKayit([
            'saglikTesisKodu' => 1,
            'takipNo' => $takipNo,
            'hastaBasvuruNo' => $session->identifiers()['hastaBasvuruNo'] ?? '',
            'tanilar' => [['taniKodu' => 'J06.9', 'taniTipi' => '1']],
            'ilacBilgileri' => [
                ['hizmetSunucuRefNo' => 'SYNTHETIC_REF_001', 'barkod' => '8699546010016'],
                ['hizmetSunucuRefNo' => 'SYNTHETIC_REF_002', 'barkod' => '8699546020013'],
            ],
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);
        $this->assertSame('0000', $hizmet->sonucKodu);

        $fatura = $session->faturaKayit([
            'saglikTesisKodu' => 1,
            'faturaTarihi' => '2026-11-27',
            'faturaRefNo' => 'SYNTHETIC_FATURA_REF_E2E',
            'hizmetDetaylari' => [],
            'trafikKazasiOdemeYuzdesi' => 0,
            'ilaveUcret' => 0,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
            'muvafakatVar' => 'E',
        ]);

        $dto = FaturaCevapDVO::fromArray($fatura->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertNotEmpty($dto->faturaTeslimNo);
        // Sandbox v0.8.3 / spec v0.16.0: the completed invoice response
        // carries one FaturaDetayDVO row per takip, with the registered
        // service lines as IslemDetayDVO rows (Tablo 4.3.1.e/f).
        $this->assertSame([], $dto->hataliKayitlar);
        $this->assertSame('SYNTHETIC_FATURA_REF_E2E', $dto->faturaRefNo);
        $rawRow = $dto->faturaDetaylari[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $row = FaturaDetayDVO::fromArray($rawRow);
        $this->assertSame($takipNo, $row->takipNo);
        $this->assertCount(2, $row->islemDetaylari);
    }

    #[Test]
    public function cancellation_error_parses_into_row_dtos(): void
    {
        $session = $this->session();

        // Sandbox v0.8.3: a cancellation whose invoices do not exist returns
        // one FaturaIptalHataliKayitDVO row per requested delivery number
        // (Tablo 4.3.2.b/c).
        $result = $session->call('medula.hastane.fatura-kayit.fatura-iptal', [
            'saglikTesisKodu' => 1,
            'faturaTeslimNo' => [
                'SYNTHETIC_FATURATESLIMNO_000001',
                'SYNTHETIC_FATURATESLIMNO_000002',
            ],
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = FaturaIptalCevapDVO::fromArray($result->raw());

        $this->assertSame('SANDBOX_1001', $dto->sonucKodu);
        $this->assertCount(2, $dto->hataliKayitlar);
        $rawRow = $dto->hataliKayitlar[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $row = FaturaIptalHataliKayitDVO::fromArray($rawRow);
        $this->assertSame('SANDBOX_1001', $row->hataKodu);
        $this->assertSame('SYNTHETIC_FATURATESLIMNO_000001', $row->faturaTeslimNo);
    }

    #[Test]
    public function scenario_replay_over_http_feeds_the_session(): void
    {
        $session = $this->session();

        // Under-18 replay: 9000 success-with-warning + echoed takipNo
        // (guide s.143), adopted by the session.
        $replay = $session->callScenario(
            'medula.hastane.hasta-kabul.hasta-kabul',
            'provizyon-under18-warning',
        );
        $this->assertSame('9000', $replay->sonucKodu);
        $this->assertNotEmpty($session->identifiers()['takipNo'] ?? null);

        // The created takip state serves a follow-up registration.
        $hizmet = $session->hizmetKayit([
            'saglikTesisKodu' => 1,
            'takipNo' => $session->identifiers()['takipNo'],
            'hastaBasvuruNo' => $session->identifiers()['hastaBasvuruNo'] ?? '',
            'tanilar' => [['taniKodu' => 'J06.9', 'taniTipi' => '1']],
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);
        $this->assertSame('0000', $hizmet->sonucKodu);
    }

    #[Test]
    public function ekds_document_query_response_parses_into_cevap_and_row_dtos(): void
    {
        $session = $this->session();

        // Sandbox v0.8.0: one EKDSBelgeGerekenTakipDVO row per the
        // guide's Tablo 4.1.22.c (s.188), evrakID echoing the query.
        $result = $session->call(
            'medula.hastane.hasta-kabul.ekds-belge-gereken-takip-sorgu',
            ['tesisKodu' => 1, 'evrakID' => 202611],
        );

        $dto = EKDSBelgeGerekenTakipCevapDVO::fromArray($result->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertCount(1, $dto->ekdsBelgeGerekenTakipDVO);
        $rawRow = $dto->ekdsBelgeGerekenTakipDVO[0] ?? null;
        $this->assertIsArray($rawRow);
        /** @var array<string, mixed> $rawRow */
        $row = EKDSBelgeGerekenTakipDVO::fromArray($rawRow);

        // The sandbox row carries exactly the registered row-DTO columns.
        $this->assertSame(array_keys($row->toArray()), array_keys($rawRow));
        $this->assertSame(1, $row->siraNo);
        $this->assertSame(202611, $row->evrakID);
        $this->assertSame('0000', $row->sonucKodu);
        $this->assertStringStartsWith('SYNTHETIC_', (string) $row->dogrulananTCKimlikNo);
    }

    #[Test]
    public function tracking_read_response_parses_into_takip_dvo(): void
    {
        $session = $this->session();
        $admission = $session->hastaKabul([
            'saglikTesisKodu' => 1,
            'hastaTCKimlikNo' => 'SYNTHETIC_TC_000000001',
            'sigortaliTuru' => '1',
            'devredilenKurum' => '1',
            'provizyonTarihi' => '2026-12-11',
            'provizyonTipi' => 'N',
            'tedaviTuru' => 'A',
            'tedaviTipi' => '0',
            'takipTipi' => 'N',
            'bransKodu' => '1',
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);
        $this->assertSame('0000', $admission->sonucKodu);

        // Sandbox v0.8.2: the read returns every column of Tablo 4.1.2.b,
        // composed from the admission the session just made.
        $read = $session->call('medula.hastane.hasta-kabul.hasta-kabul-oku', [
            'saglikTesisKodu' => 1,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = TakipDVO::fromArray($read->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertSame($admission->raw()['takipNo'] ?? null, $dto->takipNo);
        $this->assertSame(TakipTipi::from('N'), $dto->takipTipi);
        $this->assertSame(TakipDurumu::from('0'), $dto->takipDurumu);
        $this->assertSame(ProvizyonTipi::from('N'), $dto->proviyonTipi);
        $this->assertSame('1', $dto->bransKodu);
        $this->assertSame(1, $dto->tesisKodu);
        /** @var array<string, mixed> $rawHasta */
        $rawHasta = $dto->HastaBilgileri;
        $hasta = HastaBilgileriDVO::fromArray($rawHasta);
        $this->assertSame(SigortaliTuru::from('1'), $hasta->sigortaliTuru);

        // The sandbox row carries the registered columns plus its usual
        // request echo (the facility code, which is not a table column).
        $raw = $read->raw();
        $this->assertSame(
            [],
            array_values(array_diff(array_keys($dto->toArray()), array_keys($raw))),
        );
        $this->assertSame(
            ['saglikTesisKodu'],
            array_values(array_diff(array_keys($raw), array_keys($dto->toArray()))),
        );
    }

    #[Test]
    public function treatment_type_update_response_keeps_the_new_treatment_type(): void
    {
        $session = $this->session();
        $this->admit($session);

        $update = $session->call('medula.hastane.hasta-kabul.update-tedavi-tipi', [
            'saglikTesisKodu' => 1,
            'yeniTedaviTipi' => 1,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);

        $dto = TakipDVO::fromArray($update->raw());

        $this->assertSame('0000', $dto->sonucKodu);
        $this->assertSame('1', $dto->tedaviTipi?->value);
        // The record keeps the new treatment type for a later read.
        $read = $session->call('medula.hastane.hasta-kabul.hasta-kabul-oku', [
            'saglikTesisKodu' => 1,
            'ktsHbysKodu' => 'SYNTHETIC_HBYS_001',
        ]);
        $this->assertSame(
            '1',
            TakipDVO::fromArray($read->raw())->tedaviTipi?->value,
        );
    }

    #[Test]
    public function sonuc_kodu_enum_carries_the_9000_warning_code(): void
    {
        // 9000 is the guide's success-with-warning code (spec s.103/143):
        // the generated enum carries a dedicated case for it.
        $values = array_map(static fn ($case) => $case->value, SonucKodu::cases());
        $names = array_map(static fn ($case) => $case->name, SonucKodu::cases());
        $this->assertContains('0000', $values);
        $this->assertContains('9000', $values);
        $this->assertContains('UyariMesajiIleBasarili', $names);
    }
}
