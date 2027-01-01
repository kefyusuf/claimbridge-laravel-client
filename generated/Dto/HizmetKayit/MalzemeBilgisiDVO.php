<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Dto\HizmetKayit;

use ClaimBridge\Medula\Enum\MalzemeTuru;

/**
 * MalzemeBilgisiDVO — guideVersion 3.1.1, page 224 (Tablo 4.2.1.h - MalzemeBilgisiDVO (ilk kisim)).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class MalzemeBilgisiDVO
{
    public function __construct(
    /** Name of the uncoded material; required when malzemeTuru is 3 (s.224) */
    public readonly ?string $kodsuzMalzemeAdi = null,
    /** Quantity of the used material (s.224) */
    public readonly ?float $adet = null,
    /** UBB material barcode; required since 01.02.2008 (s.225) */
    public readonly ?string $barkod = null,
    /** Institution reference paired with islemSiraNo (s.225) */
    public readonly ?string $hizmetSunucuRefNo = null,
    /** Sequence number; null-on-input pattern (s.225) */
    public readonly ?string $islemSiraNo = null,
    /** Date the material was used, dd.mm.yyyy (s.225) */
    public readonly ?string $islemTarihi = null,
    /** Price of the uncoded material; sent for coded materials too (s.225) */
    public readonly ?float $kodsuzMalzemeFiyati = null,
    /** Material code; required for SUT and protocol materials (s.225) */
    public readonly ?string $malzemeKodu = null,
    /** Material type - 1 SUT kodlu, 2 Emekli Sandigi protokol kodlu, 3 kodsuz (s.225) */
    public readonly ?MalzemeTuru $malzemeTuru = null,
    /** 0 when included in the package, 1 when excluded (s.225) */
    public readonly ?string $paketHaric = null,
    /** E when a patient contribution exists, H when not (s.225) */
    public readonly ?string $katkiPayi = null,
    /** Special condition code, Tablo 5.1 OzelDurumVO (s.225) */
    public readonly ?string $ozelDurum = null,
    /** VAT amount of the material (s.225). Guide correction - the table's required column says Evet; the field had been registered as optional. */
    public readonly ?int $kdv = null,
    /** Branch code of the material service (s.225) */
    public readonly ?string $bransKodu = null,
    /** Registration number of the doctor who performed the material service (s.225) */
    public readonly ?string $drTescilNo = null,
    /** Manufacturer identifier number of the material (s.225); the guide's required column prints "Hayir(01.09.2012 sonrasi islemlerde zorunlu)", so it is modelled as conditionally required. */
    public readonly ?string $firmaTanimlayiciNo = null,
    /** Multiple special-condition codes (s.226) */
    public readonly array $cokluOzelDurum = [],
    /** Date the material was purchased (s.226) */
    public readonly ?string $malzemeSatinAlisTarihi = null,
    /** Mandatory for allograft shipments (s.226) */
    public readonly ?string $donorId = null,
    /** Mandatory for public institutions for uncoded materials used on or after 01.10.2014 (s.226) */
    public readonly ?string $ihaleKesinlesmeTarihi = null,
    /** Mandatory for public institutions for uncoded materials used on or after 01.10.2014 (s.226) */
    public readonly ?string $ikNoAlimNo = null,
    /** Vendor identifier of the material supplier (mandatory since 02.07.2018) (s.226) */
    public readonly ?string $bayiNo = null,
    /** Serial number of a unit-tracked material, sent at hizmet kayit exactly as it was reported to ÜTS. The guide's material table (Tablo 4.2.1.h, s.224-226) does not print this column: its changed-sections history (s.48) lists it among the four fields added to MalzemeBilgisiDVO - "bayiNo", "seriNo", "lotNo", "kullanimBildirimID" - and requires the values to be resent unchanged. No type or length is printed for it there; the ÜTS query row (Tablo 4.2.5.c, s.248) prints String with no length. */
    public readonly ?string $seriNo = null,
    /** Lot number of a unit-tracked material, sent at hizmet kayit exactly as it was reported to ÜTS. The guide's material table (Tablo 4.2.1.h, s.224-226) does not print this column: its changed-sections history (s.48) lists it among the four fields added to MalzemeBilgisiDVO and requires the values to be resent unchanged. No type or length is printed for it there; the ÜTS query row (Tablo 4.2.5.c, s.248) prints String with no length. */
    public readonly ?string $lotNo = null,
    /** Usage notification number ÜTS returned when the unit-tracked material was reported, sent at hizmet kayit exactly as reported; the confirmation methods key on it. The guide's material table (Tablo 4.2.1.h, s.224-226) does not print this column: its changed-sections history (s.48) lists it among the four fields added to MalzemeBilgisiDVO, and the troubleshooting list makes it mandatory for unit-tracked materials bought after 02.07.2018 (result code 0965, s.44). String(36) as the ÜTS tables print it (Tablo 4.2.5.c and 4.2.6.a, s.248-249). Guide-verbatim parameter name with a capital ID. */
    public readonly ?string $kullanimBildirimID = null,
    /** Report tracking number (s.226) */
    public readonly ?string $raporTakipNo = null,
    /** R (Sag) / L (Sol) side code (s.226) */
    public readonly ?string $sagSol = null,
    /** SUT code of the concurrently performed operation (s.226) */
    public readonly ?string $birlikteYapilanIslemSUTKodu = null,
    /** Institution reference of the concurrently performed operation (s.226) */
    public readonly ?string $birlikteYapilanIslemHizmetSunucuRefNo = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
        isset($data["kodsuzMalzemeAdi"]) && is_scalar($data["kodsuzMalzemeAdi"]) ? (string) $data["kodsuzMalzemeAdi"] : null,
        isset($data["adet"]) && is_numeric($data["adet"]) ? (float) $data["adet"] : null,
        isset($data["barkod"]) && is_scalar($data["barkod"]) ? (string) $data["barkod"] : null,
        isset($data["hizmetSunucuRefNo"]) && is_scalar($data["hizmetSunucuRefNo"]) ? (string) $data["hizmetSunucuRefNo"] : null,
        isset($data["islemSiraNo"]) && is_scalar($data["islemSiraNo"]) ? (string) $data["islemSiraNo"] : null,
        isset($data["islemTarihi"]) && is_scalar($data["islemTarihi"]) ? (string) $data["islemTarihi"] : null,
        isset($data["kodsuzMalzemeFiyati"]) && is_numeric($data["kodsuzMalzemeFiyati"]) ? (float) $data["kodsuzMalzemeFiyati"] : null,
        isset($data["malzemeKodu"]) && is_scalar($data["malzemeKodu"]) ? (string) $data["malzemeKodu"] : null,
        isset($data["malzemeTuru"]) ? MalzemeTuru::tryFrom((string) $data["malzemeTuru"]) : null,
        isset($data["paketHaric"]) && is_scalar($data["paketHaric"]) ? (string) $data["paketHaric"] : null,
        isset($data["katkiPayi"]) && is_scalar($data["katkiPayi"]) ? (string) $data["katkiPayi"] : null,
        isset($data["ozelDurum"]) && is_scalar($data["ozelDurum"]) ? (string) $data["ozelDurum"] : null,
        isset($data["kdv"]) && is_numeric($data["kdv"]) ? (int) $data["kdv"] : null,
        isset($data["bransKodu"]) && is_scalar($data["bransKodu"]) ? (string) $data["bransKodu"] : null,
        isset($data["drTescilNo"]) && is_scalar($data["drTescilNo"]) ? (string) $data["drTescilNo"] : null,
        isset($data["firmaTanimlayiciNo"]) && is_scalar($data["firmaTanimlayiciNo"]) ? (string) $data["firmaTanimlayiciNo"] : null,
        isset($data["cokluOzelDurum"]) && is_array($data["cokluOzelDurum"]) ? $data["cokluOzelDurum"] : [],
        isset($data["malzemeSatinAlisTarihi"]) && is_scalar($data["malzemeSatinAlisTarihi"]) ? (string) $data["malzemeSatinAlisTarihi"] : null,
        isset($data["donorId"]) && is_scalar($data["donorId"]) ? (string) $data["donorId"] : null,
        isset($data["ihaleKesinlesmeTarihi"]) && is_scalar($data["ihaleKesinlesmeTarihi"]) ? (string) $data["ihaleKesinlesmeTarihi"] : null,
        isset($data["ikNoAlimNo"]) && is_scalar($data["ikNoAlimNo"]) ? (string) $data["ikNoAlimNo"] : null,
        isset($data["bayiNo"]) && is_scalar($data["bayiNo"]) ? (string) $data["bayiNo"] : null,
        isset($data["seriNo"]) && is_scalar($data["seriNo"]) ? (string) $data["seriNo"] : null,
        isset($data["lotNo"]) && is_scalar($data["lotNo"]) ? (string) $data["lotNo"] : null,
        isset($data["kullanimBildirimID"]) && is_scalar($data["kullanimBildirimID"]) ? (string) $data["kullanimBildirimID"] : null,
        isset($data["raporTakipNo"]) && is_scalar($data["raporTakipNo"]) ? (string) $data["raporTakipNo"] : null,
        isset($data["sagSol"]) && is_scalar($data["sagSol"]) ? (string) $data["sagSol"] : null,
        isset($data["birlikteYapilanIslemSUTKodu"]) && is_scalar($data["birlikteYapilanIslemSUTKodu"]) ? (string) $data["birlikteYapilanIslemSUTKodu"] : null,
        isset($data["birlikteYapilanIslemHizmetSunucuRefNo"]) && is_scalar($data["birlikteYapilanIslemHizmetSunucuRefNo"]) ? (string) $data["birlikteYapilanIslemHizmetSunucuRefNo"] : null,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
        "kodsuzMalzemeAdi" => $this->kodsuzMalzemeAdi,
        "adet" => $this->adet,
        "barkod" => $this->barkod,
        "hizmetSunucuRefNo" => $this->hizmetSunucuRefNo,
        "islemSiraNo" => $this->islemSiraNo,
        "islemTarihi" => $this->islemTarihi,
        "kodsuzMalzemeFiyati" => $this->kodsuzMalzemeFiyati,
        "malzemeKodu" => $this->malzemeKodu,
        "malzemeTuru" => $this->malzemeTuru !== null ? $this->malzemeTuru->value : null,
        "paketHaric" => $this->paketHaric,
        "katkiPayi" => $this->katkiPayi,
        "ozelDurum" => $this->ozelDurum,
        "kdv" => $this->kdv,
        "bransKodu" => $this->bransKodu,
        "drTescilNo" => $this->drTescilNo,
        "firmaTanimlayiciNo" => $this->firmaTanimlayiciNo,
        "cokluOzelDurum" => $this->cokluOzelDurum,
        "malzemeSatinAlisTarihi" => $this->malzemeSatinAlisTarihi,
        "donorId" => $this->donorId,
        "ihaleKesinlesmeTarihi" => $this->ihaleKesinlesmeTarihi,
        "ikNoAlimNo" => $this->ikNoAlimNo,
        "bayiNo" => $this->bayiNo,
        "seriNo" => $this->seriNo,
        "lotNo" => $this->lotNo,
        "kullanimBildirimID" => $this->kullanimBildirimID,
        "raporTakipNo" => $this->raporTakipNo,
        "sagSol" => $this->sagSol,
        "birlikteYapilanIslemSUTKodu" => $this->birlikteYapilanIslemSUTKodu,
        "birlikteYapilanIslemHizmetSunucuRefNo" => $this->birlikteYapilanIslemHizmetSunucuRefNo,
        ];
    }
}
