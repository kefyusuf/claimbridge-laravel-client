<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Rules\FaturaKayit;

/**
 * Laravel validation rules for UTSKesinlestirmeKayitMalzemeDVO — guideVersion 3.1.1, page 246.
 *
 * Conditional exceptions from the guide are annotated inline; a field
 * marked required with a linked-takip-style exception stays 'required' —
 * apply the exception in your own request layer (Laravel sometimes/required_without).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class UTSKesinlestirmeKayitMalzemeDVORules
{
    /** @return array<string, array<int, string>> */
    public static function rules(): array
    {
        return [
        "hizmetSunucuRefNo" => ['required', 'string'],
        "takipNo" => ['required', 'string'],
        ];
    }
}
