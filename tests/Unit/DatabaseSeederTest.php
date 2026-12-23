<?php

use Database\Seeders\DatabaseSeeder;

test('it seeds core records when optional features are disabled', function () {
    config([
        'stickler.options.enable_shopping_cart' => false,
        'stickler.options.enable_shop_management' => false,
        'stickler.options.enable_blog_management' => false,
        'stickler.options.enable_project_management' => false,
        'stickler.options.enable_page_management' => false,
        'stickler.options.enable_opening_hours' => false,
        'stickler.options.enable_contact_messages' => false,
    ]);

    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseCount('users', 2);
});
