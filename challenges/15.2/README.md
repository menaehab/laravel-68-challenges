# 15.2 Search Pipeline

**Topic:** Module 15: Advanced Eloquent & Domain Modelling

## Purpose
Filter property listings by piping a query through configurable filter stage classes registered in `config/property_filters.php`.

## What You'll Learn
Using Laravel's `Pipeline` pattern for composable, open-closed query filtering where adding a new filter only requires registering a stage in config.

**Idea:** Each filter is a stage.

**Statement:** Register property filters in config and run them through `Pipeline`.

## Detailed Contract

### Schema & Model
- `properties`: `id`, `title`, `city`, `price` (unsigned int), `bedrooms` (unsigned tinyint), `has_garden` (boolean, default `false`), `timestamps`.
- `App\Models\Property`: fillable `['title', 'city', 'price', 'bedrooms', 'has_garden']`, cast `has_garden => boolean`.

### Config & Pipeline Contract
- Config file: `config/property_filters.php` maps query parameter keys to filter stage classes:
  ```php
  return [
      'city' => \App\Filters\CityFilter::class,
      'min_price' => \App\Filters\MinPriceFilter::class,
      'max_price' => \App\Filters\MaxPriceFilter::class,
      'bedrooms' => \App\Filters\BedroomsFilter::class,
  ];
  ```
- Payload DTO: `App\Filters\PropertySearchPayload`
  - `public Builder $query`
  - `public array $filters` (the request query parameters)
- Each filter stage implements `public function handle(PropertySearchPayload $payload, Closure $next): PropertySearchPayload`:
  - Checks if its value is present and non-empty in `$payload->filters`.
  - If empty/missing, passes `$payload` straight to `$next($payload)` without altering `$payload->query`.
  - Otherwise modifies `$payload->query` and returns `$next($payload)`.
- Controller: `GET /api/properties` (`App\Http\Controllers\PropertySearchController@index`)
  - Reads the registered stage classes from `array_values(config('property_filters', []))`.
  - Runs `Pipeline::send(new PropertySearchPayload(Property::query(), $request->query()))->through($stages)->thenReturn()`.
  - Returns `200 OK` with `{ "data": [ ... ] }`.
  - Unregistered query parameters are ignored.
  - Any stage added ONLY in `config('property_filters')` automatically runs without changing controller code.

## Test Cases
- [ ] Each stage works alone
- [ ] A stage without a value passes through
- [ ] A stage added only in config works
- [ ] An unregistered key is ignored
