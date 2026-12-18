<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaHataDVO — guideVersion 3.1.1, page 242 (Tablo 4.3.1.d - FaturaHataDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaHataDVO
{
    public function __construct(
    /** Tracking number of the erroneous record (s.242). */
    public readonly ?string $takipNo = null,
    /** Error code; a value other than 0000 means there is an error (s.242). */
    public readonly ?string $hataKodu = null,
    /** Error explanation (s.242). */
    public readonly ?string $hataMesaji = null,
    /** Service-provider reference number of the service line the error was given for (s.242). */
    public readonly ?string $hizmetSunucuRefNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["takipNo"]) && is_scalar($data["takipNo"]) ? (string) $data["takipNo"] : null,
        isset($data["hataKodu"]) && is_scalar($data["hataKodu"]) ? (string) $data["hataKodu"] : null,
        isset($data["hataMesaji"]) && is_scalar($data["hataMesaji"]) ? (string) $data["hataMesaji"] : null,
        isset($data["hizmetSunucuRefNo"]) && is_scalar($data["hizmetSunucuRefNo"]) ? (string) $data["hizmetSunucuRefNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "takipNo" => $this->takipNo,
        "hataKodu" => $this->hataKodu,
        "hataMesaji" => $this->hataMesaji,
        "hizmetSunucuRefNo" => $this->hizmetSunucuRefNo,
        ];
    }
}
