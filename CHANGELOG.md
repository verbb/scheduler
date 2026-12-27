# Changelog

## 4.0.6 - 2026-12-28

### Fixed
- Fixed `scheduler/command/run` stopping before running the remaining jobs when a job's type can't be loaded, such as when the plugin that provided it has been removed.
- Fixed `scheduler/command/run` stopping before running the remaining jobs when a job throws an exception. The error is now logged, the failed job stays in place to run again, and the command still ends with an error code.
- Fixed the Schedule Job field scheduling another job for each revision of an element.
- Fixed a scheduled job still running after its Schedule Job field was cleared or changed to a past date.
- Fixed the re-save element job skipping elements that don't exist in the primary site.

## 4.0.5 - 2026-11-01

### Fixed
- Fixed `Jobs::getAllJobIds()` always returning an empty array.

## 4.0.4 - 2026-10-05

### Fixed
- Fixed a low-severity component validation vulnerability.
- Fixed a low-severity resource exhaustion vulnerability.

## 4.0.3 - 2026-10-02

### Changed
- Updated the required version of `verbb/base` to 3.0.19.

## 4.0.2 - 2026-09-14

### Changed
- Updated documentation for clearer, more consistent guidance.

## 4.0.1 - 2025-07-18

### Changed
- Fix call to `end()`.

### Fixed
- Fix an error when running the re-save job for (outdated) Matrix elements.
- Fix plugin install check.

## 4.0.0 - 2024-05-13

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

## 3.0.2 - 2025-07-18

### Fix
- Fix call to `end()`.

## 3.0.1 - 2025-01-08

### Fixed 
- Fixed an error when passing an array of settings to the `addJob` service method. [#5](https://github.com/verbb/scheduler/issues/5). (thanks @elivz).

## 3.0.0 - 2023-12-28

> {note} The plugin’s package name has changed to `verbb/scheduler`. Scheduler will need be updated to 3.0 from a terminal, by running `composer require verbb/scheduler && composer remove supercool/scheduler`.

### Changed
- Migration to `verbb/scheduler`.
- Now requires Craft 4.0+.

## 2.0.2 - 2020-03-13

### Added
- Feed me support added to field.

## 2.0.1 - 2019-03-12

### Changed
- Removes deleted elements from the queue.

## 2.0.0 - 2018-11-09

### Added
- Initial Craft CMS 3 release.
