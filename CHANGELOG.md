# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.8.16] — 2027-01-01

### Changed

- **Synced package + pinned bundle updated to spec v0.20.1** (privacy
  placeholders): two scenario contracts carry `SYNTHETIC_*` placeholders only
  in their personal columns, and nineteen identity, name, contact and
  address columns are `sensitive: true` and recommend synthetic-only values
  (69 → 88) — `KemikIligiTCIleOkuGirisDVO::$tcNo`,
  `YesilKartliSevkliHastaGirisDVO::$hastaTCKNo`, the commitment holder's
  address, phone number, e-mail and name on `TaahhutDVO`, and the
  physicians' names `$drAdi` / `$drSoyadi` on four DTOs. No DTO property,
  type or rule changes: the package keeps 235 DTO classes and 133 rule
  classes.

### Added

- **Privacy placeholder tests** (3): every personal column of every scenario
  on the pinned bundle is a `SYNTHETIC_*` placeholder and no 11-digit value
  is published; the nineteen flagged columns arrive as sensitive; and the
  package's own tests carry no person-shaped example value — the last test
  scans them.

### Fixed

- **The package's own tests carry placeholders only.** The generated-rules
  tests used a citizen-ID shaped number for `hastaTCKimlikNo`; they use
  `SYNTHETIC_1` now — eleven characters, the column's maximum (`max:11`),
  so the payload still passes the generated rules.

## [0.8.15] — 2027-01-01

### Changed

- **Synced package + pinned bundle updated to spec v0.20.0** (the ÜTS
  kesinleştirme methods): 235 DTO classes, 82 enums, 133 rule classes; 80
  methods and 13 scenarios on the bundle. BundleLoader pins track v0.20.0.
- **Note:** positional constructor arguments of `MalzemeBilgisiDVO` shift —
  the three new columns follow `$bayiNo`; use named arguments or
  `fromArray()`.
- **`SonucKodu` gains four codes** from the guide's error catalog (s.43-44):
  `0963` invoice before the ÜTS confirmation, `0964` data differing from
  the notification, `0965` missing notification number, `0966` notification
  sent with another service line.

### Added

