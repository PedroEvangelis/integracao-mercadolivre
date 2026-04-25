<?php

namespace Tests\Unit;

use App\Http\Requests\VehicleStoreRequest;
use App\Http\Requests\VehicleUpdateRequest;
use App\Http\Requests\LoginRequest;
use App\Company\Http\Requests\CompanyStoreRequest;
use App\Company\Http\Requests\CompanyUpdateRequest;
use App\Integration\Http\Requests\IntegrationAuthUrlRequest;
use App\Integration\Http\Requests\IntegrationUpdateRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_store_requires_title(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '11999999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('title', $validator->errors()->toArray());
    }

    public function test_vehicle_store_title_min_and_max(): void
    {
        $request = new VehicleStoreRequest();

        $data = [
            'title' => 'AB',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['title'] = 'A';
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['title'] = str_repeat('a', 91);
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_vehicle_store_requires_price(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'zipcode' => '01201000',
            'phone' => '11999999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('price', $validator->errors()->toArray());
    }

    public function test_vehicle_store_price_must_be_integer(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 'not-a-number',
            'zipcode' => '01201000',
            'phone' => '11999999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_vehicle_store_requires_zipcode(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'phone' => '11999999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('zipcode', $validator->errors()->toArray());
    }

    public function test_vehicle_store_zipcode_must_be_8_chars(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '0120100',
            'phone' => '1199999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['zipcode'] = '01201000';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_store_requires_phone(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('phone', $validator->errors()->toArray());
    }

    public function test_vehicle_store_phone_must_be_10_digits(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '119999999',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['phone'] = '1199999999';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_store_optional_fields(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'description' => 'Optional desc',
            'images' => ['https://example.com/img.jpg'],
            'video_url' => 'https://youtube.com/watch?v=123',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_store_images_must_be_urls(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '11999999999',
            'images' => ['not-a-url'],
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_vehicle_store_type_must_be_s_or_u(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'type' => 'x',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['type'] = 's';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['type'] = 'u';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_store_currency_must_be_3_chars(): void
    {
        $request = new VehicleStoreRequest();
        $data = [
            'title' => 'Car',
            'price' => 50000,
            'zipcode' => '01201000',
            'phone' => '1199999999',
            'currency' => 'BRLL',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['currency'] = 'BRL';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_company_store_requires_name(): void
    {
        $request = new CompanyStoreRequest();
        $data = [
            'email' => 'test@example.com',
            'password' => 'password123',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_company_store_requires_email(): void
    {
        $request = new CompanyStoreRequest();
        $data = [
            'name' => 'Company',
            'password' => 'password123',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_company_store_requires_password_min_8(): void
    {
        $request = new CompanyStoreRequest();
        $data = [
            'name' => 'Company',
            'email' => 'test@example.com',
            'password' => 'short',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_company_update_optional_fields(): void
    {
        $request = new CompanyUpdateRequest();
        $data = [];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_company_update_is_active_must_be_boolean(): void
    {
        $request = new CompanyUpdateRequest();
        $data = ['is_active' => 'not-boolean'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['is_active'] = true;
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_login_requires_email(): void
    {
        $request = new LoginRequest();
        $data = [
            'password' => 'password123',
            'device_name' => 'test-device',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }

    public function test_login_requires_password(): void
    {
        $request = new LoginRequest();
        $data = [
            'email' => 'test@example.com',
            'device_name' => 'test-device',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->toArray());
    }

    public function test_login_requires_device_name(): void
    {
        $request = new LoginRequest();
        $data = [
            'email' => 'test@example.com',
            'password' => 'password123',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('device_name', $validator->errors()->toArray());
    }

    public function test_login_valid_email_format(): void
    {
        $request = new LoginRequest();
        $data = [
            'email' => 'not-email',
            'password' => 'password123',
            'device_name' => 'test-device',
        ];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_integration_auth_url_requires_provider(): void
    {
        $request = new IntegrationAuthUrlRequest();
        $data = [];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('provider', $validator->errors()->toArray());
    }

    public function test_integration_auth_url_provider_must_be_ml_or_olx(): void
    {
        $request = new IntegrationAuthUrlRequest();
        $data = ['provider' => 'invalid'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['provider'] = 'ml';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['provider'] = 'olx';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_integration_update_is_active_optional(): void
    {
        $request = new IntegrationUpdateRequest();
        $data = [];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_integration_update_is_active_must_be_boolean(): void
    {
        $request = new IntegrationUpdateRequest();
        $data = ['is_active' => 'not-boolean'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['is_active'] = true;
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['is_active'] = false;
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_optional_fields(): void
    {
        $request = new VehicleUpdateRequest();
        $data = [];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_title_min_and_max(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['title' => 'AB'];

        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['title'] = 'A';
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['title'] = str_repeat('a', 91);
        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());
    }

    public function test_vehicle_update_price_must_be_integer(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['price' => 'not-a-number'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['price'] = 50000;
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_zipcode_must_be_8_chars(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['zipcode' => '0120100'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['zipcode'] = '01201000';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_phone_must_be_10_digits(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['phone' => '119999999'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['phone'] = '1199999999';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_images_must_be_urls(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['images' => ['not-a-url']];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['images'] = ['https://example.com/img.jpg'];
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }

    public function test_vehicle_update_type_must_be_s_or_u(): void
    {
        $request = new VehicleUpdateRequest();
        $data = ['type' => 'x'];

        $validator = Validator::make($data, $request->rules());
        $this->assertTrue($validator->fails());

        $data['type'] = 's';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());

        $data['type'] = 'u';
        $validator = Validator::make($data, $request->rules());
        $this->assertFalse($validator->fails());
    }
}