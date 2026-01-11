# INGOT Brokers CRM (Wholesale)

This README defines conventions and standards for Laravel code in this repository so the whole team ships consistent, secure, and maintainable features.

---

## Directory Structure
Keep Laravel defaults and add the following:

```
app/
  Console/        # Artisan commands
  Exceptions/
  Http/
    Controllers/  # Thin controllers only
    Middleware/
    Requests/     # FormRequest validation classes
    Resources/    # API resources / transformers
  Jobs/           # Queued jobs
  Listeners/
  Events/
  Models/
    Scopes/       # Eloquent scopes as traits (per model)
  Policies/
  Services/       # Business services (stateless, testable)
  Repositories/   # DB access abstraction if/when needed
  Rules/          # Custom validation rules
bootstrap/
config/
database/
  factories/
  migrations/
  seeders/
lang/             # Localization files (en/, ar/, ...)
resources/
  views/          # Blade/Livewire (if used)
routes/
  api.php         # API routes (versioned)
  web.php
tests/
```

---

## Naming Conventions
- **Controllers:** `*Controller.php` (e.g., `OrderController`).
- **Form Requests:** `VerbNounRequest` (e.g., `StoreOrderRequest`, `UpdateOrderRequest`).
- **Models:** Singular, `StudlyCase` (e.g., `Order`).
- **Scope Traits:** `ModelNameScopes.php` (e.g., `TransactionScopes`). Each public method is `scopeXxx` **without** the `scope` prefix in the trait (see example below).
- **Jobs:** `VerbNounJob` (e.g., `SendEmailJob`).
- **Events:** `NounVerb` (e.g., `OrderCreated`).
- **Listeners:** `VerbOnNoun` (e.g., `NotifyOnOrderCreated`).
- **Policies:** `ModelPolicy` (e.g., `OrderPolicy`).
- **Services:** `NounService` (e.g., `PaymentService`).
- **Repositories:** `NounRepository` (e.g., `OrderRepository`).
- **Resources (API):** `ModelResource`, `ModelCollection`.
- **Migrations:** Use default timestamps; message describes change (e.g., `2025_09_09_120000_add_status_to_orders`).
- **Seeders:** `NounSeeder` (e.g., `OrderSeeder`).
- **Routes:** Use `snake.case` names: `orders.index`, `orders.store`.

---

## Controllers (keep thin & short)
- Controllers **never** contain business logic or DB queries.
- Responsibilities:
  1) authorize → 2) validate (via FormRequest) → 3) call Service/Repository → 4) return Resource/Response.
- Use constructor injection for dependencies.
- Return standardized API responses (see **API Responses**).

**Example**
```php
class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderService $service): JsonResponse
    {
        $this->authorize('create', Order::class);
        $order = $service->create($request->validated());
        return OrderResource::make($order)->response();
    }
}
```

---

## Validation in Form Requests
- All validation rules live in `app/Http/Requests`.
- Use `authorize()` to gate access instead of inline checks.
- Keep `rules()`, `messages()`, and `prepareForValidation()` tidy.

**Example**
```php
class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('create', Order::class); }

    public function rules(): array
    {
        return [
            'customer_id' => ['required','exists:customers,id'],
            'amount'      => ['required','numeric','min:0.01'],
            'notes'       => ['nullable','string','max:1000'],
        ];
    }
}
```

---

## Models & Scopes
- Keep models focused: relationships, attribute casts, and scope **usage** only.
- **All reusable query logic goes into scope traits** in `app/Models/Scopes`.
- Prefer **local scopes** for common filters, and **static builders** for complex cases.
- Guard against mass assignment via `$fillable` or `$guarded`.

**Scope Trait Example** (`app/Models/Scopes/TransactionScopes.php`)
```php
namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait TransactionScopes
{
    public function scopeAmount(Builder $q, $amount): Builder
    {
        return $q->where(fn($q) => $q
            ->where('rec_amount', $amount)
            ->orWhere('req_amount', $amount)
        );
    }

    public function scopeForApps(Builder $q, array $appIds): Builder
    {
        return $q->whereIn('closer_app_id', $appIds);
    }
}
```

