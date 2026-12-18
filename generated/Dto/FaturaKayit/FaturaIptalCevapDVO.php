<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * FaturaIptalCevapDVO — guideVersion 3.1.1, page 243 (Tablo 4.3.2.b - FaturaIptalCevapDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class FaturaIptalCevapDVO
{
    public function __construct(
    /** Result code; 0000 means success, any other value is an error (s.243). */
    public readonly ?string $sonucKodu = null,
    /** Result explanation (s.243). */
    public readonly ?string $sonucMesaji = null,
    /** The delivery numbers of the invoices that could not be cancelled, FaturaIptalHataliKayitDVO rows (Tablo 4.3.2.c, s.243-244). */
    public readonly array $hataliKayitlar = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["hataliKayitlar"]) && is_array($data["hataliKayitlar"]) ? $data["hataliKayitlar"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "hataliKayitlar" => $this->hataliKayitlar,
        ];
    }
}
