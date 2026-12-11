<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;

use ClaimBridge\Medula\Enum\Cinsiyet;
use ClaimBridge\Medula\Enum\DevredilenKurum;
use ClaimBridge\Medula\Enum\SigortaliTuru;

/**
 * HastaBilgileriDVO — guideVersion 3.1.1, page 162 (Tablo 4.1.1.c - HastaBilgileriDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class HastaBilgileriDVO
{
    public function __construct(
    /** T.C. identity number of the patient (s.162) */
    public readonly ?string $tcKimlikNo = null,
    /** First name of the patient (s.162) */
    public readonly ?string $ad = null,
    /** Surname of the patient (s.162) */
    public readonly ?string $soyad = null,
    /** Gender of the patient - E Erkek, K Kadin (s.162) */
    public readonly ?Cinsiyet $cinsiyet = null,
    /** Date of birth of the patient, dd.MM.yyyy format (s.162) */
    public readonly ?string $dogumTarihi = null,
    /** Insured type - 1 Calisan, 2 Emekli, 3 SSK Kurum Personeli, 4 Diger (s.162) */
    public readonly ?SigortaliTuru $sigortaliTuru = null,
    /** Institution the patient was affiliated with before the social security institutions merged under SGK (s.162-164). The table reprints the code list of Tablo 4.1.1.a with the same 31 codes; only the wording of code 17 differs. */
    public readonly ?DevredilenKurum $devredilenKurum = null,
    /** Whether the person is exempt from the co-payment (s.164). The table publishes no value list for this column. */
    public readonly ?string $katilimPayindanMuaf = null,
    /** Name of the person's detailed GSS coverage (s.164) */
    public readonly ?string $kapsamAdi = null,
    /** Whether the person is exempt from the additional fee (s.164). The guide's display-name column repeats "Katilim Payindan Muaf" here - a copy-paste error; the parameter name and the description carry the ilave ucret semantics. No value list is published for this column. */
    public readonly ?string $ilaveUcrettenMuaf = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["tcKimlikNo"]) && is_scalar($data["tcKimlikNo"]) ? (string) $data["tcKimlikNo"] : null,
        isset($data["ad"]) && is_scalar($data["ad"]) ? (string) $data["ad"] : null,
        isset($data["soyad"]) && is_scalar($data["soyad"]) ? (string) $data["soyad"] : null,
        isset($data["cinsiyet"]) ? Cinsiyet::tryFrom((string) $data["cinsiyet"]) : null,
        isset($data["dogumTarihi"]) && is_scalar($data["dogumTarihi"]) ? (string) $data["dogumTarihi"] : null,
        isset($data["sigortaliTuru"]) ? SigortaliTuru::tryFrom((string) $data["sigortaliTuru"]) : null,
        isset($data["devredilenKurum"]) ? DevredilenKurum::tryFrom((string) $data["devredilenKurum"]) : null,
        isset($data["katilimPayindanMuaf"]) && is_scalar($data["katilimPayindanMuaf"]) ? (string) $data["katilimPayindanMuaf"] : null,
        isset($data["kapsamAdi"]) && is_scalar($data["kapsamAdi"]) ? (string) $data["kapsamAdi"] : null,
        isset($data["ilaveUcrettenMuaf"]) && is_scalar($data["ilaveUcrettenMuaf"]) ? (string) $data["ilaveUcrettenMuaf"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "tcKimlikNo" => $this->tcKimlikNo,
        "ad" => $this->ad,
        "soyad" => $this->soyad,
        "cinsiyet" => $this->cinsiyet !== null ? $this->cinsiyet->value : null,
        "dogumTarihi" => $this->dogumTarihi,
        "sigortaliTuru" => $this->sigortaliTuru !== null ? $this->sigortaliTuru->value : null,
        "devredilenKurum" => $this->devredilenKurum !== null ? $this->devredilenKurum->value : null,
        "katilimPayindanMuaf" => $this->katilimPayindanMuaf,
        "kapsamAdi" => $this->kapsamAdi,
        "ilaveUcrettenMuaf" => $this->ilaveUcrettenMuaf,
        ];
    }
}
