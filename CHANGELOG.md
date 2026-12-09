# Changelog
All notable changes to this project will be documented in this file. For previous changes, refer to the [CHANGELOG-0.x.md](https://github.com/facile-it/paraunit/blob/0.12.x/CHANGELOG-0.x.md) document.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).
## Unreleased
* Disallow passthrough of four of the new CLI options introduced by PHPUnit 13.5:
  * `--json`
  * `--log-json`
  * `--details-limit`
  * `--show-effective-configuration`
* ...

## [2.13.0] - 2026-10-02
* Add `--timeout`, `--cache-test-index` and `--do-not-cache-test-index` to the options allowed with `--pass-through` [#425](https://github.com/facile-it/paraunit/pull/425)
* Add `--jsonl` coverage report format, mirroring PHPUnit's `--coverage-jsonl` option (requires `phpunit/php-code-coverage` 14.4+) [#425](https://github.com/facile-it/paraunit/pull/425)

## [2.12.0] - 2026-09-14
* Support PHPUnit 13.1+
* Drop support for PHPUnit below 13.1
* Drop support for PHP below 8.4

## [2.11.0] - 2026-05-09
* Drop `ext-pcntl` requirement to a suggested dependency [#386](https://github.com/facile-it/paraunit/pull/386)
* Respect PHPUnit configuration about displaying warning, deprecations, notices and add new CLI options mirroring PHPUnit's: [#383](https://github.com/facile-it/paraunit/pull/383)
    * `--display-warnings`
    * `--display-deprecations`
    * `--display-phpunit-deprecations`
    * `--display-notices`
    * `--display-all-issues`
* Implement `--stop-on-*` options, mimicking PHPUnit's; all options affect both Paraunit and the underlying PHPUnit process: [#388](https://github.com/facile-it/paraunit/pull/388)
    * `--stop-on-defect`
    * `--stop-on-error`
    * `--stop-on-failure`
    * `--stop-on-warning`
    * `--stop-on-risky`
    * `--stop-on-deprecation`
    * `--stop-on-phpunit-deprecation`
    * `--stop-on-notice`
    * `--stop-on-skipped`
    * `--stop-on-incomplete`

## [2.10.0] - 2026-04-23
* Suppress output for test issues that are ignored [#381](https://github.com/facile-it/paraunit/pull/381)

## [2.9.0] - 2026-04-20
* Add coverage cache warmup [#379](https://github.com/facile-it/paraunit/pull/379)
* Fix transient dependencies [#373](https://github.com/facile-it/paraunit/pull/373)

## [2.8.0] - 2026-02-23
* Support PHPUnit 13 [#356](https://github.com/facile-it/paraunit/pull/356)
* Map notices as new test issues [#305](https://github.com/facile-it/paraunit/pull/305)

## [2.7.1] - 2025-11-04
* Add support for Symfony 8 [#344](https://github.com/facile-it/paraunit/pull/344), thanks @Kocal

## [2.7.0] - 2025-08-23
* Fix and improve detection of abnormal terminations [#330](https://github.com/facile-it/paraunit/pull/330)
* Report PHPUnit deprecations as a separate test issue [#304](https://github.com/facile-it/paraunit/pull/304)
* Reject `--check-php-configuration` PHPUnit option since it doesn't run any test [#325](https://github.com/facile-it/paraunit/pull/325)

## [2.6.0] - 2025-03-04
* Deprecations details are now shown according to the PHPUnit config [#303](https://github.com/facile-it/paraunit/pull/303), thanks @garak

NB: the config attribute in the PhpUnit configuration is `displayDetailsOnTestsThatTriggerDeprecations`. Since this value is `false` by default, in this version the deprecations will be hidden. If you want to replicate the previous behavior, set the attribute to `true` in your configuration.

## [2.5.0] - 2025-02-08
* Add PHPUnit 12 support [#297](https://github.com/facile-it/paraunit/pull/297)
* Add PHP 8.4 support [#279](https://github.com/facile-it/paraunit/pull/279)

## [2.4.0] - 2024-09-25
### Added
* `--exclude-testsuite` option [#273](https://github.com/facile-it/paraunit/pull/273), thanks @raffaelecarelle
* `--test-suffix` option [#273](https://github.com/facile-it/paraunit/pull/273), thanks @raffaelecarelle

## [2.3.4] - 2024-08-07
 * Fix PHPUnit 11.3 compat [#260](https://github.com/facile-it/paraunit/pull/260), thanks @kubawerlos
 * Reduce package footprint by updating .gitattributes [#261](https://github.com/facile-it/paraunit/pull/261), thanks @kubawerlos

## [2.3.3] - 2024-06-06
 * Avoid generating a warning when writing test logs [#250](https://github.com/facile-it/paraunit/pull/250)

## [2.3.2] - 2024-04-29
 * Add PHPUnit version info [#213](https://github.com/facile-it/paraunit/pull/213)
 * Deduplicate correctly the test files recap at the end of the execution [#241](https://github.com/facile-it/paraunit/pull/241)

## [2.3.1] - 2024-02-06
 * Fix support for PHPUnit 11, due to dependency conflicts [#230](https://github.com/facile-it/paraunit/pull/230)

## [2.3.0] - 2024-02-02
 * Add support for PHPUnit 11 [#225](https://github.com/facile-it/paraunit/pull/225)
 * Bump PHPUnit requirement to a minimum of 10.5.4 [#227](https://github.com/facile-it/paraunit/pull/227)

## [2.2.3] - 2023-11-30
 * Add support for Symfony 7 [#2220](https://github.com/facile-it/paraunit/pull/220)

## [2.2.2] - 2023-10-06
 * Add support for PHPUnit 10.4 [#218](https://github.com/facile-it/paraunit/pull/218)

## [2.2.1] - 2023-08-30
 * Add output when failing due to PHPUnit runner errors (i.e. with an empty data provider) [#217](https://github.com/facile-it/paraunit/pull/217)

## [2.2.0] - 2023-06-08
 * Add `--cobertura` coverage report format, useful for [GitLab test code coverage visualization](https://docs.gitlab.com/ee/ci/testing/test_coverage_visualization.html#php-example) [#206](https://github.com/facile-it/paraunit/pull/206)

## [2.1.0] - 2023-05-03
 * Add `--sort=random` option to execute test classes in random order

## [2.0.1] - 2023-04-28
## Fixed
 * Fix handling of second outcome on last test of class (i.e. deprecation emitted after the last test has passed) [#204](https://github.com/facile-it/paraunit/pull/204)

## [2.0.0] - 2023-03-06
### Added
 * Support for PHPUnit 10
 * `--pass-through` option [#194](https://github.com/facile-it/paraunit/pull/194)
### Changed
 * The integration mechanic with PHPUnit has now changed, and it now leverages the new [event system](https://github.com/sebastianbergmann/phpunit/issues/4676); to do that, Paraunit will need a bootstrap extension registered in the PHPUnit XML config; at the first run without it, Paraunit will ask if you want to add it automatically [#186](https://github.com/facile-it/paraunit/pull/186)
### Removed
 * Drop support for PHPUnit < 10 

## [1.3.1] - 2024-10-03
 * Avoid passing `--testsuite` option to PHPUnit when running with chunks [#276](https://github.com/facile-it/paraunit/pull/276)   

## [1.3.0] - 2022-06-15
### Added
 * Add `--chunk-size` option [#164](https://github.com/facile-it/paraunit/pull/164)
 * Add native enabling of Xdebug coverage mode [#170](https://github.com/facile-it/paraunit/pull/170)
 * Report full process output when in debug mode [#170](https://github.com/facile-it/paraunit/pull/170)
 * Add support for Symfony 6 [#168](https://github.com/facile-it/paraunit/pull/168)
### Removed
 * Drop support for Symfony < 4.4 [#168](https://github.com/facile-it/paraunit/pull/168)

## [1.2.1] - 2021-03-25
### Added
 * Allow `jean85/pretty-package-versions` v2 [90f84b5](https://github.com/facile-it/paraunit/commit/90f84b545323053833834ea6d1b2641bd2d810f0)

## [1.2.0] - 2020-09-15
### Added
 * Add support for PHP 8.0 [#154](https://github.com/facile-it/paraunit/pull/154)
 * Add support for PHPUnit 9.3 [#153](https://github.com/facile-it/paraunit/pull/153)
### Removed
 * Drop support for PHPUnit < 9.3 [#153](https://github.com/facile-it/paraunit/pull/153)

## [1.1.1] - 2020-05-06
### Added
 * Add support for deadlock detection on PostgreSQL [#152](https://github.com/facile-it/paraunit/pull/152), thanks @elernonelma

## [1.1.0] - 2020-04-03
### Added
 * Add support for PHPUnit 9.1 [#149](https://github.com/facile-it/paraunit/pull/149)
### Changed
 * Large internal refactor from using PHPUnit's `--printer` to `TestHook`s [#149](https://github.com/facile-it/paraunit/pull/149)
### Removed
 * Drop support for PHP <= 7.2 [#149](https://github.com/facile-it/paraunit/pull/149)
 * Drop support for PHPUnit <= 9.0 [#149](https://github.com/facile-it/paraunit/pull/149)

## [1.0.1] - 2020-03-23
### Fixed
 * Fix handling of PHPUnit `--stderr` option [#144](https://github.com/facile-it/paraunit/pull/144), thanks @pczerkas
 * Fix small issue in checking coverage data syntax [8f70c](https://github.com/facile-it/paraunit/commit/8f70c479adf266ccec59103b20895c02ac7ef4c3)

## [1.0.0] - 2020-03-11
First stable release. The following changes are in comparison to the previous, unstable release (0.12.3), split into the beta releases that were tagged in the meantime.
### Removed
 * PHAR release (it's not working)

## [1.0.0-beta2] - 2020-02-26
### Added
 * Add support for PHP 7.4
 * Add support for Symfony 5
 * Add support for ext-pcov as a coverage driver [#146](https://github.com/facile-it/paraunit/pull/146)

### Changed
 * Update PHPStan to 0.12 [#145](https://github.com/facile-it/paraunit/pull/145)
 * Prefer Pcov or Xdebug over PHPDBG as coverage driver [#146](https://github.com/facile-it/paraunit/pull/146)

## [1.0.0-beta1] - 2019-04-08
### Breaking changes
 * Drop support for older packages: [#134](https://github.com/facile-it/paraunit/pull/134)
   * `phpunit/phpunit` 6
   * `phpunit/php-code-coverage` < 6
   * All Symfony components < 3.4
 * Scalar and return types added everywhere possible

### Added
 * Add support for `phpunit/phpunit` 8 and `phpunit/php-code-coverage` 7 [#133](https://github.com/facile-it/paraunit/pull/133)
 * Add explicit requirement for `ext-dom` and `ext-json` [#134](https://github.com/facile-it/paraunit/pull/134)

### Fixed
 * Do not set values on PHPUnit options that do not expect values [#127](https://github.com/facile-it/paraunit/pull/127), thanks @fullbl

### Changed
 * Update PHPStan to 0.11 [#128](https://github.com/facile-it/paraunit/pull/128)
 * Update coding standard to 0.3 [#131](https://github.com/facile-it/paraunit/pull/131)
 * Disable Scrutinizer [#132](https://github.com/facile-it/paraunit/pull/132)
