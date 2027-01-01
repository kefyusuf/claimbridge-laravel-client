<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UtsKesinlestirmeKayitGirisDVO — guideVersion 3.1.1, page 246 (Tablo 4.2.4.a - UtsKesinlestirmeKayitGirisDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UtsKesinlestirmeKayitGirisDVO
{
    public function __construct(
    /** Code the GSS assigned to the healthcare facility (s.246). */
    public readonly ?int $saglikTesisKodu = null,
    /** The unit-tracked materials to confirm, UTSKesinlestirmeKayitMalzemeDVO rows (Tablo 4.2.4.b, s.246-247), one row per material; several materials are confirmed in one call (s.48). Guide-verbatim parameter name: lowercase "uts" and "Kayit", while the row table's caption is UTSKesinlestirmeKayitMalzemeDVO. The plain-language cell says "Takip Numarası" - a guide slip, the column is the list of materials; the tracking number is a column of each row. */
    public readonly array $utsKesinlestirmeKayitMalzemeDVO = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["utsKesinlestirmeKayitMalzemeDVO"]) && is_array($data["utsKesinlestirmeKayitMalzemeDVO"]) ? $data["utsKesinlestirmeKayitMalzemeDVO"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "utsKesinlestirmeKayitMalzemeDVO" => $this->utsKesinlestirmeKayitMalzemeDVO,
        ];
    }
}
