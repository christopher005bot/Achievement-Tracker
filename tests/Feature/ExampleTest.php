<?php

it('redirects unauthenticated users to the login page', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
