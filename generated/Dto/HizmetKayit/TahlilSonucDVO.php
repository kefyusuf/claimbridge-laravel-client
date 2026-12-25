<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HizmetKayit;

use ClaimBridge\Medula\Enum\AyniFarkliKesi;
use ClaimBridge\Medula\Enum\TahlilTipi;

/**
 * TahlilSonucDVO — guideVersion 3.1.1, page 228 (Tablo 4.2.1.j.1 - TahlilSonucDVO (ilk kisim)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class TahlilSonucDVO
{
    public function __construct(
    /** Sequence number of the saved service (s.228). The guide marks the row Evet while its description says the value is null when registering - Medula fills it after the save and returns it in the response. */
    public readonly ?string $islemSiraNo = null,
    /** Lab result value; must be +, - or a numeric value (s.228) */
    public readonly ?string $sonuc = null,
    /** Lab-type code of the result - codes 0, HEM102-121, IDR102-128, KGAZ01-17, OGTT01-08 in the tahlil-tipi registry enum (s.229-231) */
    public readonly ?TahlilTipi $tahlilTipi = null,
    /** Unit of the result (s.231) */
    public readonly ?string $birim = null,
    /** R (Sag) / L (Sol) side code (s.231) */
    public readonly ?string $sagSol = null,
    /** Incision/session relation; codes 1-5 match the ayni-farkli-kesi enum. This table words codes 4 and 5 as "farkli branş" where the enum's labels (Tablo 4.2.1.c) say "farkli klinik kod" (s.231) */
    public readonly ?AyniFarkliKesi $ayniFarkliKesi = null,
    /** Lab result description; the guide prints no description for the column (s.231) */
    public readonly ?string $aciklama = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["islemSiraNo"]) && is_scalar($data["islemSiraNo"]) ? (string) $data["islemSiraNo"] : null,
        isset($data["sonuc"]) && is_scalar($data["sonuc"]) ? (string) $data["sonuc"] : null,
        isset($data["tahlilTipi"]) ? TahlilTipi::tryFrom((string) $data["tahlilTipi"]) : null,
        isset($data["birim"]) && is_scalar($data["birim"]) ? (string) $data["birim"] : null,
        isset($data["sagSol"]) && is_scalar($data["sagSol"]) ? (string) $data["sagSol"] : null,
        isset($data["ayniFarkliKesi"]) ? AyniFarkliKesi::tryFrom((string) $data["ayniFarkliKesi"]) : null,
        isset($data["aciklama"]) && is_scalar($data["aciklama"]) ? (string) $data["aciklama"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "islemSiraNo" => $this->islemSiraNo,
        "sonuc" => $this->sonuc,
        "tahlilTipi" => $this->tahlilTipi !== null ? $this->tahlilTipi->value : null,
        "birim" => $this->birim,
        "sagSol" => $this->sagSol,
        "ayniFarkliKesi" => $this->ayniFarkliKesi !== null ? $this->ayniFarkliKesi->value : null,
        "aciklama" => $this->aciklama,
        ];
    }
}
