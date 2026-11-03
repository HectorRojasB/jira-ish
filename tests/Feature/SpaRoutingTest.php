<?php

test('any non-api path serves the SPA shell', function (string $path) {
    $this->withoutVite()->get($path)->assertOk()->assertViewIs('app');
})->with(['/', '/login', '/dashboard', '/w/demo/p/WEB/board']);

test('unknown api paths return json 404 instead of the SPA', function () {
    $this->getJson('/api/does-not-exist')->assertNotFound();
});
