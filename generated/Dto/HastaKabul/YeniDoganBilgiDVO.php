<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;


/**
 * YeniDoganBilgiDVO — guideVersion 3.1.1, page 164 (Tablo 4.1.1.d - YeniDoganBilgiDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class YeniDoganBilgiDVO
{
    public function __construct(
    /** Date of birth of the baby, "dd.mm.yyyy" format (s.164) */
    public readonly ?string $dogumTarihi = null,
    /** Which baby of a multiple birth the takip belongs to - 1 for the first baby, 2 for the second; "1" for a single baby (s.164) */
    public readonly ?int $cocukSira = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["dogumTarihi"]) && is_scalar($data["dogumTarihi"]) ? (string) $data["dogumTarihi"] : null,
        isset($data["cocukSira"]) && is_numeric($data["cocukSira"]) ? (int) $data["cocukSira"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "dogumTarihi" => $this->dogumTarihi,
        "cocukSira" => $this->cocukSira,
        ];
    }
}
