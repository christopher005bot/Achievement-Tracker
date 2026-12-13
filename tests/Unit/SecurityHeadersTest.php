<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

test('security middleware adds headers without changing the response', function(){
    $middleware= new SecurityHeaders();

    $request = Request::create('/test', 'GET');

    $response = $middleware->handle(
        $request,
        fn ($request) => new Response('Test response', 200)
    );

    expect($response->getStatusCode())->toBe(200);

    expect($response->getContent())->toBe('Test response');
    
    expect($response->headers->get('X-Frame-Options'))
        ->toBe('DENY');

    expect($response->headers->get('X-Content-Type-Options'))
        ->toBe('nosniff');

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'");
});

test('security middleware adds HSTS to HTTPS responses', function (){
    $middleware = new SecurityHeaders();

    $request = Request::create('https://achievehub.test/login', 'GET');

    $response = $middleware->handle(
        $request,
        fn ($request) =>new Response('Test response', 200)
    );

    expect($response->headers->get('Strict-Transport-Security'))
        ->toBe('max-age=31536000');
});

test('security middleware does not add HSTS to HTTP responses', function(){
    $middleware = new SecurityHeaders();

    $request = Request::create('http://achievehub.test/login', 'GET');

    $response = $middleware->handle(
        $request,
        fn($request) => new Response('Test response', 200)
    );

    expect($response->headers->has('Strict-Transport-Security'))
        ->toBeFalse();
});