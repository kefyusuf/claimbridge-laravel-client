<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaDetayDVO — guideVersion 3.1.1, page 242 (Tablo 4.3.1.e - FaturaDetayDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaDetayDVO
{
    public function __construct(
    /** Tracking number the detail row belongs to (s.242). */
    public readonly ?string $takipNo = null,
    /** Total amount calculated for the takip, sent by the GSS (s.242). */
    public readonly ?float $takipToplamTutar = null,
    /** The detail information of the operations, IslemDetayDVO rows (Tablo 4.3.1.f, s.242-243). */
    public readonly array $islemDetaylari = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["takipToplamTutar"]) && is_numeric($data["takipToplamTutar"]) ? (float) $data["takipToplamTutar"] : null,
        isset($data["islemDetaylari"]) && is_array($data["islemDetaylari"]) ? $data["islemDetaylari"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "takipNo" => $this->takipNo,
        "takipToplamTutar" => $this->takipToplamTutar,
        "islemDetaylari" => $this->islemDetaylari,
        ];
    }
}
