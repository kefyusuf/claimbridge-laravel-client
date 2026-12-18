<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaIptalHataliKayitDVO — guideVersion 3.1.1, page 243 (Tablo 4.3.2.c - FaturaIptalHataliKayitDVO (rows on s.244)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaIptalHataliKayitDVO
{
    public function __construct(
    /** Error code (s.244). */
    public readonly ?string $hataKodu = null,
    /** Error explanation (s.244). */
    public readonly ?string $hataMesaji = null,
    /** Delivery number of the invoice that could not be cancelled because of the error (s.244). */
    public readonly ?string $faturaTeslimNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["hataKodu"]) && is_scalar($data["hataKodu"]) ? (string) $data["hataKodu"] : null,
        isset($data["hataMesaji"]) && is_scalar($data["hataMesaji"]) ? (string) $data["hataMesaji"] : null,
        isset($data["faturaTeslimNo"]) && is_scalar($data["faturaTeslimNo"]) ? (string) $data["faturaTeslimNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "hataKodu" => $this->hataKodu,
        "hataMesaji" => $this->hataMesaji,
        "faturaTeslimNo" => $this->faturaTeslimNo,
        ];
    }
}
