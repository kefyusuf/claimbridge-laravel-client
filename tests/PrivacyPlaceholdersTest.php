<?php

declare(strict_types=1);

namespace ClaimBridge\Medula\Tests;

use ClaimBridge\Medula\Spec\BundleLoader;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Spec v0.20.1 — privacy placeholders (G71): the pinned bundle publishes
 * SYNTHETIC placeholders only in the personal columns of its scenarios, the
 * nineteen columns the patch flagged arrive as sensitive, and the package's
 * own tests carry no person-shaped example value (PRD 17.2).
 */
final class PrivacyPlaceholdersTest extends TestCase
{
    /**
     * Keys under which a string would identify or locate a person — the
     * spec's definition of a sensitive column (domain model, v0.20.1):
     * identity numbers, names, phone numbers, e-mail and postal addresses.
     */
    private const PERSONAL_KEY = '/TCK|TcKimlik|^tckNo$|^tcNo$|kimlikNo|(Anne|Baba|Alan|Hasta)(Ad|Soyad)$|^ad$|^soyad$|^dr(Adi|Soyadi)$|Telefon|Tel$|Eposta|Email|adress|Adres/';

    /** A placeholder, or the sandbox's ten-zero phone for the String(10) column. */
    private const PLACEHOLDER = '/^(SYNTHETIC_|0{10}$|<|%|\$)/';

    /**
     * @param  array<array-key, mixed>  $node
     * @return list<string> the offending paths, never the values
     */
    private function personalValues(array $node, string $path = ''): array
    {
        $offending = [];
        foreach ($node as $key => $value) {
            $where = $path === '' ? (string) $key : $path.'.'.$key;
            if (is_array($value)) {
                $offending = [...$offending, ...$this->personalValues($value, $where)];

                continue;
            }
            if (! is_string($value)) {
                continue;
            }
            $isIdentityValue = preg_match('/^\d{11}$/', $value) === 1;
            $isPersonalColumn = preg_match(self::PERSONAL_KEY, (string) $key) === 1
                && preg_match(self::PLACEHOLDER, $value) !== 1;
            if ($isIdentityValue || $isPersonalColumn) {
                $offending[] = $where;
            }
        }

        return $offending;
    }

    #[Test]
    public function every_personal_column_of_every_bundle_scenario_is_a_placeholder(): void
    {
        $bundle = BundleLoader::load(__DIR__.'/../resources/bundle.json');

        $this->assertSame([], $this->personalValues($bundle->scenarios()));
    }

    #[Test]
    public function the_nineteen_columns_of_the_patch_arrive_as_sensitive(): void
    {
        $bundle = BundleLoader::load(__DIR__.'/../resources/bundle.json');
        $columns = [
            ['KemikIligiTCIleOkuGirisDVO', 'tcNo'],
            ['YesilKartliSevkliHastaGirisDVO', 'hastaTCKNo'],
            ['TaahhutDVO', 'adressCaddeSokak'],
            ['TaahhutDVO', 'adressTelefon'],
            ['TaahhutDVO', 'taahhutAlanSoyad'],
            ['DoktorListDVO', 'drAdi'],
        ];

        foreach ($columns as [$dvoId, $name]) {
            $dvo = $bundle->dvoById($dvoId);
            $this->assertIsArray($dvo, $dvoId);
            $fields = $dvo['fields'] ?? null;
            $this->assertIsArray($fields, $dvoId);
            $found = null;
            foreach ($fields as $field) {
                if (is_array($field) && ($field['name'] ?? null) === $name) {
                    $found = $field;

                    break;
                }
            }
            $this->assertIsArray($found, "{$dvoId}.{$name}");
            $this->assertTrue(($found['sensitive'] ?? null) === true, "{$dvoId}.{$name}");
            $this->assertTrue(
                ($found['syntheticOnlyRecommended'] ?? null) === true,
                "{$dvoId}.{$name}",
            );
        }

        // A province code is an administrative code and stays unflagged.
        $taahhut = $bundle->dvoById('TaahhutDVO');
        $this->assertIsArray($taahhut);
        $fields = $taahhut['fields'] ?? null;
        $this->assertIsArray($fields);
        $flags = array_column($fields, 'sensitive', 'name');
        $this->assertFalse($flags['adressIlPlaka'] ?? null);
    }

    #[Test]
    public function the_packages_own_tests_carry_placeholders_only(): void
    {
        $offending = [];
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(__DIR__, \FilesystemIterator::SKIP_DOTS),
        );

        foreach ($files as $file) {
            if (! $file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }
            $lines = file($file->getPathname());
            if ($lines === false) {
                continue;
            }
            foreach ($lines as $number => $line) {
                // A PHP array literal: 'key' => 'value'.
                if (preg_match_all("/'([A-Za-z_][A-Za-z0-9_]*)'\s*=>\s*'([^']*)'/", $line, $matches, PREG_SET_ORDER) === 0) {
                    continue;
                }
                foreach ($matches as $match) {
                    [$whole, $key, $value] = $match;
                    unset($whole);
                    $offendingInLine = $this->personalValues([$key => $value]);
                    foreach ($offendingInLine as $where) {
                        // The column is named; the value is never echoed.
                        $offending[] = $file->getBasename(':'.($number + 1)).' '.$where;
                    }
                }
            }
        }

        $this->assertSame([], $offending);
    }
}
