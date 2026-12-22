<?php

use Illuminate\Support\Facades\Route;
use Tests\Feature\routes\BootsWithContactMessagesDisabled;

pest()->use(BootsWithContactMessagesDisabled::class);

it('omits the public contact submission route when contact messages are disabled', function () {
    expect(config('stickler.options.enable_contact_messages'))->toBeFalse()
        ->and(Route::has('contact.index'))->toBeTrue()
        ->and(Route::has('contact.store'))->toBeFalse();

    $this->post('/contact')->assertMethodNotAllowed();
});
