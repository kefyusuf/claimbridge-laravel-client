<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;

use ClaimBridge\Medula\Enum\DevredilenKurum;
use ClaimBridge\Medula\Enum\EkdsYontemGerekce;
use ClaimBridge\Medula\Enum\ProvizyonTipi;
use ClaimBridge\Medula\Enum\SigortaliTuru;
use ClaimBridge\Medula\Enum\TakipTipi;
use ClaimBridge\Medula\Enum\TedaviTipi;
use ClaimBridge\Medula\Enum\TedaviTuru;

/**
 * ProvizyonGirisDVO — guideVersion 3.1.1, page 154 (Tablo 4.1.1.a - ProvizyonGirisDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class ProvizyonGirisDVO
{
    public function __construct(
    /** Healthcare facility code assigned by GSS (s.154). */
    public readonly ?int $saglikTesisKodu = null,
    /** Patient identity number (s.154). Examples must use synthetic placeholders only. */
    public readonly ?string $hastaTCKimlikNo = null,
    /** Insured person type (s.154). Codes 1-4 in the sigortali-turu registry enum. */
    public readonly ?SigortaliTuru $sigortaliTuru = null,
    /** Medical branch (specialty) code (s.154). Verification correction - the guide defines String(4), not integer. */
    public readonly ?string $bransKodu = null,
    /** Institution the person was transferred from before the SGK merger (s.154-158); 34 codes in the devredilen-kurum registry enum. */
    public readonly ?DevredilenKurum $devredilenKurum = null,
    /** Date the provision was requested, dd.mm.yyyy format in the guide (s.156). */
    public readonly ?string $provizyonTarihi = null,
    /** Provision type controlling how SGK covers the admission (s.156-157). */
    public readonly ?ProvizyonTipi $provizyonTipi = null,
    /** Treatment type of the admission - A/Y/G letter codes (s.158). */
    public readonly ?TedaviTuru $tedaviTuru = null,
    /** Detailed treatment profile (s.158-159); codes 0-22 (no 3) in the tedavi-tipi registry enum. */
    public readonly ?TedaviTipi $tedaviTipi = null,
    /** Tracking record type (s.157). Linked takips are requested through takipNo, not through this field. */
    public readonly ?TakipTipi $takipTipi = null,
    /** Existing tracking number used when requesting a linked takip; empty for first takips (s.157). */
    public readonly ?string $takipNo = null,
    /** Exceptional-case code (s.157). Codes 1-9 (1 Acil hal, 2 Is kazasi ile meslek hastaligi, ...). Enum candidate for v0.2. */
    public readonly ?string $istisnaiHal = null,
    /** Details of the newborn; sent when the requested takip is for a newborn - newborn takips are opened through the baby's mother (YeniDoganBilgiDVO, Tablo 4.1.1.d, s.164). The guide's type column prints the class as YeniDoganBilgisiDVO while the table caption says YeniDoganBilgiDVO. Not required when takipNo is filled - the linked takip's data is used (s.158). */
    public readonly array $yeniDoganBilgisi = [],
    /** Discharge date of an inpatient stay that has already ended, sent when a retrospective closed inpatient takip is requested; "dd.mm.yyyy" format (s.158) */
    public readonly ?string $yatisBitisTarihi = null,
    /** T.C. identity number of the donor, sent when the requested takip is for a donor - donor takips are opened through the recipient. Not required when takipNo is filled - the linked takip's data is used (s.159). Synthetic placeholders only. */
    public readonly ?string $donorTCKimlikNo = null,
    /** Kinship code; must be sent so that an insured person abroad can be provisioned (s.159). The table publishes no value list for this column. */
    public readonly ?string $yakinlikKodu = null,
    /** Vehicle licence plate, captured for traffic accidents (s.159). Synthetic placeholders only. */
    public readonly ?string $plakaNo = null,
    /** Referring facility code; private and university hospitals declare it to provision a green-card patient referral (s.159). The guide prints the type as int. */
    public readonly ?int $yesilKartSevkEdenTesisKodu = null,
    /** Patient contact phone in 3121234567 format; mandatory on first takips (s.159). Synthetic placeholders only. */
    public readonly ?string $hastaTelefon = null,
    /** Patient contact address; mandatory on first takips (s.159). Synthetic placeholders only. */
    public readonly ?string $hastaAdres = null,
    /** Date of the traffic accident, forensic case or work accident, sent for those provisions; the guide prints the format as dd.MM.yyyy (s.159) */
    public readonly ?string $vakaTarihi = null,
    /** Software vendor KTS code (s.159). Verification correction - the guide marks this required. */
    public readonly ?string $ktsHbysKodu = null,
    /** Request number printed on the "e-MALULIYET SEVK FORMU" issued by the provincial directorate / social security centre (s.159). The guide's required column says Evet and qualifies it in the description to institution-referred takips, so it is modelled as conditionally required. */
    public readonly ?string $kurumSevkTalepNo = null,
    /** Referral date printed on the "e-MALULIYET SEVK FORMU" issued by the provincial directorate / social security centre, "dd.mm.yyyy" format (s.160). The guide's required column says Evet and qualifies it in the description to institution-referred takips, so it is modelled as conditionally required. */
    public readonly ?string $maluliyetSevkTarihi = null,
    /** Province of the traffic accident, forensic case or work accident, sent for those provisions (s.160) */
    public readonly ?int $vakaIl = null,
    /** District of the case as a Mernis district code, sent for traffic accident, forensic case and work accident provisions (s.160) */
    public readonly ?int $vakaIlce = null,
    /** EKDS verification method justification codes (s.160, changelog s.13). The guide prints the column as Integer[] - a list of codes - while this registry carries one ekds-yontem-gerekce code: an array cannot bind an enum, so the cardinality stays open until a WSDL settles it. */
    public readonly ?EkdsYontemGerekce $ekdsYontemGerekce = null,
    /** Registration number of the admitting doctor. Verification finding - this field does not appear in Tablo 4.1.1.a; kept for PRD 13.4 compatibility and slated for removal in 0.2.0. @deprecated. */
    public readonly ?string $doktorTescilNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["hastaTCKimlikNo"]) && is_scalar($data["hastaTCKimlikNo"]) ? (string) $data["hastaTCKimlikNo"] : null,
        isset($data["sigortaliTuru"]) ? SigortaliTuru::tryFrom((string) $data["sigortaliTuru"]) : null,
        isset($data["bransKodu"]) && is_scalar($data["bransKodu"]) ? (string) $data["bransKodu"] : null,
        isset($data["devredilenKurum"]) ? DevredilenKurum::tryFrom((string) $data["devredilenKurum"]) : null,
        isset($data["provizyonTarihi"]) && is_scalar($data["provizyonTarihi"]) ? (string) $data["provizyonTarihi"] : null,
        isset($data["provizyonTipi"]) ? ProvizyonTipi::tryFrom((string) $data["provizyonTipi"]) : null,
        isset($data["tedaviTuru"]) ? TedaviTuru::tryFrom((string) $data["tedaviTuru"]) : null,
        isset($data["tedaviTipi"]) ? TedaviTipi::tryFrom((string) $data["tedaviTipi"]) : null,
        isset($data["takipTipi"]) ? TakipTipi::tryFrom((string) $data["takipTipi"]) : null,
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["istisnaiHal"]) && is_scalar($data["istisnaiHal"]) ? (string) $data["istisnaiHal"] : null,
        isset($data["yeniDoganBilgisi"]) && is_array($data["yeniDoganBilgisi"]) ? $data["yeniDoganBilgisi"] : [],
        isset($data["yatisBitisTarihi"]) && is_scalar($data["yatisBitisTarihi"]) ? (string) $data["yatisBitisTarihi"] : null,
        isset($data["donorTCKimlikNo"]) && is_scalar($data["donorTCKimlikNo"]) ? (string) $data["donorTCKimlikNo"] : null,
        isset($data["yakinlikKodu"]) && is_scalar($data["yakinlikKodu"]) ? (string) $data["yakinlikKodu"] : null,
        isset($data["plakaNo"]) && is_scalar($data["plakaNo"]) ? (string) $data["plakaNo"] : null,
        isset($data["yesilKartSevkEdenTesisKodu"]) && is_numeric($data["yesilKartSevkEdenTesisKodu"]) ? (int) $data["yesilKartSevkEdenTesisKodu"] : null,
        isset($data["hastaTelefon"]) && is_scalar($data["hastaTelefon"]) ? (string) $data["hastaTelefon"] : null,
        isset($data["hastaAdres"]) && is_scalar($data["hastaAdres"]) ? (string) $data["hastaAdres"] : null,
        isset($data["vakaTarihi"]) && is_scalar($data["vakaTarihi"]) ? (string) $data["vakaTarihi"] : null,
        isset($data["ktsHbysKodu"]) && is_scalar($data["ktsHbysKodu"]) ? (string) $data["ktsHbysKodu"] : null,
        isset($data["kurumSevkTalepNo"]) && is_scalar($data["kurumSevkTalepNo"]) ? (string) $data["kurumSevkTalepNo"] : null,
        isset($data["maluliyetSevkTarihi"]) && is_scalar($data["maluliyetSevkTarihi"]) ? (string) $data["maluliyetSevkTarihi"] : null,
        isset($data["vakaIl"]) && is_numeric($data["vakaIl"]) ? (int) $data["vakaIl"] : null,
        isset($data["vakaIlce"]) && is_numeric($data["vakaIlce"]) ? (int) $data["vakaIlce"] : null,
        isset($data["ekdsYontemGerekce"]) ? EkdsYontemGerekce::tryFrom((string) $data["ekdsYontemGerekce"]) : null,
        isset($data["doktorTescilNo"]) && is_scalar($data["doktorTescilNo"]) ? (string) $data["doktorTescilNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "hastaTCKimlikNo" => $this->hastaTCKimlikNo,
        "sigortaliTuru" => $this->sigortaliTuru !== null ? $this->sigortaliTuru->value : null,
        "bransKodu" => $this->bransKodu,
        "devredilenKurum" => $this->devredilenKurum !== null ? $this->devredilenKurum->value : null,
        "provizyonTarihi" => $this->provizyonTarihi,
        "provizyonTipi" => $this->provizyonTipi !== null ? $this->provizyonTipi->value : null,
        "tedaviTuru" => $this->tedaviTuru !== null ? $this->tedaviTuru->value : null,
        "tedaviTipi" => $this->tedaviTipi !== null ? $this->tedaviTipi->value : null,
        "takipTipi" => $this->takipTipi !== null ? $this->takipTipi->value : null,
        "takipNo" => $this->takipNo,
        "istisnaiHal" => $this->istisnaiHal,
        "yeniDoganBilgisi" => $this->yeniDoganBilgisi,
        "yatisBitisTarihi" => $this->yatisBitisTarihi,
        "donorTCKimlikNo" => $this->donorTCKimlikNo,
        "yakinlikKodu" => $this->yakinlikKodu,
        "plakaNo" => $this->plakaNo,
        "yesilKartSevkEdenTesisKodu" => $this->yesilKartSevkEdenTesisKodu,
        "hastaTelefon" => $this->hastaTelefon,
        "hastaAdres" => $this->hastaAdres,
        "vakaTarihi" => $this->vakaTarihi,
        "ktsHbysKodu" => $this->ktsHbysKodu,
        "kurumSevkTalepNo" => $this->kurumSevkTalepNo,
        "maluliyetSevkTarihi" => $this->maluliyetSevkTarihi,
        "vakaIl" => $this->vakaIl,
        "vakaIlce" => $this->vakaIlce,
        "ekdsYontemGerekce" => $this->ekdsYontemGerekce !== null ? $this->ekdsYontemGerekce->value : null,
        "doktorTescilNo" => $this->doktorTescilNo,
        ];
    }
}
