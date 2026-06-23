<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Http\Request;
use App\Http\Middleware\CorsMiddleware;
use Illuminate\Http\Response;

class CorsMiddlewareTest extends TestCase
{
    public function test_cors_middleware_with_wildcard()
    {
        config(['cors_custom.allowed_origins' => '*']);
        $request = Request::create('/test', 'GET');
        $middleware = new CorsMiddleware();

        $response = $middleware->handle($request, function () {
            return new Response();
        });

        $this->assertEquals('*', $response->headers->get('Access-Control-Allow-Origin'));
    }

    public function test_cors_middleware_with_specific_origin()
    {
        config(['cors_custom.allowed_origins' => 'http://example.com,http://test.com']);
        $request = Request::create('/test', 'GET');
        $request->headers->set('Origin', 'http://example.com');

        $middleware = new CorsMiddleware();

        $response = $middleware->handle($request, function () {
            return new Response();
        });

        $this->assertEquals('http://example.com', $response->headers->get('Access-Control-Allow-Origin'));
        $this->assertEquals('Origin', $response->headers->get('Vary'));
    }

    public function test_cors_middleware_with_disallowed_origin()
    {
        config(['cors_custom.allowed_origins' => 'http://example.com']);
        $request = Request::create('/test', 'GET');
        $request->headers->set('Origin', 'http://hacker.com');

        $middleware = new CorsMiddleware();

        $response = $middleware->handle($request, function () {
            return new Response();
        });

        $this->assertNull($response->headers->get('Access-Control-Allow-Origin'));
    }
}
