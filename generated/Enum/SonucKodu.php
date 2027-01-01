<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Enum;

/**
 * Sonuc Kodu (guide 3.1.1, page 165).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
enum SonucKodu: string
{
    case IslemBasarili = "0000"; // Islem Basarili
    case UyariMesajiIleBasarili = "9000"; // Uyari Mesaji ile Basarili
    case UTSKesinlestirmesiYapilmamisMalzeme = "0963"; // UTS Kesinlestirmesi Yapilmamis Malzeme
    case UTSBildirimiIleVerilerUyusmuyor = "0964"; // UTS Bildirimi ile Veriler Uyusmuyor
    case KullanimBildirimIDZorunlu = "0965"; // Kullanim Bildirim ID Zorunlu
    case KullanimBildirimiBaskaIslemleGonderilmis = "0966"; // Kullanim Bildirimi Baska Islemle Gonderilmis
}
