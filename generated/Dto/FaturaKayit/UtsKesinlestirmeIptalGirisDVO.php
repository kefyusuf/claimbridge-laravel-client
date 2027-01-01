<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UtsKesinlestirmeIptalGirisDVO — guideVersion 3.1.1, page 248 (Tablo 4.2.6.a - UtsKesinlestirmeIptalGirisDVO (caption)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UtsKesinlestirmeIptalGirisDVO
{
    public function __construct(
    /** Code the GSS assigned to the healthcare facility (s.249). */
    public readonly ?int $saglikTesisKodu = null,
    /** Usage notification number the material was reported with to the ÜTS system (s.249) - the confirmation to cancel. Guide-verbatim parameter name with a capital ID. The guide documents result code 0966 for this method (s.44). */
    public readonly ?string $kullanimBildirimID = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["kullanimBildirimID"]) && is_scalar($data["kullanimBildirimID"]) ? (string) $data["kullanimBildirimID"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "kullanimBildirimID" => $this->kullanimBildirimID,
        ];
    }
}
