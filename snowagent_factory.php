<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Snowagent_model::class, function (Faker\Generator $faker) {
    $version = $faker->randomElement(['7.3.1', '8.0.0', '8.1.2']);

    return [
        'version' => $version,
        'version_long' => $version . '.' . $faker->numberBetween(100, 999),
        'build' => (string) $faker->numberBetween(1000, 9999),
        'rev' => (string) $faker->numberBetween(1, 200),
        'sitename' => $faker->randomElement(['HQ', 'Remote', 'Lab', 'Demo Site']),
        'configname' => $faker->randomElement(['default', 'mac-standard', 'mac-lab']),
        'server_address' => 'snow.example.invalid',
        'client_cert' => '',
        'client_cert_password' => '',
        'drop_location' => '/opt/snow',
        'software_scan_running_processes' => $faker->boolean(70) ? 'true' : 'false',
        'software_scan_jar' => $faker->boolean(40) ? 'true' : 'false',
        'saas_chrome_enabled' => $faker->boolean(50) ? 'True' : 'False',
        'scan_include_paths' => '/Applications;/Users',
        'scan_exclude_paths' => '/Library/Caches;/private/tmp',
        'http_ssl_verify' => $faker->boolean(80) ? 'true' : 'false',
        'snowpack_count' => $faker->numberBetween(0, 12),
    ];
});
