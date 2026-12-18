<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;

use ClaimBridge\Medula\Enum\EkdsYontemGerekce;
use ClaimBridge\Medula\Enum\EvetHayir;
use ClaimBridge\Medula\Enum\IstisnaiHal;
use ClaimBridge\Medula\Enum\ProvizyonTipi;
use ClaimBridge\Medula\Enum\TakipDurumu;
use ClaimBridge\Medula\Enum\TakipTipi;
use ClaimBridge\Medula\Enum\TedaviTipi;
use ClaimBridge\Medula\Enum\TedaviTuru;

/**
 * TakipDVO — guideVersion 3.1.1, page 165 (Tablo 4.1.2.b - TakipDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class TakipDVO
{
    public function __construct(
    /** Result code of the tracking read; 0000 means the read succeeded, any other value is an error (s.165) */
    public readonly ?string $sonucKodu = null,
    /** Result explanation; on error the reason is given here (s.165) */
    public readonly ?string $sonucMesaji = null,
    /** Tracking number identifying this treatment episode; returned for control purposes (s.165). */
    public readonly ?string $takipNo = null,
    /** Number of the first takip when this record is a linked takip produced from another one (s.165). */
    public readonly ?string $ilkTakipNo = null,
    /** Date the takip was taken, dd.MM.yyyy format (s.165) */
    public readonly ?string $takipTarihi = null,
    /** Date the takip was registered in the GSS system, dd.MM.yyyy format (s.165) */
    public readonly ?string $kayitTarihi = null,
    /** Code of the healthcare facility that created the takip (s.165) */
    public readonly ?int $tesisKodu = null,
    /** Branch code of the service (s.165). Verification correction - String(4) in the guide. */
    public readonly ?string $bransKodu = null,
    /** T.C. identity number of the donor (s.165). Synthetic placeholders only. */
    public readonly ?string $donorTCKimlikNo = null,
    /** Patient application number this tracking record belongs to. */
    public readonly ?string $hastaBasvuruNo = null,
    /** Tracking record type (s.157, Tablo 4.1.1.a). The TakipDVO table (Tablo 4.1.2.b, s.165) prints only ten of the eleven values - no C (Kurum Sevkli); the binding follows the complete Tablo 4.1.1.a list. */
    public readonly ?TakipTipi $takipTipi = null,
    /** Treatment setting - A Ayakta Tedavi, Y Yatarak Tedavi, G Gunubirlik Tedavi (s.166) */
    public readonly ?TedaviTuru $tedaviTuru = null,
    /** Payment-inquiry state of the tracking record - 0/1 only (s.166). */
    public readonly ?TakipDurumu $takipDurumu = null,
    /** Provision type of the takip (s.166). Guide-verbatim parameter name - the table prints proviyonTipi while the guide's Tablo 4.1.1.a spells the same concept provizyonTipi. The table prints only the first six of the sixteen provizyon-tipi codes (N, I, A, T, V, M); the binding follows the complete Tablo 4.1.1.a list. */
    public readonly ?ProvizyonTipi $proviyonTipi = null,
    /** The patient's information registered in the GSS system (HastaBilgileriDVO, Tablo 4.1.1.c, s.162). Guide-verbatim parameter name - the table prints HastaBilgileri with a capital H, while Tablo 4.1.1.b (s.161) spells the same composite hastaBilgileri. Synthetic placeholders only. */
    public readonly array $HastaBilgileri = [],
    /** Treatment type - 0 Normal Sorgu, 1 Diyaliz, 2 Fiziksel tedavi ve rehabilitasyon, ... 22 Pulmoner Rehabilitasyon Tedavisi (s.166-167) */
    public readonly ?TedaviTipi $tedaviTipi = null,
    /** Delivery number of the invoice the takip was invoiced under; returned only when the takip has been invoiced (s.167) */
    public readonly ?string $faturaTeslimNo = null,
    /** Whether a referral was declared for the takip - E (sevk bildirimi yapilmis) or H (sevk bildirimi yapilmamis) (s.167); bound to the shared E/H list */
    public readonly ?EvetHayir $sevkDurumu = null,
    /** Date of birth of the newborn, when the inpatient stay is for a newborn (s.167) */
    public readonly ?string $yeniDoganDogumTarihi = null,
    /** Newborn child sequence number, when the inpatient stay is for a newborn (s.167) */
    public readonly ?string $yeniDoganCocukSiraNo = null,
    /** Exceptional-case state, filled when the provision type is an exceptional case (s.167). The table prints no value list here; bound to the istisnai-hal list of Tablo 4.1.1.a (s.157-158). */
    public readonly ?IstisnaiHal $istisnaiHal = null,
    /** Remaining invoice-cancellation right for the takip (s.167). Guide-verbatim parameter name - the guide's parameter-name column prints fatutaIptalHakki while the column's own description reads "Fatura iptal hakkı"; the regular spelling would be faturaIptalHakki. */
    public readonly ?int $fatutaIptalHakki = null,
    /** Invoice date of the takip (s.167) */
    public readonly ?string $faturaTarihi = null,
    /** Patient phone number (s.167). Synthetic placeholders only. */
    public readonly ?string $hastaTelefon = null,
    /** Patient address (s.167). Synthetic placeholders only. */
    public readonly ?string $hastaAdres = null,
    /** Request number printed on the "e-MALULIYET SEVK FORMU" issued by the provincial directorate / social security centre (s.167) */
    public readonly ?string $kurumSevkTalepNo = null,
    /** Referral date printed on the "e-MALULIYET SEVK FORMU" issued by the provincial directorate / social security centre (s.167); the table prints String without a length */
    public readonly ?string $maluliyetSevkTarihi = null,
    /** EKDS verification method justification codes (s.167, changelog s.13). The guide prints the column as Integer[] - a list of codes - while this registry carries one ekds-yontem-gerekce code: an array cannot bind an enum, so the cardinality stays open until a WSDL settles it. */
    public readonly ?EkdsYontemGerekce $ekdsYontemGerekce = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["ilkTakipNo"]) && is_scalar($data["ilkTakipNo"]) ? (string) $data["ilkTakipNo"] : null,
        isset($data["takipTarihi"]) && is_scalar($data["takipTarihi"]) ? (string) $data["takipTarihi"] : null,
        isset($data["kayitTarihi"]) && is_scalar($data["kayitTarihi"]) ? (string) $data["kayitTarihi"] : null,
        isset($data["tesisKodu"]) && is_numeric($data["tesisKodu"]) ? (int) $data["tesisKodu"] : null,
        isset($data["bransKodu"]) && is_scalar($data["bransKodu"]) ? (string) $data["bransKodu"] : null,
        isset($data["donorTCKimlikNo"]) && is_scalar($data["donorTCKimlikNo"]) ? (string) $data["donorTCKimlikNo"] : null,
        isset($data["hastaBasvuruNo"]) && is_scalar($data["hastaBasvuruNo"]) ? (string) $data["hastaBasvuruNo"] : null,
        isset($data["takipTipi"]) ? TakipTipi::tryFrom((string) $data["takipTipi"]) : null,
        isset($data["tedaviTuru"]) ? TedaviTuru::tryFrom((string) $data["tedaviTuru"]) : null,
        isset($data["takipDurumu"]) ? TakipDurumu::tryFrom((string) $data["takipDurumu"]) : null,
        isset($data["proviyonTipi"]) ? ProvizyonTipi::tryFrom((string) $data["proviyonTipi"]) : null,
        isset($data["HastaBilgileri"]) && is_array($data["HastaBilgileri"]) ? $data["HastaBilgileri"] : [],
        isset($data["tedaviTipi"]) ? TedaviTipi::tryFrom((string) $data["tedaviTipi"]) : null,
        isset($data["faturaTeslimNo"]) && is_scalar($data["faturaTeslimNo"]) ? (string) $data["faturaTeslimNo"] : null,
        isset($data["sevkDurumu"]) ? EvetHayir::tryFrom((string) $data["sevkDurumu"]) : null,
        isset($data["yeniDoganDogumTarihi"]) && is_scalar($data["yeniDoganDogumTarihi"]) ? (string) $data["yeniDoganDogumTarihi"] : null,
        isset($data["yeniDoganCocukSiraNo"]) && is_scalar($data["yeniDoganCocukSiraNo"]) ? (string) $data["yeniDoganCocukSiraNo"] : null,
        isset($data["istisnaiHal"]) ? IstisnaiHal::tryFrom((string) $data["istisnaiHal"]) : null,
        isset($data["fatutaIptalHakki"]) && is_numeric($data["fatutaIptalHakki"]) ? (int) $data["fatutaIptalHakki"] : null,
        isset($data["faturaTarihi"]) && is_scalar($data["faturaTarihi"]) ? (string) $data["faturaTarihi"] : null,
        isset($data["hastaTelefon"]) && is_scalar($data["hastaTelefon"]) ? (string) $data["hastaTelefon"] : null,
        isset($data["hastaAdres"]) && is_scalar($data["hastaAdres"]) ? (string) $data["hastaAdres"] : null,
        isset($data["kurumSevkTalepNo"]) && is_scalar($data["kurumSevkTalepNo"]) ? (string) $data["kurumSevkTalepNo"] : null,
        isset($data["maluliyetSevkTarihi"]) && is_scalar($data["maluliyetSevkTarihi"]) ? (string) $data["maluliyetSevkTarihi"] : null,
        isset($data["ekdsYontemGerekce"]) ? EkdsYontemGerekce::tryFrom((string) $data["ekdsYontemGerekce"]) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "takipNo" => $this->takipNo,
        "ilkTakipNo" => $this->ilkTakipNo,
        "takipTarihi" => $this->takipTarihi,
        "kayitTarihi" => $this->kayitTarihi,
        "tesisKodu" => $this->tesisKodu,
        "bransKodu" => $this->bransKodu,
        "donorTCKimlikNo" => $this->donorTCKimlikNo,
        "hastaBasvuruNo" => $this->hastaBasvuruNo,
        "takipTipi" => $this->takipTipi !== null ? $this->takipTipi->value : null,
        "tedaviTuru" => $this->tedaviTuru !== null ? $this->tedaviTuru->value : null,
        "takipDurumu" => $this->takipDurumu !== null ? $this->takipDurumu->value : null,
        "proviyonTipi" => $this->proviyonTipi !== null ? $this->proviyonTipi->value : null,
        "HastaBilgileri" => $this->HastaBilgileri,
        "tedaviTipi" => $this->tedaviTipi !== null ? $this->tedaviTipi->value : null,
        "faturaTeslimNo" => $this->faturaTeslimNo,
        "sevkDurumu" => $this->sevkDurumu !== null ? $this->sevkDurumu->value : null,
        "yeniDoganDogumTarihi" => $this->yeniDoganDogumTarihi,
        "yeniDoganCocukSiraNo" => $this->yeniDoganCocukSiraNo,
        "istisnaiHal" => $this->istisnaiHal !== null ? $this->istisnaiHal->value : null,
        "fatutaIptalHakki" => $this->fatutaIptalHakki,
        "faturaTarihi" => $this->faturaTarihi,
        "hastaTelefon" => $this->hastaTelefon,
        "hastaAdres" => $this->hastaAdres,
        "kurumSevkTalepNo" => $this->kurumSevkTalepNo,
        "maluliyetSevkTarihi" => $this->maluliyetSevkTarihi,
        "ekdsYontemGerekce" => $this->ekdsYontemGerekce !== null ? $this->ekdsYontemGerekce->value : null,
        ];
    }
}
