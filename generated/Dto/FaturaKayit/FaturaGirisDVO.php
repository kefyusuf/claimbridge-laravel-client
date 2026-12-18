<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaGirisDVO — guideVersion 3.1.1, page ? (guide table).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaGirisDVO
{
    public function __construct(
    /** Healthcare facility code of the invoicing institution (s.240). */
    public readonly ?int $saglikTesisKodu = null,
    /** Invoice date, dd.MM.yyyy format (s.240). */
    public readonly ?string $faturaTarihi = null,
    /** Patient application number, given to the patient by the institution, whose registered services are being invoiced (s.240). */
    public readonly ?string $hastaBasvuruNo = null,
    /** Invoice reference number assigned by the institution (s.240). */
    public readonly ?string $faturaRefNo = null,
    /** The invoice's service details, HizmetDetayDVO rows (Tablo 4.3.1.c, s.241-242). */
    public readonly array $hizmetDetaylari = [],
    /** Branch code the green-card holder was referred to (s.240). */
    public readonly ?string $yesilKartSevkEdilenBransKodu = null,
    /** Facility code the green-card holder was referred to; the guide prints String without a length (s.240). */
    public readonly ?string $yesilKartSevkEdilenTesisKodu = null,
    /** Facility name the green-card holder was referred to (s.240). */
    public readonly ?string $yesilKartSevkEdilenTesisAdi = null,
    /** Tracking record type of the green-card referral; the table prints no value list (s.240). */
    public readonly ?string $yesilKartSevkEdilenTakipTipi = null,
    /** Explanation of the green-card referral (s.240). The guide's description column repeats the previous row ("takip tipi") here - a copy-paste error; the parameter name is the reliable part. */
    public readonly ?string $yesilKartSevkEdilenAciklama = null,
    /** Traffic-accident payment percentage; the guide marks it required - traffic invoices pay back by this percentage (s.240). */
    public readonly ?int $trafikKazasiOdemeYuzdesi = null,
    /** Additional difference fee collected from the patient; the guide marks it required (s.240). */
    public readonly ?float $ilaveUcret = null,
    /** Hospital information system (HBYS) code used by the KTS integration (s.240). Verification correction in 0.16.0 - the guide marks the column "Evet"; it had been registered as optional. */
    public readonly ?string $ktsHbysKodu = null,
    /** Patient phone number, ten digits; when filled, the patient's phone is updated (s.240). Synthetic placeholders only. */
    public readonly ?string $hastaTelefon = null,
    /** Patient address; when filled, the patient's address is updated (s.240). Synthetic placeholders only. */
    public readonly ?string $hastaAdres = null,
    /** Consent of the patient or their relative, sent as E (Evet - the service fee is to be paid to the uncontracted provider) or H (Hayir - the person pays the fee themselves) by uncontracted institutions (s.240 and changelog s.12, edition 3.1.1). Verification correction in 0.16.0 - the guide marks the column "Hayir" and makes it mandatory only for uncontracted institutions; it had been registered as always required. The v0.1 draft modeled a boolean. */
    public readonly ?string $muvafakatVar = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["faturaTarihi"]) && is_scalar($data["faturaTarihi"]) ? (string) $data["faturaTarihi"] : null,
        isset($data["hastaBasvuruNo"]) && is_scalar($data["hastaBasvuruNo"]) ? (string) $data["hastaBasvuruNo"] : null,
        isset($data["faturaRefNo"]) && is_scalar($data["faturaRefNo"]) ? (string) $data["faturaRefNo"] : null,
        isset($data["hizmetDetaylari"]) && is_array($data["hizmetDetaylari"]) ? $data["hizmetDetaylari"] : [],
        isset($data["yesilKartSevkEdilenBransKodu"]) && is_scalar($data["yesilKartSevkEdilenBransKodu"]) ? (string) $data["yesilKartSevkEdilenBransKodu"] : null,
        isset($data["yesilKartSevkEdilenTesisKodu"]) && is_scalar($data["yesilKartSevkEdilenTesisKodu"]) ? (string) $data["yesilKartSevkEdilenTesisKodu"] : null,
        isset($data["yesilKartSevkEdilenTesisAdi"]) && is_scalar($data["yesilKartSevkEdilenTesisAdi"]) ? (string) $data["yesilKartSevkEdilenTesisAdi"] : null,
        isset($data["yesilKartSevkEdilenTakipTipi"]) && is_scalar($data["yesilKartSevkEdilenTakipTipi"]) ? (string) $data["yesilKartSevkEdilenTakipTipi"] : null,
        isset($data["yesilKartSevkEdilenAciklama"]) && is_scalar($data["yesilKartSevkEdilenAciklama"]) ? (string) $data["yesilKartSevkEdilenAciklama"] : null,
        isset($data["trafikKazasiOdemeYuzdesi"]) && is_numeric($data["trafikKazasiOdemeYuzdesi"]) ? (int) $data["trafikKazasiOdemeYuzdesi"] : null,
        isset($data["ilaveUcret"]) && is_numeric($data["ilaveUcret"]) ? (float) $data["ilaveUcret"] : null,
        isset($data["ktsHbysKodu"]) && is_scalar($data["ktsHbysKodu"]) ? (string) $data["ktsHbysKodu"] : null,
        isset($data["hastaTelefon"]) && is_scalar($data["hastaTelefon"]) ? (string) $data["hastaTelefon"] : null,
        isset($data["hastaAdres"]) && is_scalar($data["hastaAdres"]) ? (string) $data["hastaAdres"] : null,
        isset($data["muvafakatVar"]) && is_scalar($data["muvafakatVar"]) ? (string) $data["muvafakatVar"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "faturaTarihi" => $this->faturaTarihi,
        "hastaBasvuruNo" => $this->hastaBasvuruNo,
        "faturaRefNo" => $this->faturaRefNo,
        "hizmetDetaylari" => $this->hizmetDetaylari,
        "yesilKartSevkEdilenBransKodu" => $this->yesilKartSevkEdilenBransKodu,
        "yesilKartSevkEdilenTesisKodu" => $this->yesilKartSevkEdilenTesisKodu,
        "yesilKartSevkEdilenTesisAdi" => $this->yesilKartSevkEdilenTesisAdi,
        "yesilKartSevkEdilenTakipTipi" => $this->yesilKartSevkEdilenTakipTipi,
        "yesilKartSevkEdilenAciklama" => $this->yesilKartSevkEdilenAciklama,
        "trafikKazasiOdemeYuzdesi" => $this->trafikKazasiOdemeYuzdesi,
        "ilaveUcret" => $this->ilaveUcret,
        "ktsHbysKodu" => $this->ktsHbysKodu,
        "hastaTelefon" => $this->hastaTelefon,
        "hastaAdres" => $this->hastaAdres,
        "muvafakatVar" => $this->muvafakatVar,
        ];
    }
}
