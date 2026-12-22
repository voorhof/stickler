<?php

/** @noinspection PhpUndefinedMethodInspection */

use App\Filament\Widgets\SticklerWidget;
use App\Models\Permission;
use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Filament::bootCurrentPanel();
});

describe('widget visibility', function () {
    it('can be viewed when authenticated', function () {
        $user = User::factory()->create();
        $this->actingAs($user);

        expect(SticklerWidget::canView())->toBeTrue();

        livewire(SticklerWidget::class)->assertOk();
    });

    it('cannot be viewed when unauthenticated', function () {
        expect(SticklerWidget::canView())->toBeFalse();
    });
});

describe('sitemap generator', function () {
    it('show the sitemap generator when permitted', function () {
        $user = User::factory()->create();
        $permission = Permission::create(['name' => 'edit settings', 'guard_name' => 'web']);
        $user->permissions()->attach($permission);
        $this->actingAs($user);

        livewire(SticklerWidget::class)
            ->assertSee(__('Generate sitemap'))
            ->assertSeeHtml('<form method="POST" action="'.route('filament.admin.sitemap.generate').'">')
            ->assertSeeHtml('type="submit"');
    });

    it('hides the sitemap generator when not permitted', function () {
        $user = User::factory()->create();
        $this->actingAs($user);

        livewire(SticklerWidget::class)->assertDontSee(__('Generate sitemap'));
    });
});

describe('brandbook link visibility', function () {
    it('shows the brandbook link when the user has permission', function () {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::create(['name' => 'access brandbook']));
        $this->actingAs($user);

        livewire(SticklerWidget::class)
            ->assertSee(__('Brandbook'))
            ->assertSeeHtml('href="'.route('brandbook.index').'"');
    });

    it('hides the brandbook link when the user lacks permission', function () {
        $this->actingAs(User::factory()->create());

        livewire(SticklerWidget::class)
            ->assertDontSee(__('Brandbook'))
            ->assertDontSeeHtml('href="'.route('brandbook.index').'"');
    });
});
