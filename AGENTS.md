# AGENTS.md - ML/OLX Vehicle Integration

## Docker Commands

```bash
# Start all services (production-ready)
docker-compose up -d --build

# Run migrations
docker-compose exec app php artisan migrate --force

# Run all tests (92 tests, ~1:10min)
docker-compose exec app ./vendor/bin/phpunit tests/Unit tests/Integration --no-coverage

# Queue worker (runs automatically in ml-queue container)
docker-compose exec app php artisan queue:work --sleep=3 --tries=3 --max-time=3600

# Clear cache
docker-compose exec app php artisan config:clear
```

## Environment

|.env| - Production (LOG_LEVEL=warning, APP_DEBUG=false)
|.env.development| - Development (LOG_LEVEL=debug, APP_DEBUG=true)
|.env.testing| - Testing (DB_CONNECTION=sqlite_testing, APP_ENV=testing)

Required vars:
- `MERCADO_LIVRE_CLIENT_ID`, `MERCADO_LIVRE_CLIENT_SECRET`
- `OLX_CLIENT_ID`, `OLX_CLIENT_SECRET`

Optional vars:
- `MERCADO_LIVRE_DEFAULT_CATEGORY` (default: MLB1744)
- `OLX_DEFAULT_CATEGORY` (default: carros)

## Architecture

- **Feature-first dirs**: `app/Vehicle/Http`, `app/Vehicle/Services`, `app/Integration/Adapters/`
- **API**: Sanctum auth → `/api/vehicles`, `/api/integrations`, `/api/publications`, `/api/attributes`
- **Async**: Queue worker via Redis (container `ml-queue`)
- **Web Server**: Nginx proxy on port 80 → php-fpm (container `app:9000`)

## Containers

| Service | Port | Healthcheck |
|--------|------|-----------|
| ml-app | 9000 (expose) | php-fpm -t |
| ml-queue | - | restart: unless-stopped |
| ml-scheduler | - | restart: unless-stopped |
| ml-nginx | 80, 443 | /health |
| ml-mysql | 3306 | mysqladmin ping |
| ml-redis | 6379 | redis-cli ping |

## Code Standards

- No emojis in any file
- Minimal comments (only if absolutely necessary)
- English filenames/variables
- Controllers → Services → Adapters pattern
- Form Requests for validation
- Integration failures are independent (treat each separately)
- Use `Log::channel('daily')` for structured logs

## Testing

```bash
# All tests (92 tests, ~1:10min)
docker-compose exec app ./vendor/bin/phpunit tests/Unit tests/Integration --no-coverage

# Single file
docker-compose exec app ./vendor/bin/phpunit tests/Unit/VehicleServiceTest.php --no-coverage

# With coverage
docker-compose exec app ./vendor/bin/phpunit tests/Unit tests/Integration --coverage-text
```

### Test Infrastructure

- **Test DB**: SQLite in-memory (`sqlite_testing` connection) - fast, no network overhead
- **HTTP Mocking**: `Http::fake()` - no real external calls during tests
- **Mock Server**: `tests/MockServer.php` - standalone file defining ML/OLX API structure

### Test Coverage

| Suite | Tests | Description |
|-------|-------|-------------|
| Integration | 9 | ML/OLX adapters (publish/update/delete), status, errors |
| Unit (MockServerTest) | 7 | MockServer.php structure/validity |
| Other Unit | 76 | Existing unit tests (services, adapters, controllers) |
| **Total** | **92** | **166 assertions** |

### ✅ DO: Good Practices

| Pattern | When to Use |
|---------|------------|
| **Test behavior, not implementation** | Assert outcomes (HTTP status, DB state, job dispatched) |
| **Mock external dependencies** | HTTP clients, Queue, Cache, external APIs |
| **Use real DB for domain logic** | Services, Repositories, validation rules |
| **RefreshDatabase for persistence tests** | When testing create/update/delete operations |
| **Test edge cases** | Empty inputs, null values, invalid formats |
| **Test auth & middleware** | Token validation, authorization rules |
| **Test FormRequest validation** | Required fields, format rules, edge limits |
| **Assert messages and codes** | Error messages, HTTP status codes |

### ❌ DON'T: Bad Practices

