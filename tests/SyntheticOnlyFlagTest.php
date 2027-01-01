<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Dto\HastaKabul\KemikIligiTCIleOkuCevapDVO;
use ClaimBridge\Medula\Dto\YardimciIslemler\TakipBilgisiCevapDVO;
use ClaimBridge\Medula\Spec\BundleLoader;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.19.1 — sensitive fields recommend synthetic-only values (G69):
 * 33 flags corrected; the spec's validator now enforces the rule.
 */
final class SyntheticOnlyFlagTest extends TestCase
{
    #[Test]
    public function pinned_bundle_recommends_synthetic_only_values_on_every_sensitive_field(): void
    {
        $bundle = BundleLoader::load(__DIR__.'/../resources/bundle.json');

        $sensitive = [];
        $notRecommended = [];
        foreach ($bundle->dvos as $dvo) {
            $fields = $dvo['fields'] ?? null;
            $id = $dvo['id'] ?? null;
            if (! is_array($fields) || ! is_string($id)) {
                continue;
            }

            foreach ($fields as $field) {
                if (! is_array($field)) {
                    continue;
                }
                $name = $field['name'] ?? null;
                if (! is_string($name) || ($field['sensitive'] ?? false) !== true) {
                    continue;
                }

                $key = $id.'.'.$name;
                $sensitive[] = $key;
                if (($field['syntheticOnlyRecommended'] ?? false) !== true) {
                    $notRecommended[] = $key;
                }
            }
        }

        // 88 = the 67 of v0.19.1, the two ÜTS identity columns of v0.20.0 and
        // the nineteen identity, name, contact and address columns of v0.20.1.
        $this->assertCount(88, $sensitive);
        $this->assertSame([], $notRecommended);
    }

    #[Test]
    public function synced_dtos_carry_the_two_guide_slip_annotations(): void
    {
        // Tablo 4.1.20.b (s.184): the guide points at the düzeltme response.
        $kemikIligi = new \ReflectionProperty(KemikIligiTCIleOkuCevapDVO::class, 'kemikIligiCevapDVO');
        $this->assertStringContainsString(
            'the item table is Tablo 4.1.18.b',
            $kemikIligi->getDocComment() ?: '',
        );

        // Tablo 4.5.8.b (s.295): two rows repeated from the input table.
        $evrakRefNo = new \ReflectionProperty(TakipBilgisiCevapDVO::class, 'evrakRefNo');
        $this->assertStringContainsString(
            'repeat the first two rows of Tablo 4.5.8.a',
            $evrakRefNo->getDocComment() ?: '',
        );
    }
}
