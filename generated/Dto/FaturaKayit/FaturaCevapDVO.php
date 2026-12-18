<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaCevapDVO — guideVersion 3.1.1, page ? (guide table).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaCevapDVO
{
    public function __construct(
    /** Result code of the invoice operation; 0000 means success, any other value is an error (s.241). */
    public readonly ?string $sonucKodu = null,
    /** Result explanation; on error the reason is given here (s.241). */
    public readonly ?string $sonucMesaji = null,
    /** Delivery number returned when the invoice was saved without error; from here on it is used in the invoice operations (s.241). */
    public readonly ?string $faturaTeslimNo = null,
    /** Invoice amount calculated by the GSS (s.241). */
    public readonly ?float $faturaTutari = null,
    /** Patient application number, given to the patient by the institution, that the invoice belongs to (s.241). */
    public readonly ?string $hastaBasvuruNo = null,
    /** Invoice reference number assigned by the institution (s.241). */
    public readonly ?string $faturaRefNo = null,
    /** The invoice's erroneous records, FaturaHataDVO rows (Tablo 4.3.1.d, s.242). */
    public readonly array $hataliKayitlar = [],
    /** The invoice's detail records, FaturaDetayDVO rows (Tablo 4.3.1.e, s.242). */
    public readonly array $faturaDetaylari = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["faturaTeslimNo"]) && is_scalar($data["faturaTeslimNo"]) ? (string) $data["faturaTeslimNo"] : null,
        isset($data["faturaTutari"]) && is_numeric($data["faturaTutari"]) ? (float) $data["faturaTutari"] : null,
        isset($data["hastaBasvuruNo"]) && is_scalar($data["hastaBasvuruNo"]) ? (string) $data["hastaBasvuruNo"] : null,
        isset($data["faturaRefNo"]) && is_scalar($data["faturaRefNo"]) ? (string) $data["faturaRefNo"] : null,
        isset($data["hataliKayitlar"]) && is_array($data["hataliKayitlar"]) ? $data["hataliKayitlar"] : [],
        isset($data["faturaDetaylari"]) && is_array($data["faturaDetaylari"]) ? $data["faturaDetaylari"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "faturaTeslimNo" => $this->faturaTeslimNo,
        "faturaTutari" => $this->faturaTutari,
        "hastaBasvuruNo" => $this->hastaBasvuruNo,
        "faturaRefNo" => $this->faturaRefNo,
        "hataliKayitlar" => $this->hataliKayitlar,
        "faturaDetaylari" => $this->faturaDetaylari,
        ];
    }
}
