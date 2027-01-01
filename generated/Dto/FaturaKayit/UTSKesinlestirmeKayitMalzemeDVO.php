<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UTSKesinlestirmeKayitMalzemeDVO — guideVersion 3.1.1, page 246 (Tablo 4.2.4.b - UTSKesinlestirmeKayitMalzemeDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UTSKesinlestirmeKayitMalzemeDVO
{
    public function __construct(
    /** Provider reference number of the material service record to confirm (s.246) - the hizmetSunucuRefNo the material line was registered with at hizmet kayit (Tablo 4.2.1.h). The guide prints no length for this column; the material line's own column is String 20. */
    public readonly ?string $hizmetSunucuRefNo = null,
    /** Tracking number the GSS produced at provisioning (s.247) - the takip the material was registered under. */
    public readonly ?string $takipNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["hizmetSunucuRefNo"]) && is_scalar($data["hizmetSunucuRefNo"]) ? (string) $data["hizmetSunucuRefNo"] : null,
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "hizmetSunucuRefNo" => $this->hizmetSunucuRefNo,
        "takipNo" => $this->takipNo,
        ];
    }
}