- **The three tracking columns of a material line** (guide s.48; the
  line's table prints only `bayiNo`, so the spec registers them with the
  page's provenance at confidence `inferred`):
  `MalzemeBilgisiDVO::$seriNo`, `::$lotNo`, `::$kullanimBildirimID`.
- **The ÜTS kesinleştirme methods** — eight DTO classes, four rule classes
  and the `UtsKesinlestirmeDurum` enum (`E` kesinleştirilmiş ürün, `H`
  kesinleştirilmemiş ürün). `utsKullanimKesinlestirme`,
  `utsKullanimKesinlestirmeSorgu` and `utsKullanimKesinlestirmeIptal`
  resolve on the bundle and are callable through `ClaimSession::call()`
  and `MedulaClient::call()`; they have no typed wrapper yet. The identity
  columns `UtsKesinlestirmeSorguGirisDVO::$tckNo` and
  `UTSKesinlestirmeKayitDVO::$TCKimlikNo` are sensitive and recommend
  synthetic-only values.
- **ÜTS contract tests** (9) and an **end-to-end flow** against sandbox
  v0.8.8: the invoice of a takip with an unconfirmed unit-tracked material
  is refused with `0963`, the query answers `E` once the confirmation is
  made, and the invoice then goes through.

## [0.8.14] — 2026-12-26

### Changed

- **Synced package + pinned bundle updated to spec v0.19.1** (every
  sensitive field recommends synthetic-only values; the spec's validator
  enforces the rule). No DTO property, type or rule changes: the package
  keeps 227 DTO classes and 129 rule classes. The docblocks of
  `KemikIligiTCIleOkuCevapDVO::$kemikIligiCevapDVO`,
  `TakipBilgisiCevapDVO::$evrakRefNo` and `::$saglikTesisKodu` carry two
  guide-slip notes from the spec. BundleLoader pins track v0.19.1
  (227 DVOs).

### Added

- **Synthetic-only flag tests** (2): the pinned bundle recommends
  synthetic-only values on all 67 `sensitive: true` fields, and the synced
  DTOs carry the two annotations.

## [0.8.13] — 2026-12-25

### Changed

- **Synced package + pinned bundle updated to spec v0.19.0** (the field
  audit's candidate list is closed). `KemikIligiIslemDuzeltmeCevapDVO` now
  carries its columns in the guide's order — `hastaTcNo`, `islemTarihi`,
  `islemKodu`, `yeniIslemKodu`, `bildirimNo`, `sonucKodu`, `sonucMesaji`;
  the result pair had stood third and fourth. BundleLoader pins track
  v0.19.0 (227 DVOs).
- **Note:** positional constructor arguments of
  `KemikIligiIslemDuzeltmeCevapDVO` and `EngellilikRaporDVO` shift — use
  named arguments or `fromArray()`.

### Added

- Recovered columns: `KemikIligiIslemDuzeltmeCevapDVO::$islemKodu` (the SUT
  operation code being corrected, echoed by the response) and the three
  dates of `EngellilikRaporDVO` — `$muracaatTarihi`, `$raporTarihi`,
  `$raporBitisTarihi`. `EngellilikRaporDVORules` marks the dates
  `required|date|max:10` (Tablo 4.9.1.g says Evet).
- **Final-column tests** (2): the correction response and the disability
  report through `fromArray`/`toArray` and the rule class.

## [0.8.12] — 2026-12-25

### Changed

- **Synced package + pinned bundle updated to spec v0.18.0** (the
  hizmet-kayit columns completed). **Five columns change DTO:**
  `tahlilTipi`, `birim`, `sagSol`, `ayniFarkliKesi` and `aciklama` move
  from `TahlilBilgisiDVO` to **`TahlilSonucDVO`** (Tablo 4.2.1.j.1,
  s.228-231) — send them on each row of `TahlilBilgisiDVO::$tahlilSonuclari`.
  `TahlilSonucDVO` is an input row and gets a rule class of its own
  (`TahlilSonucDVORules`; the package carries 129 rule classes).
- `DisBilgisiDVO::$ayniFarkliKesi` is typed `AyniFarkliKesi` (was `string`):
  the five values Tablo 4.2.1.e prints match the enum.
- **Note:** positional constructor arguments of `TahlilBilgisiDVO` and
  `TahlilSonucDVO` shift — use named arguments or `fromArray()`.
  `TahlilBilgisiDVO::$Adet` is the guide's own print of the quantity column
  (capital A, s.227). BundleLoader pins track v0.18.0 (227 DVOs).

### Added

- Recovered columns: `DisBilgisiDVO::$ozelDurum`, `$disTaahhutNo`,
  `$cokluOzelDurum` and `$raporTakipNo`; `MajistralIlacDVO::$preparatAdet`;
  `TahlilBilgisiDVO::$Adet` and `$tahlilSonuclari`;
  `HastaYatisBilgisiDVO::$yatakKodu`.
- **Hizmet-kayit column tests** (4): the dental record, the magistral drug
  and the stay, the lab result row and the lab test — each through
  `fromArray`/`toArray` and its rule class.

## [0.8.11] — 2026-12-18

### Changed

- **Synced package + pinned bundle updated to spec v0.17.0** (the
  registry-wide attribute audit). **Two parameter names change** — the
  guide's spelling wins: `MajistralHamMaddeDVO::$majistralHamMadde` (was
  `majistralHamMaddeKodu`; "kodu" belongs to the guide's plain-language
  column, Tablo 4.2.1.f.1.1) and
  `TakipFormuDiabetEgitimiDVO::$grupEgitimiSayisi` (was
  `grupEgitimSayisi`, Tablo 4.6.1.f). The rule classes follow. Code that
  sets the old properties by name must switch.
- **`AnalikRaporDVORules` marks `isKontTarihi` `nullable`** (it was
  `required`): the guide marks it "hayır" and makes it mandatory only while
  the hospital stay continues (`yatisDevam` H, Tablo 4.4.1.f) — enforce that
  in your own request layer.
- Response DTOs carry the corrected required flags
  (`RaporSorguCevapDVO::$raporBilgileri`, `ImzaliRaporDVO::$maluliyetRaporu`
  and `$engellilikRaporu`; Tablo 4.9.7 marks them Evet) and lengths
  (`ProvizyonCevapDVO::$sonucKodu` 4). BundleLoader pins track v0.17.0
  (227 DVOs).

### Added

- **Attribute audit tests** (5): the two renamed parameters through
  `fromArray`/`toArray` and their rule classes, the optional return-to-work
  date in the maternity report, and the signed-report objects.

## [0.8.10] — 2026-12-18

### Changed

- **Synced package + pinned bundle updated to spec v0.16.0** (the invoice
  contract completed). `FaturaGirisDVO` gained the five green-card referral
  columns (`yesilKartSevkEdilenBransKodu`, `…TesisKodu`, `…TesisAdi`,
  `…TakipTipi`, `…Aciklama`); `FaturaCevapDVO` gained `hastaBasvuruNo`,
  `faturaRefNo`, `hataliKayitlar` and `faturaDetaylari`. BundleLoader pins
  track v0.16.0 (227 DVOs).
- **`FaturaGirisDVORules` follows the guide (Tablo 4.3.1.a, s.240):**
  `ktsHbysKodu` is now `required` and `muvafakatVar` is `nullable` (it was
  `required` with `max:1`). The consent flag is mandatory only for
  uncontracted institutions — enforce that in your own request layer.
  `hastaTelefon` carries `max:10`, `hastaAdres` `max:100`.
- **`FaturaIptalCevapDVO` is the guide's three columns** (`sonucKodu`,
  `sonucMesaji`, `hataliKayitlar`). The properties `hataKodu`,
  `hataMesaji` and `faturaTeslimNo` were removed from it — they are columns
  of the row table and now live on `FaturaIptalHataliKayitDVO` rows.
