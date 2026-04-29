<?php

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;
use Knuckles\Scribe\Extracting\Strategies;

return [
  "title" => config("app.name") . " API Documentation",
  "description" => "API for vehicle integration with Mercado Livre and OLX",
  "intro_text" => <<<'INTRO'
      API for ML Integration - Vehicle management and marketplace publishing.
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

  "type" => "external_static",
  "theme" => "scalar",

  "scalar" => [
    "layout" => "classic",
    "theme" => "deepSpace",
    "showSidebar" => true,
    "operationTitleSource" => "summary",
    "hideModels" => false,
    "defaultOpenFirstTag" => true,
    "defaultOpenAllTags" => false,
    "expandAllModelSections" => false,
    "expandAllResponses" => false,
    "orderRequiredPropertiesFirst" => true,
  ],

  "static" => [
    "output_path" => "public/docs",
  ],

  "try_it_out" => [
    "enabled" => true,
    "base_url" => null,
    "use_csrf" => false,
  ],

  "auth" => [
    "enabled" => true,
    "default" => true,
    "in" => AuthIn::BEARER->value,
    "name" => "Authorization",
    "use_value" => env("SCRIBE_AUTH_KEY"),
    "placeholder" => "{YOUR_AUTH_KEY}",
    "extra_info" =>
      "Use the <b>thirdParty token</b> provided by the admin",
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

    "order" => ["Vehicles", "Companies", "Integrations", "Admin"],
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
