<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\ImzaliRapor;

use ClaimBridge\Medula\Enum\ImzaliRaporTuru;

/**
 * ImzaliRaporDVO — guideVersion 3.1.1, page 336 (4.6 E-İmzalı Rapor Islemleri Metotlari).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class ImzaliRaporDVO
{
    public function __construct(
    /** Six-value report type list (s.340). The guide leaves the Gerekli cell blank for this row in all five prints of the table (Tablo 4.9.5.b.1-4.9.9.b.1); the registry keeps it required - the type is what selects the report object that applies. */
    public readonly ?ImzaliRaporTuru $turu = null,
    /** Disability report object; shape Tablo 4.9.1.c (MaluliyetRaporDVO, this registry). Tablo 4.9.7.c marks the column Evet (s.343) - the only print of the table that flags it; the others leave the cell blank. In practice the object is filled for the report types that carry one. */
    public readonly array $maluliyetRaporu = [],
    /** Disability (engellilik) report object; shape Tablo 4.9.1.g (EngellilikRaporDVO, this registry). Tablo 4.9.7.c marks the column Evet (s.343) - the only print of the table that flags it; the others leave the cell blank. In practice the object is filled for the report types that carry one. */
    public readonly array $engellilikRaporu = [],
    /** Medical-necessity report object; shape Tablo 4.9.1.j (TibbiGereklilikRaporDVO, this registry). The guide leaves the Gerekli cell blank for this row in every print of the table. */
    public readonly array $tibbiGereklilikRaporu = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["turu"]) ? ImzaliRaporTuru::tryFrom((string) $data["turu"]) : null,
        isset($data["maluliyetRaporu"]) && is_array($data["maluliyetRaporu"]) ? $data["maluliyetRaporu"] : [],
        isset($data["engellilikRaporu"]) && is_array($data["engellilikRaporu"]) ? $data["engellilikRaporu"] : [],
        isset($data["tibbiGereklilikRaporu"]) && is_array($data["tibbiGereklilikRaporu"]) ? $data["tibbiGereklilikRaporu"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "turu" => $this->turu !== null ? $this->turu->value : null,
        "maluliyetRaporu" => $this->maluliyetRaporu,
        "engellilikRaporu" => $this->engellilikRaporu,
        "tibbiGereklilikRaporu" => $this->tibbiGereklilikRaporu,
        ];
    }
}