- **Note:** recovered columns are inserted in guide order, so positional
  constructor arguments of `FaturaGirisDVO` and `FaturaCevapDVO` shift —
  use named arguments or `fromArray()`.

### Added

- DTO classes `FaturaHataDVO`, `FaturaDetayDVO` and
  `FaturaIptalHataliKayitDVO` (the three invoice row DVOs).
- **Fatura contract tests** (works with sandbox v0.8.3): the
  sixteen-column input, the corrected rule class, the invoice response with
  its detail row and operation lines, the cancellation response with its
  error rows, and two e2e checks — a saved invoice with two registered
  service lines, and a cancellation whose invoices do not exist.

### Removed

- The generated class `FaturaHizmetDetayDVO`: a v0.1 placeholder with no
  table in guide edition 3.1.1. The invoice's service lines are
  `HizmetDetayDVO` (`FaturaGirisDVO::hizmetDetaylari`).

## [0.8.9] — 2026-12-11

### Changed

- **Synced package + pinned bundle updated to spec v0.15.0** (the tracking
  read completed): `TakipDVO` — the response of `hasta-kabul-oku` and
  `update-tedavi-tipi` — gained the twenty-one guide columns the registry
  had been missing (Tablo 4.1.2.b): the result pair, the dates,
  `tesisKodu`, `donorTCKimlikNo`, `tedaviTuru`, `proviyonTipi`,
  `tedaviTipi`, `HastaBilgileri`, `faturaTeslimNo`, `sevkDurumu`, the
  newborn pair, `istisnaiHal`, `fatutaIptalHakki`, `faturaTarihi`,
  `hastaTelefon`, `hastaAdres`, `kurumSevkTalepNo`,
  `maluliyetSevkTarihi`. `TakipOkuGirisDVO` gained `yeniTedaviTipi`
  (optional in its rule class). BundleLoader pins track v0.15.0.
- **Note:** three names are the guide's own spellings and arrive verbatim
  on the wire — `proviyonTipi`, `fatutaIptalHakki` and `HastaBilgileri`
  (capital H; the admission response uses `hastaBilgileri`). The DTO
  properties carry the same names.
