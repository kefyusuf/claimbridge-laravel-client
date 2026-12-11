<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;


/**
 * EKDSBelgeGerekenTakipDVO — guideVersion 3.1.1, page 188 (Tablo 4.1.22.c - EKDSBelgeGerekenTakipDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class EKDSBelgeGerekenTakipDVO
{
    public function __construct(
    /** Row number of the document-required verification (s.188) */
    public readonly ?int $siraNo = null,
    /** T.C. identity number of the verified patient (s.188). Guide-verbatim column name - Tablo 4.1.22.c spells it with "TCKimlikNo" while the sibling verification-detail table Tablo 4.1.21.c (s.186) spells the same concept "dogrulananTckNo". */
    public readonly ?string $dogrulananTCKimlikNo = null,
    /** Time of day the verification was made (s.188); the schema has no time type, so the guide's String stays a string */
    public readonly ?string $dogrulamaSaati = null,
    /** Verification date (s.188) */
    public readonly ?string $dogrulamaTarihi = null,
    /** Intermediate person T.C. identity number (s.188). Guide-verbatim column name - Tablo 4.1.22.c spells it with "TCKimlikNo" while Tablo 4.1.21.c (s.186) writes "araciTckNo" for the same concept. */
    public readonly ?string $araciTCKimlikNo = null,
    /** T.C. identity number of the person who performed the verification (s.188). Guide-verbatim column name with "TCKimlikNo"; Tablo 4.1.21.c (s.186) carries no counterpart column. */
    public readonly ?string $dogrulayanTCKimlikNo = null,
    /** EKDS verification method applied (s.188); the response table publishes no value list for this column, so it is not bound to the request-side ekds-yontem-gerekce enum */
    public readonly ?string $dogrulamaYontemi = null,
    /** Branch of the admission the verification belongs to (s.188) */
    public readonly ?string $brans = null,
    /** Takip or prescription number associated with the verification (s.188) */
    public readonly ?string $takipReceteNo = null,
    /** Period document reference number of the facility that was queried (s.188); echoes the request's evrakID */
    public readonly ?int $evrakID = null,
    /** Whether the mandatory EKDS document of a physically performed verification has been uploaded (s.188). The guide publishes no code list for this column, so it stays an opaque string. Guide-verbatim column name - it carries the bkds prefix inside an EKDS method. */
    public readonly ?string $bkdsBelgeYuklendi = null,
    /** Per-row result code; 0000 means the row is error-free, any other value is an error (s.188) */
    public readonly ?string $sonucKodu = null,
    /** Per-row result explanation; on error the reason is given here (s.188) */
    public readonly ?string $sonucMesaji = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["siraNo"]) && is_numeric($data["siraNo"]) ? (int) $data["siraNo"] : null,
        isset($data["dogrulananTCKimlikNo"]) && is_scalar($data["dogrulananTCKimlikNo"]) ? (string) $data["dogrulananTCKimlikNo"] : null,
        isset($data["dogrulamaSaati"]) && is_scalar($data["dogrulamaSaati"]) ? (string) $data["dogrulamaSaati"] : null,
        isset($data["dogrulamaTarihi"]) && is_scalar($data["dogrulamaTarihi"]) ? (string) $data["dogrulamaTarihi"] : null,
        isset($data["araciTCKimlikNo"]) && is_scalar($data["araciTCKimlikNo"]) ? (string) $data["araciTCKimlikNo"] : null,
        isset($data["dogrulayanTCKimlikNo"]) && is_scalar($data["dogrulayanTCKimlikNo"]) ? (string) $data["dogrulayanTCKimlikNo"] : null,
        isset($data["dogrulamaYontemi"]) && is_scalar($data["dogrulamaYontemi"]) ? (string) $data["dogrulamaYontemi"] : null,
        isset($data["brans"]) && is_scalar($data["brans"]) ? (string) $data["brans"] : null,
        isset($data["takipReceteNo"]) && is_scalar($data["takipReceteNo"]) ? (string) $data["takipReceteNo"] : null,
        isset($data["evrakID"]) && is_numeric($data["evrakID"]) ? (int) $data["evrakID"] : null,
        isset($data["bkdsBelgeYuklendi"]) && is_scalar($data["bkdsBelgeYuklendi"]) ? (string) $data["bkdsBelgeYuklendi"] : null,
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "siraNo" => $this->siraNo,
        "dogrulananTCKimlikNo" => $this->dogrulananTCKimlikNo,
        "dogrulamaSaati" => $this->dogrulamaSaati,
        "dogrulamaTarihi" => $this->dogrulamaTarihi,
        "araciTCKimlikNo" => $this->araciTCKimlikNo,
        "dogrulayanTCKimlikNo" => $this->dogrulayanTCKimlikNo,
        "dogrulamaYontemi" => $this->dogrulamaYontemi,
        "brans" => $this->brans,
        "takipReceteNo" => $this->takipReceteNo,
        "evrakID" => $this->evrakID,
        "bkdsBelgeYuklendi" => $this->bkdsBelgeYuklendi,
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        ];
    }
}
