<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HastaKabul;

use ClaimBridge\Medula\Enum\ProvizyonTipi;

/**
 * SigortaliAdliGecmisDVO — guideVersion 3.1.1, page 161 (Tablo 4.1.1.b.1 - SigortaliAdliGecmisDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class SigortaliAdliGecmisDVO
{
    public function __construct(
    /** T.C. identity number of the patient (s.161) */
    public readonly ?string $tckNo = null,
    /** Provision type of the earlier provision (s.161); bound to the provizyon-tipi list published for the same concept in Tablo 4.1.1.a (s.156-157) */
    public readonly ?ProvizyonTipi $provTipi = null,
    /** Date of the earlier provision (s.161) */
    public readonly ?string $provTarihi = null,
    /** Date of the earlier forensic case, traffic accident or work accident (s.161). The guide prints this parameter name as "Vaka Tarihi" with a space - a name that cannot be a wire element; it is registered in the lower camelCase of the sibling vakaIl and vakaIlce columns. */
    public readonly ?string $vakaTarihi = null,
    /** Vehicle licence plate of the earlier traffic accident (s.161) */
    public readonly ?string $plakaNo = null,
    /** Province where the earlier case took place (s.161) */
    public readonly ?int $vakaIl = null,
    /** District where the earlier case took place (s.161) */
    public readonly ?int $vakaIlce = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["tckNo"]) && is_scalar($data["tckNo"]) ? (string) $data["tckNo"] : null,
        isset($data["provTipi"]) ? ProvizyonTipi::tryFrom((string) $data["provTipi"]) : null,
        isset($data["provTarihi"]) && is_scalar($data["provTarihi"]) ? (string) $data["provTarihi"] : null,
        isset($data["vakaTarihi"]) && is_scalar($data["vakaTarihi"]) ? (string) $data["vakaTarihi"] : null,
        isset($data["plakaNo"]) && is_scalar($data["plakaNo"]) ? (string) $data["plakaNo"] : null,
        isset($data["vakaIl"]) && is_numeric($data["vakaIl"]) ? (int) $data["vakaIl"] : null,
        isset($data["vakaIlce"]) && is_numeric($data["vakaIlce"]) ? (int) $data["vakaIlce"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "tckNo" => $this->tckNo,
        "provTipi" => $this->provTipi !== null ? $this->provTipi->value : null,
        "provTarihi" => $this->provTarihi,
        "vakaTarihi" => $this->vakaTarihi,
        "plakaNo" => $this->plakaNo,
        "vakaIl" => $this->vakaIl,
        "vakaIlce" => $this->vakaIlce,
        ];
    }
}