- **Note:** the recovered columns are inserted in guide order, so positional
  constructor arguments of `TakipDVO` and `TakipOkuGirisDVO` shift — use
  named arguments or `fromArray()`.

### Added

- **Tracking read tests** (works with sandbox v0.8.2): guide-ordered
  columns, enum coercion of the six code columns, the patient composite
  under the capital-letter key, the optional update column and its rule,
  and two e2e checks — the tracking record echoed from the admission and
  the treatment-type update kept for a later read.

## [0.8.8] — 2026-12-11

### Changed

- **Synced package + pinned bundle updated to spec v0.14.0** (the admission
  contract completed): three new DTO classes — `HastaBilgileriDVO`,
  `SigortaliAdliGecmisDVO`, `YeniDoganBilgiDVO` — and `ProvizyonGirisDVO`
  gained the eleven guide columns the registry had been missing
  (`donorTCKimlikNo`, `vakaTarihi`, `vakaIl`/`vakaIlce`,
  `kurumSevkTalepNo`, `maluliyetSevkTarihi`, …); `ProvizyonCevapDVO` gained
  `hastaBilgileri` and `sigortaliAdliGecmisi`; `MalzemeBilgisiDVO` gained
  `bransKodu`, `drTescilNo` and `firmaTanimlayiciNo` (`kdv` is required in
  its rule class). The bundle carries 225 DVOs; BundleLoader pins track
  v0.14.0.
- **Note:** the recovered columns are inserted in guide order, so positional
  constructor arguments of `ProvizyonGirisDVO` and `MalzemeBilgisiDVO`
  shift — use named arguments or `fromArray()`.

### Added

- **Admission contract tests** (works with sandbox v0.8.1): enum coercion
  and round trips of the patient, forensic-history and newborn DTOs, the
  recovered input and material columns through `fromArray`/`toArray`, and
  an e2e check that the sandbox's patient composite parses with exactly the
  guide's columns.

## [0.8.7] — 2026-12-11

### Changed

- **Synced package + pinned bundle updated to spec v0.13.0**: one new DTO
  class (`EKDSBelgeGerekenTakipDVO`, guide Tablo 4.1.22.c — the row behind
  the `ekdsBelgeGerekenTakipSorgu` response: thirteen guide-verbatim
  columns with a per-row result pair); the validation bundle now carries
  222 DVOs; BundleLoader pins track v0.13.0.

### Added

- **EKDS row tests** (works with sandbox v0.8.0): the row DTO's
  `fromArray`/`toArray` round trip over the guide's columns, and an e2e
  check that the sandbox's document-required row parses into the response
  and row DTOs with exactly the registered columns.

## [0.8.6] — 2026-11-28

### Added

- **L6 rules layer** (`RulesValidator`): an optional payload validator
  backed by the generated Laravel rule classes — adds the guide's
  `max:N` lengths and `in:...` membership lists on top of what the
  default `PayloadValidator` checks, with the same exception contract
  (`PayloadValidationException`). Opt in via the new fourth constructor
  argument of `MedulaClient`; the default behaviour is unchanged.
  Built on a bare Illuminate Validation Factory so the
  framework-agnostic core stays Laravel-independent.

### Changed

- `composer.json` now requires `illuminate/validation`
  (`^11.0|^12.0`) — the rules layer runs on it.
- `PayloadValidatorInterface` extracted; `PayloadValidator` implements
  it.

## [0.8.5] — 2026-11-28

### Added

- **Typed request builders** (client backlog): the session methods
  (`hastaKabul`, `hizmetKayit`, `faturaKayit`, `call`) now accept the
  generated input-DVO objects directly — normalized via `toArray()`
  before validation. Enum-bound fields take the generated enum objects;
  `toArray` maps them back to guide codes.

### Changed

- **Identifier injection treats explicit NULLs as unset** (DTO `toArray`
  carries null for every unset field): the session identifiers still
  fill them — explicit non-null payload values keep winning.

## [0.8.4] — 2026-11-28

### Changed

