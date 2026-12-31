<?php

test('the application redirects root to dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('dashboard'));
});
