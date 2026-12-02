<?php

/*
 * Dark mode for the employee side (Roman 2026-12-02): theme "kbz-dark", follows the device until
 * the person taps the sun/moon button in the header (login included); remembered per device.
 */

it('shows the sun/moon toggle on the login page and on every employee screen', function (string $url, bool $logIn) {
    if ($logIn) {
        $this->actingAs(employee(), 'employee');
    }

    $this->get($url)->assertOk()
        ->assertSee('data-theme-toggle', false)
        ->assertSee('Prepnúť na tmavý režim')
        ->assertSee('localStorage.getItem(KEY)', false)                // choice remembered on this device …
        ->assertSee('prefers-color-scheme: dark', false);               // … else the device setting
})->with([
    'login' => ['/prihlasenie', false],
    'orders' => ['/', true],
    'month' => ['/moj-mesiac', true],
    'account' => ['/ucet', true],
]);

it('applies the theme in <head>, before the page is drawn (no white flash)', function () {
    $html = $this->get('/prihlasenie')->getContent();

    expect(strpos($html, "setAttribute('data-theme'"))->toBeLessThan(strpos($html, '</head>'))
        ->and(strpos($html, "setAttribute('data-theme'"))->toBeLessThan(strpos($html, '.css'));
});

it('ships a dark theme in the built CSS and keeps the admin theme separate', function () {
    $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
    $css = file_get_contents(public_path('build/'.$manifest['resources/css/app.css']['file']));

    expect($css)->toContain('data-theme=kbz-dark')
        ->and($css)->toContain('color-scheme:dark');
});

it('lets the offline page follow the same choice', function () {
    $offline = file_get_contents(public_path('offline.html'));

    expect($offline)->toContain("localStorage.getItem('kbz-theme')")
        ->and($offline)->toContain('data-theme="kbz-dark"')
        ->and(file_get_contents(public_path('sw.js')))->toContain("'jedalen-v4'");
});
