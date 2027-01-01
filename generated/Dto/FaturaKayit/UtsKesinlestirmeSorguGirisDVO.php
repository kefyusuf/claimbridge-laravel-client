<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UtsKesinlestirmeSorguGirisDVO — guideVersion 3.1.1, page 247 (Tablo 4.2.5.a - UtsKesinlestirmeSorguGirisDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UtsKesinlestirmeSorguGirisDVO
{
    public function __construct(
    /** Code the GSS assigned to the healthcare facility (s.247). */
    public readonly ?int $saglikTesisKodu = null,
    /** T.C. identity number of the patient whose unit-tracked materials are queried (s.247). A citizen identity column: examples must use synthetic placeholders only. The response row prints the same concept as "TCKimlikNo" (Tablo 4.2.5.c). */
    public readonly ?string $tckNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["saglikTesisKodu"]) && is_numeric($data["saglikTesisKodu"]) ? (int) $data["saglikTesisKodu"] : null,
        isset($data["tckNo"]) && is_scalar($data["tckNo"]) ? (string) $data["tckNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "saglikTesisKodu" => $this->saglikTesisKodu,
        "tckNo" => $this->tckNo,
        ];
    }
}
