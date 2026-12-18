# Event Transformer Guidelines

Use these instructions when adding a source-specific transformer under `src/Transforms/Event/`.

## Start With the Source

- Inspect the closest existing transformer and its tests before designing the new package. Useful references include [Tix](TixEvents/TixEventTransform.php), [WP Legacy](WPLegacyEvents/WPLegacyEventTransform.php), and [Axiell](AxiellEvents/AxiellEventTransform.php).
- Treat each external source's shape and semantics independently. Reuse structural patterns, not assumptions about field names, defaults, dates, prices, or identifiers.
- Preserve source preprocessing needs in the transform's `preprocessData()` method when filtering or reshaping is part of that source's contract. Axiell is an example of source-specific preprocessing.
- Do not infer values that are absent from the source. In particular, do not manufacture event dates, addresses, prices, or audience labels from opaque identifiers.

## Package Layout

Create a package directory named for its source under this directory:

```text
<Source>Events/
  <Source>EventTransform.php
  <Source>EventTransformTest.php
  Mappers/
    <Source>EventMapperInterface.php
    Abstract<Source>EventMapper.php
    Map<Field>.php
    Tests/
      TestHelper.php
      Map<Field>Test.php
```

Add source-specific subdirectories or fixtures only when the source needs them. Keep one mapper per schema property or cohesive field mapping, and keep each mapper's test beside the other mapper tests in `Mappers/Tests/`.

## Transform and Mapper Design

- Have the transform extend `TransformBase` and implement `AbstractDataTransform`, following the neighboring packages.
- Let the transform own configuration such as identifier prefixes and source filters. Define the mapper sequence there, then apply the mappers to each source record in order, starting with the appropriate schema object.
- Use `Schema::event()` for general events. Use `Schema::educationEvent()` when the source represents an educational event or offering.
- Keep mapper signatures typed to the schema object they actually accept and return. `EducationEvent` is a distinct concrete type, not a subclass of `Event`; do not type education-event mappers as `Event`. Give the package a compatible interface and abstract mapper base, or use a shared contract only when the schema methods and return types support it.
- Keep source-to-schema conversion in mappers rather than embedding field logic in the transform. Reuse existing schema factories and enums for nested values and enumerations.
- Format source identifiers through `TransformBase::formatId()` where a prefix is part of the source contract. Set a source-specific `x-created-by` value consistently with neighboring packages.

## Tests

Add both a transform-level test and a test for every mapper.

- The transform-level test should verify mapper composition, the expected schema type and important output values, and behavior with sparse source records. Exercise a representative source fixture when available.
- Each mapper test should isolate that mapper's behavior. Cover the normal mapping plus meaningful missing, empty, or invalid-value behavior for the source field.
- Put a package-specific `TestHelper` in `Mappers/Tests/`. Follow the pattern in [Axiell's mapper tests](AxiellEvents/Mappers/Tests/TestHelper.php): accept the package's mapper interface, decode the source fixture, seed the mapper with the correct schema factory, and compare the expected and actual `toArray()` results.
- Keep expected values explicit in tests; do not make a test pass by copying the mapper's output into the expectation.
- Use PHPUnit `CoversClass` and descriptive `TestDox` labels, consistent with nearby tests.

## Validation

Run the narrow tests and checks for the package while iterating, then run broader project checks when practical:

```sh
vendor/bin/phpunit --no-coverage src/Transforms/Event/<Source>Events
vendor/bin/phpcs --standard=phpcs.xml src/Transforms/Event/<Source>Events
vendor/bin/phpstan analyse --no-progress --level 1 src/Transforms/Event/<Source>Events
```

If the package is exposed through a `run/` entry point or another integration, update and test that integration as part of the change.