- **Synced package + pinned bundle updated to spec v0.12.0** (the final
  four guide §4.1 methods): 9 new DTO classes (YesilKartli×3,
  Degistir×4, Mustehaklik×2) and the corresponding rule classes; the
  validation bundle now carries 77 methods / 221 DVOs; BundleLoader pins
  track v0.12.0.

## [0.8.3] — 2026-11-28

### Added

- **Scenario replay over the client stack** (tracks sandbox v0.7.4+):
  `MedulaClient::callScenario(methodId, scenarioId, payload = [])` and
  `ClaimSession::callScenario(...)` — the scenario contract is replayed
  verbatim (payload validation is skipped, the replay form is an empty
  payload) and the replay-echoed identifiers (guide s.143) are adopted
  by the session, so an under-18 9000 replay can feed follow-up calls.

### Changed

- **`Transport::call` gained an optional `$scenarioId` parameter**
  (implementations updated accordingly); the sandbox HTTP transport
  forwards it in the call body.
- **Pinned bundle resynced to spec v0.11.0** — `sync-dto` now also
  pulls `resources/bundle.json` alongside the generated package (it had
  silently stayed at v0.4.0); BundleLoader pins track v0.11.0 counts.

## [0.8.2] — 2026-11-28

### Changed

- **Synced package updated to spec v0.11.0** (code-list visual pass):
  `IstisnaiHal` gained the four letter codes I/M/B/V (I İş kazası,
  M Meslek Hastalığı, B Madde Bağımlılığı, V Acil Hal — guide s.158);
  `DevredilenKurum` is now the numeric-only 31-value list (the letter
  codes were misattributed there earlier); `ProvizyonGirisDVORules`
  in: list follows the corrected enum.

## [0.8.1] — 2026-11-27

### Changed

- **islemBilgileri composite pin** (tracks sandbox v0.7.2): the
  sandbox's service-registration response now composes one
  KayitliIslemBilgisiDVO row per submitted service line
  (guide Tablo 4.2.1.m, s.235) — the e2e test asserts the rows, the
  refNo echo and the session's last islemSiraNo instead of the old
  empty-array pin.

## [0.8.0] — 2026-11-27

### Added

- **Output-DTO e2e tests** (works with sandbox v0.7.1): the sandbox's
  DVO-driven generic response composition is now proven compatible with
  the generated output DTO contracts — every HTTP result parses back
  into its output DVO via `fromArray` (`ProvizyonCevapDVO` with the
  `takipler` echo composite, `HizmetKayitCevapDVO` with `hataliKayitlar`
  and the `islemBilgileri` composite, `FaturaCevapDVO` with
  `faturaTeslimNo`).

### Changed

- **Synced package updated to spec v0.10.0**: `SonucKodu` gained the
  guide-verified `9000` case (`UyariMesajiIleBasarili`) — the guide's
  success-with-warning code, not an error (spec pages 103/143).

## [0.7.0] — 2026-11-21

### Added

- **Generated rules integration** (works with spec v0.8.0): the synced
  package now carries `ClaimBridge\Medula\Rules\<Domain>\` — one Laravel
  rule class per input DVO — consumed directly via
  `Validator::make($payload, ProvizyonGirisDVORules::rules())`.
- **Rules integration tests** (5): valid payload passes, missing required
  fields report through `failed()`, enum-bound fields reject codes outside
  the guide's `in:` list, optional fields stay nullable.

## [0.6.0] — 2026-11-21

### Added

- **Generated DTO package integration**: `scripts/sync-dto.mjs` fetches the
  spec repository's generated PHP package (81 string-backed enums + 212
  readonly DTO classes, guide 3.1.1) into `generated/` through the git
  blobs API (fresh content, never CDN-stale; uses `GITHUB_TOKEN` /
  `gh auth token` to avoid rate limits). PSR-4 autoload now maps
  `ClaimBridge\Medula\` over both `src/` and `generated/`.
- **DTO integration tests**: `fromArray()` enum coercion
  (`TakipTipi::Normal` from `"N"`), unknown-code → null semantics,
  `toArray()` round-trip back to codes, and a typed-payload flow through
  `MedulaClient::hastaKabul()`.
- CI: DTO sync + autoloader regeneration before every test and e2e run.

## [0.5.0] — 2026-11-19

### Added

- **Laravel adapter** (the thin shell on the stable core, per the
  four-layer architecture):
  - `ClaimBridgeServiceProvider` — container bindings driven by
    `config/claimbridge.php`: `claimbridge.bundle` (singleton),
    `claimbridge.client` (singleton, driver-selected transport:
    `fake` | `sandbox-http`), `claimbridge.session` (fresh per
    resolution). Publishable config via `php artisan
