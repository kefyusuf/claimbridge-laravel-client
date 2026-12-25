<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HizmetKayit;


/**
 * TahlilBilgisiDVO — guideVersion 3.1.1, page 227 (Tablo 4.2.1.j - TahlilBilgisiDVO (ilk kisim)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class TahlilBilgisiDVO
{
    public function __construct(
    /** Branch code of the lab test (s.227) */
    public readonly ?string $bransKodu = null,
    /** Registration number of the performing doctor (s.227) */
    public readonly ?string $drTescilNo = null,
    /** Registration number of the requesting doctor (s.227) */
    public readonly ?string $istemYapanDrTescilNo = null,
    /** SUT-defined operation code (s.227) */
    public readonly ?string $sutKodu = null,
    /** Institution reference paired with islemSiraNo (s.227) */
    public readonly ?string $hizmetSunucuRefNo = null,
    /** Sequence number; null-on-input pattern (s.227) */
    public readonly ?string $islemSiraNo = null,
    /** Lab test date, dd.mm.yyyy (s.228) */
    public readonly ?string $islemTarihi = null,
    /** Quantity of the lab test (s.227). The guide prints the parameter with a capital first letter ("Adet", Tablo 4.2.1.j) while sibling tables print "adet"; the registry keeps the guide's print (page map, section E). */
    public readonly ?int $Adet = null,
    /** Special condition code, Tablo 5.1 OzelDurumVO (s.228) */
    public readonly ?string $ozelDurum = null,
    /** The results of the lab tests, TahlilSonucDVO rows (Tablo 4.2.1.j.1, s.228-231). The guide's Gerekli cell prints a condition, not a flag. */
    public readonly array $tahlilSonuclari = [],
    /** Multiple special-condition codes (s.228) */
    public readonly array $cokluOzelDurum = [],
    /** Report tracking number (s.228) */
    public readonly ?string $raporTakipNo = null,
    /** Branch code of the requesting doctor (s.228) */
    public readonly ?string $istemYapanDrBrans = null,
    /** Gene details, expanded as the GenBilgisiDVO registry entity (Tablo 4.2.1.j.2, s.231) (s.228) */
    public readonly array $genBilgisi = [],
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["bransKodu"]) && is_scalar($data["bransKodu"]) ? (string) $data["bransKodu"] : null,
        isset($data["drTescilNo"]) && is_scalar($data["drTescilNo"]) ? (string) $data["drTescilNo"] : null,
        isset($data["istemYapanDrTescilNo"]) && is_scalar($data["istemYapanDrTescilNo"]) ? (string) $data["istemYapanDrTescilNo"] : null,
        isset($data["sutKodu"]) && is_scalar($data["sutKodu"]) ? (string) $data["sutKodu"] : null,
        isset($data["hizmetSunucuRefNo"]) && is_scalar($data["hizmetSunucuRefNo"]) ? (string) $data["hizmetSunucuRefNo"] : null,
        isset($data["islemSiraNo"]) && is_scalar($data["islemSiraNo"]) ? (string) $data["islemSiraNo"] : null,
        isset($data["islemTarihi"]) && is_scalar($data["islemTarihi"]) ? (string) $data["islemTarihi"] : null,
        isset($data["Adet"]) && is_numeric($data["Adet"]) ? (int) $data["Adet"] : null,
        isset($data["ozelDurum"]) && is_scalar($data["ozelDurum"]) ? (string) $data["ozelDurum"] : null,
        isset($data["tahlilSonuclari"]) && is_array($data["tahlilSonuclari"]) ? $data["tahlilSonuclari"] : [],
        isset($data["cokluOzelDurum"]) && is_array($data["cokluOzelDurum"]) ? $data["cokluOzelDurum"] : [],
        isset($data["raporTakipNo"]) && is_scalar($data["raporTakipNo"]) ? (string) $data["raporTakipNo"] : null,
        isset($data["istemYapanDrBrans"]) && is_scalar($data["istemYapanDrBrans"]) ? (string) $data["istemYapanDrBrans"] : null,
        isset($data["genBilgisi"]) && is_array($data["genBilgisi"]) ? $data["genBilgisi"] : [],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "bransKodu" => $this->bransKodu,
        "drTescilNo" => $this->drTescilNo,
        "istemYapanDrTescilNo" => $this->istemYapanDrTescilNo,
        "sutKodu" => $this->sutKodu,
        "hizmetSunucuRefNo" => $this->hizmetSunucuRefNo,
        "islemSiraNo" => $this->islemSiraNo,
        "islemTarihi" => $this->islemTarihi,
        "Adet" => $this->Adet,
        "ozelDurum" => $this->ozelDurum,
        "tahlilSonuclari" => $this->tahlilSonuclari,
        "cokluOzelDurum" => $this->cokluOzelDurum,
        "raporTakipNo" => $this->raporTakipNo,
        "istemYapanDrBrans" => $this->istemYapanDrBrans,
        "genBilgisi" => $this->genBilgisi,
        ];
    }
}
