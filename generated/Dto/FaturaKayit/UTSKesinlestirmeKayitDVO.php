<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;

use ClaimBridge\Medula\Enum\UtsKesinlestirmeDurum;

/**
 * UTSKesinlestirmeKayitDVO — guideVersion 3.1.1, page 248 (Tablo 4.2.5.c - UTSKesinlestirmeKayitDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UTSKesinlestirmeKayitDVO
{
    public function __construct(
    /** Usage notification number the material was reported with to the ÜTS system (s.248). Guide-verbatim parameter name with a capital ID. */
    public readonly ?string $kullanimBildirimID = null,
    /** Code the GSS assigned to the healthcare facility (s.248). */
    public readonly ?int $saglikTesisKodu = null,
    /** T.C. identity number of the patient (s.248). A citizen identity column: examples must use synthetic placeholders only. Guide-verbatim column name - the table prints "TCKimlikNo" with a capital T, while the query's request (Tablo 4.2.5.a, s.247) prints "tckNo" for the same concept. The plain-language cell is a copy-paste slip: it repeats the stock sonucMesaji text. */
    public readonly ?string $TCKimlikNo = null,
    /** Serial number entered in the usage notification (s.248). The guide's plain-language cells of seriNo and lotNo are swapped - this row reads "lot numarası" and lotNo "seri numarası"; the parameter names are authoritative. No length is printed. */
    public readonly ?string $seriNo = null,
    /** Lot number entered in the usage notification (s.248). The guide's plain-language cells of seriNo and lotNo are swapped - this row reads "seri numarası" and seriNo "lot numarası"; the parameter names are authoritative. No length is printed. */
    public readonly ?string $lotNo = null,
    /** Provider reference number of the material's service line (s.248). Guide-verbatim parameter name: the guide prints no plain-language cell and no length for this row. The confirm request names the same concept hizmetSunucuRefNo (Tablo 4.2.4.b, s.246); the process note on s.48 prints hizmetSunucuReferansNo. */
    public readonly ?string $hizmetSunucuReferansNo = null,
    /** Tracking number the GSS produced at provisioning (s.248) - the takip the material was registered under. */
    public readonly ?string $takipNo = null,
    /** Confirmation state of the product (s.248): E - kesinleştirilmiş ürün (confirmed), H - kesinleştirilmemiş ürün (not confirmed). Bound to the registry enum these two printed values match. */
    public readonly ?UtsKesinlestirmeDurum $durum = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["kullanimBildirimID"]) && is_scalar($data["kullanimBildirimID"]) ? (string) $data["kullanimBildirimID"] : null,
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["TCKimlikNo"]) && is_scalar($data["TCKimlikNo"]) ? (string) $data["TCKimlikNo"] : null,
        isset($data["seriNo"]) && is_scalar($data["seriNo"]) ? (string) $data["seriNo"] : null,
        isset($data["lotNo"]) && is_scalar($data["lotNo"]) ? (string) $data["lotNo"] : null,
        isset($data["hizmetSunucuReferansNo"]) && is_scalar($data["hizmetSunucuReferansNo"]) ? (string) $data["hizmetSunucuReferansNo"] : null,
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["durum"]) ? UtsKesinlestirmeDurum::tryFrom((string) $data["durum"]) : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "kullanimBildirimID" => $this->kullanimBildirimID,
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "TCKimlikNo" => $this->TCKimlikNo,
        "seriNo" => $this->seriNo,
        "lotNo" => $this->lotNo,
        "hizmetSunucuReferansNo" => $this->hizmetSunucuReferansNo,
        "takipNo" => $this->takipNo,
        "durum" => $this->durum !== null ? $this->durum->value : null,
        ];
    }
}