vendor:publish --tag=claimbridge-config`.
  - `ClaimBridge` facade over the client singleton
    (`ClaimBridge::hastaKabul(...)`, `hizmetKayit(...)`,
    `faturaKayit(...)`, `call(...)`).
  - Auto-discovery via composer `extra.laravel` (provider + alias).
- Adapter tested with `orchestra/testbench` (5 tests): singleton
  semantics, default fake driver, facade proxying, sandbox-http driver
  binding, per-resolution session factory.

## [0.4.0] — 2026-11-19

### Added

- **`SandboxHttpTransport`** (PSR-18): session-aware HTTP transport for the
  sandbox's session-based service (sandbox v0.5.0+) — lazily creates a
  session, routes calls through `POST /sessions/:id/call`, wraps network/HTTP
  failures in `TransportException` with the previous throwable. Ships with
  `SandboxHttpTransport::discover()` (php-http/discovery) so consumers can
  use any PSR-18 client without hard-coding one.
- **`LoggingTransport`** (PSR-3 decorator) and **`RetryTransport`** (retries
  transport failures for idempotent read/sorgu methods only — registration
  and invoice submissions are never retried).
- **Real end-to-end**: a dedicated e2e flow (admission → service → invoice →
  duplicate rejection over HTTP, sandbox `SANDBOX_3001` verbatim) both locally
  and as a CI job that clones the sandbox, serves it and runs the client
  against it.

## [0.3.0] — 2026-11-19

### Added

- **Enum validation**: enum-bound fields (7 on `ProvizyonGirisDVO` alone; 23
  enums in the bundle) are validated against the guide-verified code lists —
  invalid values fail fast with `PayloadEnumException` (`fieldPath` + `enumId`)
  before anything reaches the transport. Null values and dangling enumRefs are
  skipped defensively.
- **`ClaimSession`**: episode-scoped session mirroring the sandbox's workflow
  semantics — successful results adopt their identifiers (takipNo,
  hastaBasvuruNo, islemSiraNo, faturaTeslimNo, ...), later calls auto-inject
  them into payloads for fields the method's input DVO declares, explicit
  payload values win, and failing results never poison the session.

## [0.2.0] — 2026-11-19

### Added

- Exception hierarchy: `ClaimBridgeException` marker interface;
  `PayloadValidationException`, `TransportException` and
  `UnexpectedResultException` implement it. SANDBOX_* result codes remain
  data, not exceptions.
- Response contract enforcement: responses without `sonucKodu` /
  `sonucMesaji` strings now fail fast with `UnexpectedResultException`.
- Optional PSR-3 logging hook: `MedulaClient` logs every completed call at
  info level (`claimbridge.call`) with `methodId` and `sonucKodu` context.
- Quality gates: PHPStan (max level) and Laravel Pint, wired into
  `composer check` and CI.
- Governance: `SECURITY.md`, `CHANGELOG.md`, `CITATION.cff`.

## [0.1.0] — 2026-11-19

### Added

- Contract layer: pinned spec bundle (v0.4.0) loading, DVO required-field
  payload validation (client-side fail-fast, `missingFieldPath` semantics,
  linked-takip `hastaTCKimlikNo` exception).
- `Transport` interface with `FakeTransport` replay transport.
- `CallResult` with property access and `isSuccess()`.
- `MedulaClient` typed methods: `hastaKabul()`, `hizmetKayit()`,
  `faturaKayit()`, plus generic `call()`.
- Docker-based development loop (composer:2 image, no host PHP).
