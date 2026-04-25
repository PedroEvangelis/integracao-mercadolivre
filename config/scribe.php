<?php

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

return [
  "title" => config("app.name") . " API Documentation",
  "description" => "",
  "intro_text" => <<<'INTRO'
      API documentation for ML Integration.
  INTRO
  ,
  "base_url" => config("app.url"),
  "routes" => [
    [
      "match" => [
        "prefixes" => ["api/*"],
        "domains" => ["*"],
      ],

      "include" => [
        // 'users.index', 'POST /new', '/auth/*'
      ],

      "exclude" => [
        // 'GET /health', 'admin.*'
      ],
    ],
  ],

  "type" => "external_laravel",
  "theme" => "scalar",
  "external" => [
    "html_attributes" => [
      "theme" => "scalar",
    ],
  ],

  "static" => [
    "output_path" => "public/docs",
  ],

  "laravel" => [
    "add_routes" => true,
    "docs_url" => "/api/docs",
    "assets_directory" => null,
    "middleware" => [],
  ],

  "external" => [
    "html_attributes" => [],
  ],

  "try_it_out" => [
    "enabled" => true,
    "base_url" => null,
    "use_csrf" => false,
    "csrf_url" => "/sanctum/csrf-cookie",
  ],

  "auth" => [
    "enabled" => true,
    "default" => true,
    "in" => AuthIn::BEARER->value,
    "name" => "Authorization",
    "use_value" => env("SCRIBE_AUTH_KEY"),
    "placeholder" => "{YOUR_AUTH_KEY}",
    "extra_info" =>
      "Two token types: <b>thirdParty</b> (fixed token from admin) or <b>session</b> (Sanctum from login)",
  ],

  "example_languages" => ["bash", "javascript"],

  "postman" => [
    "enabled" => true,
    "overrides" => [
      // 'info.version' => '2.0.0',
    ],
  ],

  "openapi" => [
    "enabled" => true,
    "version" => "3.0.3",
    "overrides" => [
      // 'info.version' => '2.0.0',
    ],
    "generators" => [],
  ],

  "groups" => [
    "default" => "Endpoints",

    "order" => ["Auth", "Vehicles", "Companies", "Integrations", "Admin"],
  ],

  "logo" => false,
  "last_updated" => "Last updated: {date:F j, Y}",
  "examples" => [
    "faker_seed" => 1234,
    "models_source" => ["factoryCreate", "factoryMake", "databaseFirst"],
  ],
  "strategies" => [
    "metadata" => [...Defaults::METADATA_STRATEGIES],
    "headers" => [
      ...Defaults::HEADERS_STRATEGIES,
      Strategies\StaticData::withSettings(
        data: [
          "Content-Type" => "application/json",
          "Accept" => "application/json",
        ],
      ),
    ],
    "urlParameters" => [...Defaults::URL_PARAMETERS_STRATEGIES],
    "queryParameters" => [...Defaults::QUERY_PARAMETERS_STRATEGIES],
    "bodyParameters" => [...Defaults::BODY_PARAMETERS_STRATEGIES],
    "responses" => [],
    "responseFields" => [...Defaults::RESPONSE_FIELDS_STRATEGIES],
  ],

  "database_connections_to_transact" => [config("database.default")],
  "fractal" => [
    "serializer" => null,
  ],
];
