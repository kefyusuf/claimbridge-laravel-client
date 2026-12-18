<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;


/**
 * ProvizyonCevapDVO — guideVersion 3.1.1, page 161 (Tablo 4.1.1.b - ProvizyonCevapDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class ProvizyonCevapDVO
{
    public function __construct(
    /** Result code; 0000 means success, any other value is an error. The guide prints the length 4 (Tablo 4.1.1.b, s.161). */
    public readonly ?string $sonucKodu = null,
    /** Human-readable result message accompanying the result code. */
    public readonly ?string $sonucMesaji = null,
    /** Primary tracking number generated on successful admission; null on failure. */
    public readonly ?string $takipNo = null,
    /** The patient's information registered in the GSS system (HastaBilgileriDVO, Tablo 4.1.1.c, s.162). Synthetic placeholders only. */
    public readonly array $hastaBilgileri = [],
    /** Patient application number generated on successful admission; null on failure. */
    public readonly ?string $hastaBasvuruNo = null,
    /** The patient's latest forensic-case, traffic-accident and work-accident provision information, as SigortaliAdliGecmisDVO rows (Tablo 4.1.1.b.1, s.161). Synthetic placeholders only. */
    public readonly array $sigortaliAdliGecmisi = [],
    /** List of TakipDVO records; a bagli-takip request can return more than one tracking record. Not listed in the guide's Tablo 4.1.1.b in the 3.1.1 edition (s.161) - carried from the 2026-06-17 edition. */
    public readonly array $takipler = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["hastaBilgileri"]) && is_array($data["hastaBilgileri"]) ? $data["hastaBilgileri"] : [],
        isset($data["hastaBasvuruNo"]) && is_scalar($data["hastaBasvuruNo"]) ? (string) $data["hastaBasvuruNo"] : null,
        isset($data["sigortaliAdliGecmisi"]) && is_array($data["sigortaliAdliGecmisi"]) ? $data["sigortaliAdliGecmisi"] : [],
        isset($data["takipler"]) && is_array($data["takipler"]) ? $data["takipler"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "takipNo" => $this->takipNo,
        "hastaBilgileri" => $this->hastaBilgileri,
        "hastaBasvuruNo" => $this->hastaBasvuruNo,
        "sigortaliAdliGecmisi" => $this->sigortaliAdliGecmisi,
        "takipler" => $this->takipler,
        ];
    }
}
