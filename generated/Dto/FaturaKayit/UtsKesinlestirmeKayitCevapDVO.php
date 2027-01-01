<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UtsKesinlestirmeKayitCevapDVO — guideVersion 3.1.1, page 247 (Tablo 4.2.4.c - UtsKesinlestirmeKayitCevapDVO).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UtsKesinlestirmeKayitCevapDVO
{
    public function __construct(
    /** Result code; 0000 means success, any other value is an error (s.247). */
    public readonly ?string $sonucKodu = null,
    /** Result explanation; on error the reason is given here (s.247). */
    public readonly ?string $sonucMesaji = null,
    /** The materials that could not be confirmed, HataliIslemBilgisiDVO rows (Tablo 4.2.1.n, s.235 - the failed-service row table of the service-registration response, registered under hizmet-kayit). The guide prints no length for this column. */
    public readonly array $hataliIslemBilgisiDVO = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["hataliIslemBilgisiDVO"]) && is_array($data["hataliIslemBilgisiDVO"]) ? $data["hataliIslemBilgisiDVO"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "hataliIslemBilgisiDVO" => $this->hataliIslemBilgisiDVO,
        ];
    }
}
