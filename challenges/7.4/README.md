# 7.4 Final Challenge: Design Template Storefront

**Topic:** Module 7: Eloquent Scopes, Casts & Soft Deletes

## Purpose
Build a template storefront with soft-deleted designers (hiding their templates until restored), admin trash management, permanent force-delete, and piaster-exact cart totals.

## What You'll Learn
Integrating `SoftDeletes` (`trashed`, `restore`, `forceDelete`), scopes that respect soft-deleted parents, and custom `Money` casts in one application.

## Idea

Combine Eloquent scopes, `Money` value object + `MoneyCast`, and soft deletes.

## Statement

Build a design template storefront, an admin designer management API (soft delete, restore, trashed listing, force delete), and a piaster-exact cart total calculator. When a designer is soft-deleted, their templates disappear from the storefront until the designer is restored.

## Detailed Contract

### Database & Models

- **`users`**: adds `is_admin` boolean column (default `false`).
- **`designers`** (`App\Models\Designer` using `SoftDeletes`):
  - `id`, `name`, `email` (unique), `deleted_at` (`softDeletes()`), `timestamps`.
- **`templates`** (`App\Models\Template`):
  - `id`, `designer_id` (FK -> `designers.id`, cascadeOnDelete), `title`, `price` (integer piasters, cast via `MoneyCast`), `is_published` (boolean default `true`), `timestamps`.
  - Scope `scopeVisibleOnStorefront(Builder $query): Builder`: published templates (`is_published = true`) whose `designer` is not soft-deleted (`whereHas('designer')`).

### Value Object & Cast

- `App\ValueObjects\Money` (`fromPiasters`, `fromDecimal`, `add`, `multiply`, `toDecimal`)
- `App\Casts\MoneyCast` (stores integer piasters, returns `Money`)

### Endpoints

- `GET /api/storefront/templates` -> `StorefrontController@index`
  - Returns JSON `{"data": [...]}` of visible templates (published + active non-deleted designer).
- `POST /api/cart/total` -> `CartController@total`
  - Body: `{"items": [{"template_id": 1, "quantity": 2}, ...]}`
  - Computes exact total using `Money` arithmetic in piasters.
  - Returns `200 OK`: `{"total_piasters": 30, "total_decimal": "0.30"}`.
- Admin Designer Endpoints (require `auth:sanctum` AND `$request->user()->is_admin === true`; non-admin receives `403 Forbidden`):
  - `GET /api/admin/designers/trashed` -> `AdminDesignerController@trashed`: returns `{"data": [...]}` of soft-deleted designers (`Designer::onlyTrashed()->get()`).
  - `DELETE /api/admin/designers/{designer}` -> `AdminDesignerController@destroy`: soft-deletes the designer, returns `204 No Content`.
  - `POST /api/admin/designers/{id}/restore` -> `AdminDesignerController@restore`: restores a soft-deleted designer, returns `200 OK`.
  - `DELETE /api/admin/designers/{id}/force` -> `AdminDesignerController@forceDestroy`: permanently deletes the designer (`forceDelete()`), returns `204 No Content`.

## Test Cases

- [ ] Soft-deleting a designer hides their templates from the storefront
- [ ] Restoring the designer brings their templates back to the storefront
- [ ] Trashed designer listing is admin-only (403 for regular users, 200 for admins)
- [ ] `forceDelete` removes the designer permanently from the database
- [ ] Cart total is exact to the piaster (`0.10 + 0.20 = 0.30`)
