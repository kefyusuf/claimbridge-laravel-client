<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\ImzaliRapor;


/**
 * RaporSorguCevapDVO — guideVersion 3.1.1, page 336 (4.6 E-İmzalı Rapor Islemleri Metotlari).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class RaporSorguCevapDVO
{
    public function __construct(
    /** Result code; "0000" means success (s.340). */
    public readonly ?string $sonucKodu = null,
    /** Result description (s.340). */
    public readonly ?string $sonucMesaji = null,
    /** Warning message (s.340). Tablo 4.9.5.b marks the column Evet; the guide leaves the Gerekli cell blank for this row in Tablo 4.9.6.b and 4.9.7.b - a blank is not a "Hayır", so the registry keeps the flag. */
    public readonly ?string $uyariMesaji = null,
    /** Signed reports; item shape ImzaliRaporDVO (this registry) (s.340). Tablo 4.9.7.b marks the column Evet (s.343) - the only print of the table that flags it; Tablo 4.9.5.b and 4.9.6.b leave the cell blank. */
    public readonly array $raporBilgileri = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["uyariMesaji"]) && is_scalar($data["uyariMesaji"]) ? (string) $data["uyariMesaji"] : null,
        isset($data["raporBilgileri"]) && is_array($data["raporBilgileri"]) ? $data["raporBilgileri"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "uyariMesaji" => $this->uyariMesaji,
        "raporBilgileri" => $this->raporBilgileri,
        ];
    }
}
