# Backend — Laravel API (`/backend`)

This is the **API + source of truth** for the Starter template. It is a Laravel application (latest, v13-era, PHP 8.4) that exposes a versioned JSON API consumed by the Next.js frontend through a BFF layer.

> You are in `/backend`. The frontend lives in the sibling folder `../frontend` (see [`../frontend/PROJECT.md`](../frontend/PROJECT.md)). You rarely need to open it, but understanding the **contract below** is enough to build backend features that the frontend can consume.

---

## The contract the frontend expects

The frontend **never calls Laravel directly from the browser**. It calls its own `/api/*` route handlers, which proxy to this backend. So when you add a backend endpoint, the frontend will add a matching BFF handler under `frontend/src/app/api/...`.

- **Base URL:** `NEXT_PUBLIC_API_BASE_URL` (default `http://localhost:8000/api`).
- **Route prefix:** all versioned routes live under `/api/v1/...` (see `routes/api.php`).
- **Auth:** protected routes use the `auth:sanctum` middleware. The frontend sends the token as `Authorization: Bearer <token>` (it reads an `access_token` cookie set during login). Use `#[Authorize('ability', Model::class)]` attributes — they resolve to `app/Policies/*` and spatie roles.
- **Response envelope (must match):**
  ```jsonc
  // success
  { "success": true,  "code": "KECAMATAN200", "message": "...", "result": { /* resource or {data,links,meta} */ } }
  // error
  { "success": false, "code": "422", "message": "...", "errors": { "field": ["..."] } }
  ```
  Paginated `index` responses nest `{ "data": [...], "links": {...}, "meta": {...} }` inside `result`. Build it with `MainHelper::paginatedResponse($paginator, Resource::class)` and return via `BaseController::sendResponse($data, '<MESSAGE_CODE>')`.
- **Message codes:** centralised in `app/Helpers/MessageCode.php` (keyed constants like `KECAMATAN200`). Add new keys there rather than inline strings.

---

## Directory structure

```
backend/
├── app/
│   ├── Console/Commands/
│   ├── Enums/                 # (empty after reset — add enums per domain)
│   ├── Helpers/               # MainHelper (pagination envelope), MessageCode
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/AuthController.php     # login / me / logout
│   │   │   ├── BaseController.php          # sendResponse / sendErrorFromException
│   │   │   ├── DummyController.php         # example endpoint
│   │   │   ├── StreamDocumentController.php# public/private file streaming
│   │   │   └── v1/
│   │   │       ├── MasterData/   # Kecamatan, Kelurahan, User controllers
│   │   │       ├── Reference/    # RolesController (list)
│   │   │       └── Pendataan/    # (empty — reserved namespace)
│   │   ├── Requests/            # {Domain}/Store*Request, Update*Request (Form Request validation)
│   │   ├── Resources/           # {Domain}Resource, {Domain}FileResource (API serialization)
│   │   └── Middleware/
│   ├── Models/                 # Kecamatan, Kelurahan, User (kept)
│   ├── Policies/               # KecamatanPolicy, KelurahanPolicy, UserPolicy
│   ├── Providers/
│   └── Services/               # (empty after reset — file-upload services were removed)
├── bootstrap/cache/
├── config/
├── database/
│   ├── factories/   # UserFactory
│   ├── migrations/  # users, personal_access_tokens, permission_tables, master_table, kecamatans, kelurahans
│   └── seeders/     # DatabaseSeeder, UsersTableSeeder, RolesTableSeeder, Kecamatan/KelurahanTableSeeder
├── lang/
├── postman/Starter.json         # API collection (Auth, Master Data, References)
├── public/
├── resources/
├── routes/api.php                # ← central route definitions
├── storage/
└── tests/
```

---

## Conventions for adding a CRUD (copy the `kecamatan` example)

1. **Migration** in `database/migrations/` (e.g. `create_<plural>_table.php`).
2. **Model** in `app/Models/<Domain>.php` (define `$fillable`, relations, `$hidden` for secrets).
3. **Form Requests** in `app/Http/Requests/<Domain>/` (`Store<Domain>Request`, `Update<Domain>Request`) — holds validation rules.
4. **Resource** in `app/Http/Resources/<Domain>Resource.php` — controls the JSON shape returned to the frontend.
5. **Policy** in `app/Policies/<Domain>Policy.php` + `#[Authorize(...)]` on the controller.
6. **Controller** in `app/Http/Controllers/v1/MasterData/<Domain>Controller.php` extending `BaseController`; reuse `index/list/store/show/update/destroy` patterns. Add a `MessageCode` key.
7. **Routes** in `routes/api.php`:
   ```php
   Route::apiResource('kecamatan', KecamatanController::class);      // under master-data group
   Route::get('/kecamatan', [KecamatanController::class, 'list']);   // under references group
   ```
8. **Seeder** if needed, and register it in `DatabaseSeeder`.
9. **Frontend mirror:** tell the frontend team (or follow `../frontend/PROJECT.md`) to add `src/app/api/master-data/<domain>/`, `src/modules/private/<domain>/`, and the `master-data` pages.

> The frontend BFF handler calls `/v1/master-data/<domain>` and expects the envelope above — keep names consistent.

---

## Auth & roles

- `User` model uses Spatie `HasRoles`/`HasPermissions`.
- Permissions/migrations: `permission_tables` migration + `RolesTableSeeder`.
- `RolesController` (`v1/Reference`) lists roles for dropdowns (`role:MeGGi|Administrator` gate).
- Auth endpoints: `POST /api/auth/login`, `GET /api/auth/me`, `POST /api/auth/logout` (all under `auth:sanctum` except login).

## Running

```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve            # http://localhost:8000  → API at /api
php artisan route:list       # verify endpoints
composer dump-autoload       # after adding/removing classes
```
