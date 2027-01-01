<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\FaturaKayit;


/**
 * UtsKesinlestirmeSorguCevapDVO — guideVersion 3.1.1, page 247 (Tablo 4.2.5.b - UtsKesinlestirmeSorguCevapDVO (ilk kisim)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UtsKesinlestirmeSorguCevapDVO
{
    public function __construct(
    /** Result code; 0000 means success, any other value is an error (s.247). */
    public readonly ?string $sonucKodu = null,
    /** Result explanation; on error the reason is given here (s.247). */
    public readonly ?string $sonucMesaji = null,
    /** The unit-tracked materials sent under the patient's takips, confirmed and unconfirmed alike, UTSKesinlestirmeKayitDVO rows (Tablo 4.2.5.c, s.248). Guide-verbatim parameter name: lowercase "uts", while the row table's caption is UTSKesinlestirmeKayitDVO. */
    public readonly array $utsKesinlestirmeKayitDVO = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["sonucKodu"]) && is_scalar($data["sonucKodu"]) ? (string) $data["sonucKodu"] : null,
        isset($data["sonucMesaji"]) && is_scalar($data["sonucMesaji"]) ? (string) $data["sonucMesaji"] : null,
        isset($data["utsKesinlestirmeKayitDVO"]) && is_array($data["utsKesinlestirmeKayitDVO"]) ? $data["utsKesinlestirmeKayitDVO"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "sonucKodu" => $this->sonucKodu,
        "sonucMesaji" => $this->sonucMesaji,
        "utsKesinlestirmeKayitDVO" => $this->utsKesinlestirmeKayitDVO,
        ];
    }
}