**Using the Trait in Model**
```php
class Transaction extends Model
{
    use HasFactory, TransactionScopes;
}
```

---

## Services & Repositories
- **Service classes** hold business rules and orchestration. Keep them stateless and unit-testable.
- **Repositories** abstract Eloquent only when necessary (complex queries, multi-source data, or for testing).

**Service Example**
```php
class OrderService
{
    public function __construct(private PaymentService $payments) {}

    public function create(array $data): Order
    {
        $order = Order::create($data);
        $this->payments->hold($order);
        event(new OrderCreated($order));
        return $order;
    }
}
```

---

## Routing
- Group routes by domain area and controller.
- Use **resource** routes where possible. Version API routes (`/api/v1`).
- Name routes consistently (`orders.show`).

```php
Route::prefix('v1')->name('v1.')->group(function () {
    Route::apiResource('orders', OrderController::class);
});
```

---

## Jobs & Queues
- Put long-running/IO tasks into **Jobs**. Configure queue based on our pre-defined names and priority (Transaction, Notify or default).
- Each Job defines `tries`, `backoff`, and is **idempotent**.
- Prefer `dispatchSync()` only for strictly synchronous flows.

```php
class SendReceiptJob implements ShouldQueue
{
    public $tries = 3; public $backoff = [60, 120, 180];;
    public function __construct(public int $orderId) {}
    public function handle(Mailer $mailer) { /* ... */ }
}
```

---

## Events & Listeners
- Emit domain events (e.g., `OrderCreated`).
- Side effects go to listeners (e.g., `NotifyOnOrderCreated`).

---

## Authorization
- Use **Policies** for model access; no inline `if ($user->id === ...)` checks.
- Register in `AuthServiceProvider` and call `$this->authorize()` in controllers.

---

## Database
- **Migrations**: forward-only, reversible where reasonable; never edit old migrations.
- **Seeders**: idempotent; safe in all environments.
- **Factories**: cover main models for tests and seeders.

---

## Error Handling & API Response Shape
- Use a consistent envelope for API responses.

**Success**
```json
{ "success": true, "data": { /* resource payload */ } }
```
**Error**
```json
{ "success": false, "message": "Human readable message", "errors": { /* field => messages */ } }
```
- Throw domain exceptions and let the exception handler convert to HTTP responses.

---

## Logging & Monitoring
- Log with context (`order_id`, `user_id`).
- Use channels (`daily`).
- Avoid logging PII/secrets.

---

## Testing
- Use PHPUnit/Pest; place tests under `tests/Feature` and `tests/Unit`.
- Factories + database transactions for speed.
- CI must run lints, static analysis, and tests on every PR.

---

## Configuration & Env
- Do **not** call `env()` outside `config/*.php`.
- Use `config()` in code, and cache config in prod.
- Sensible defaults; secrets via `.env` only.

---

## Localization
- Put strings in `lang/{locale}`. No hard-coded UI strings.
- Use key-based translations (e.g., `__('orders.status.pending')`).

---

## Security
- Mass-assignment protection on models.
- Validate and sanitize inputs; escape output in Blade.
- Use CSRF protection; for APIs, use Sanctum/Passport tokens.
- Implement rate limiting on public endpoints.

---

## Performance
- Eager load relationships (avoid N+1).
- Cache expensive queries (remember to tag & invalidate).
- Chunk/queue heavy processing.

---

## File Uploads
- Use the provided helper: `file_upload(string $pathPrefix, UploadedFile $file)`.
- Validate MIME/size; store to S3/local according to config; never trust client filenames.

---

## Git Workflow
- Branches: `feature/…`, `fix/…`, `chore/…`.
- Conventional commits: `feat:`, `fix:`, `refactor:`, `test:`, `docs:`, `chore:`.
- PRs require green CI and at least one review.

---

## License
Copyright (c) 2025, INGOT Brokers. All rights reserved.