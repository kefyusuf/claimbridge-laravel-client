<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Enum;

/**
 * Urun Kesinlestirme Bilgisi (guide 3.1.1, page 248).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
enum UtsKesinlestirmeDurum: string
{
    case KesinlestirilmisUrun = "E"; // Kesinlestirilmis urun
    case KesinlestirilmemisUrun = "H"; // Kesinlestirilmemis urun
}