| Pattern | Why It's Wrong |
|---------|-------------|
| **Mock the system under test** | Don't mock VehicleService when testing VehicleService |
| **Test implementation details** | Don't test private methods or internal state |
| **Assert every property** | Don't test all fields - test business logic only |
| **Hardcode test data inline** | Use factories or fixtures for consistency |
| **Skip edge cases** | Null, empty, invalid are critical |
| **No assertions on errors** | Always verify error messages/codes |
| **Test multiple things** | One assertion per test concept |
| **Forget cleanup** | Database must reset between tests |

### Test Structure

```php
class VehicleServiceTest extends TestCase
{
    use RefreshDatabase; // Use for domain/persistence tests

    public function test_create_vehicle_with_attributes(): void
    {
        // Arrange: setup test data
        $company = Company::create([...]);

        // Act: execute the action
        $vehicle = $this->service->create($data);

        // Assert: verify outcome
        $this->assertInstanceOf(Vehicle::class, $vehicle);
        $this->assertEquals('pending', $vehicle->status);
    }
}
```

### Test Naming Convention

```
test_[method]_[expected_behavior]
test_[component]_[scenario]_[expected]
```

Examples:
- `test_create_vehicle_with_attributes`
- `test_publish_skips_inactive_integrations`
- `test_vehicle_store_requires_title`

### Coverage Priority

1. **Services** - Core business logic (high)
2. **Form Requests** - Validation rules (high)
3. **Middleware** - Auth & authorization (high)
4. **Jobs** - Async processing (medium)
5. **Controllers** - HTTP layer (medium)
6. **Adapters** - External APIs (low - mock integration)

## Vehicle API Fields

### Standard Fields

| Field | Type | Required | Description |
|-------|------|---------|-------------|
| title | string | yes | Vehicle title (2-90 chars) |
| description | string | no | Description (max 6000 chars) |
| price | integer | yes | Price in cents |
| currency | string | no | Currency code (default: BRL) |
| zipcode | string | yes | ZIP code (8 digits) |
| phone | string | yes | Phone (10 digits) |
| images | array | no | Array of image URLs |
| video_url | string | no | YouTube video URL |

### Vehicle Details (Optional)

These fields are automatically mapped to ML/OLX attributes:

| Field | Type | ML Attribute | OLX Attribute |
|------|------|-------------|--------------|
| brand | string | BRAND | brand |
| model | string | MODEL | model |
| year | integer | VEHICLE_YEAR | year |
| color | string | COLOR | color |
| fuel_type | string | FUEL_TYPE | fuel_type |
| transmission | string | TRANSMISSION | transmission |
| mileage | integer | KILOMETERS | mileage |
| doors | integer | DOORS | doors |

## Attributes API

Endpoint para listar e validar atributos de categorias:

```bash
# List ML attributes
GET /api/attributes/ml/MLB1744

# List OLX attributes
GET /api/attributes/olx/carros

# Validate attributes
POST /api/attributes/ml/MLB1744/validate
# Body: { "attributes": [{ "key": "BRAND", "value": "Honda" }, ...] }

# Refresh cache
POST /api/attributes/ml/MLB1744/refresh
POST /api/attributes/olx/carros/refresh
```

### Attribute Cache

- **TTL**: 7 dias (normal)
- **TTL Retry**: 30 dias (se API falhar)
- Auto-refresh via scheduler hourly

## Token Refresh

O scheduler verifica tokens a cada hora:
- Marca refresh quando faltam 10 minutos para expirar
- Erros 5xx (server error) NÃO inativam a integração
- Rate limiting (429) NÃO inativam
- Erros 4xx (exceto 429) inativam a integração

## Relevant files / directories

```
C:\Projetos\integracao-mercadolivre\
├── app\
│   ├── Integration\
│   │   ├── Services\
│   │   │   ├── AttributeCacheService.php   # Cache de atributos
│   │   │   └── OAuthService.php              # OAuth com tratamento 5xx
│   │   └── Http\Controllers\
│   │       └── AttributeController.php       # API de atributos
│   ├── Vehicle\
│   │   ├── Models\Vehicle.php               # Com novos campos
│   │   └── Services\VehicleService.php      # Mapeamento de atributos
│   └── Console\Kernel.php                    # Scheduler corrigido
├── config\
│   └── services.php                          # default_category config
├── database\migrations\
│   └── 2026_04_24_000001_add_vehicle_details_columns.php
├── routes\api.php                             # Novas rotas de atributos
└── tests\
    ├── Integration\MarketplaceIntegrationTest.php
    ├── Unit\MockServerTest.php
    └── MockServer.php
```