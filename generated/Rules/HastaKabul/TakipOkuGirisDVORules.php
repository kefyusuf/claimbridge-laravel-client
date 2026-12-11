<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Rules\HastaKabul;

/**
 * Laravel validation rules for TakipOkuGirisDVO — guideVersion 3.1.1, page 164.
 *
 * Conditional exceptions from the guide are annotated inline; a field
 * marked required with a linked-takip-style exception stays 'required' —
 * apply the exception in your own request layer (Laravel sometimes/required_without).
 *
 * @deprecated Generated artifact — do not edit by hand.
 */
final class TakipOkuGirisDVORules
{
    /** @return array<string, array<int, string>> */
    public static function rules(): array
    {
        return [
        "saglikTesisKodu" => ['required', 'integer'],
        "takipNo" => ['required', 'string'],
        // conditional: UpdateTedaviTipi call (method that changes the treatment type)
        "yeniTedaviTipi" => ['nullable', 'integer'],
        "ktsHbysKodu" => ['required', 'string'],
        ];
    }
}
