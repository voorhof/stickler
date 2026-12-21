<?php

describe('welcome page', function () {
    test('it can view the welcome page', function () {
        $response = $this->get(route('welcome.index'));

        $response->assertSuccessful()
            ->assertViewIs('public.welcome');
    });

    test('it hides a disabled content feature from public navigation', function (
        string $option,
        string $disabledRoute,
        string $enabledRouteOne,
        string $enabledRouteTwo,
    ) {
        config()->set('stickler.options.enable_blog_management', true);
        config()->set('stickler.options.enable_project_management', true);
        config()->set('stickler.options.enable_page_management', true);
        config()->set($option, false);

        $response = $this->get(route('welcome.index'));

        $response->assertDontSee(route($disabledRoute))
            ->assertSee(route($enabledRouteOne))
            ->assertSee(route($enabledRouteTwo));
    })->with([
        'blogposts' => [
            'stickler.options.enable_blog_management',
            'posts.index',
            'projects.index',
            'pages.index',
        ],
        'projects' => [
            'stickler.options.enable_project_management',
            'projects.index',
            'posts.index',
            'pages.index',
        ],
        'pages' => [
            'stickler.options.enable_page_management',
            'pages.index',
            'posts.index',
            'projects.index',
        ],
    ]);
});
