# 6.2 Shared Form Request

**Topic:** Module 6: Validation & Form Requests

## Purpose
Reuse a single `SaveProductRequest` for both creating and updating products, ignoring the current product ID in unique SKU checks and authorizing only the owner.

## What You'll Learn
Encapsulating authorization (`authorize()`) and validation (`Rule::unique()->ignore()`) in Form Requests and persisting strictly `$request->validated()`.

## Idea

One Form Request shared for both create and update.

## Statement

Create `SaveProductRequest` with a unique `sku` rule that ignores the current record on update and an `authorize` check for the owner. Persist `$request->validated()` only so extra fields like `owner_id` are never mass-assigned.

## Detailed Contract

### Database & Model

- **Table:** `products` (`id`, `owner_id` FK -> `users.id`, `name`, `sku` unique, `price` unsigned integer, `timestamps`)
- **Model:** `App\Models\Product` (`app/Models/Product.php`)

### Form Request

- **Class:** `App\Http\Requests\SaveProductRequest` (`app/Http/Requests/SaveProductRequest.php`)
- **`authorize(): bool`:**
  - On create (no `{product}` route parameter): returns `$this->user() !== null`.
  - On update (`$this->route('product')` is present): returns `$this->user() !== null && $this->route('product')->owner_id === $this->user()->id`.
- **`rules(): array`:**
  - `name`: `['required', 'string', 'max:120']`
  - `sku`: `['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($this->route('product'))]`
  - `price`: `['required', 'integer', 'min:0']`

### Endpoints

- `POST /api/products` (middleware `auth:sanctum`) -> `App\Http\Controllers\ProductController@store`
  - Creates a product owned by `$request->user()` using `$request->validated()` only. Returns `201 Created`.
- `PUT /api/products/{product}` (middleware `auth:sanctum`) -> `App\Http\Controllers\ProductController@update`
  - Updates the product using `$request->validated()` only. Returns `200 OK`.

## Test Cases

- [ ] Updating a product with its own `sku` succeeds (200)
- [ ] Using another product's `sku` gives 422
- [ ] A non-owner attempting to update gets 403
- [ ] Extra fields such as `owner_id` in the payload are not saved
