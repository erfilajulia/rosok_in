<?php

namespace Tests\Unit;

use App\Http\Middleware\CheckRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CheckRoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_middleware_menolak_jika_user_tidak_login(): void
    {
        $middleware = new CheckRole();
        $request = Request::create('/dashboard', 'GET');

        try {
            $middleware->handle($request, function ($req) {
                return new Response('lolos');
            }, 'admin');

            $this->fail('Middleware seharusnya melempar HttpException 403.');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
        }
    }

    public function test_middleware_menolak_role_yang_tidak_diizinkan(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $middleware = new CheckRole();
        $request = Request::create('/dashboard', 'GET');
        $request->setUserResolver(fn () => $pengelola);

        try {
            $middleware->handle($request, function ($req) {
                return new Response('lolos');
            }, 'admin');

            $this->fail('Middleware seharusnya melempar HttpException 403.');
        } catch (HttpException $e) {
            $this->assertEquals(403, $e->getStatusCode());
        }
    }

    public function test_middleware_meloloskan_role_yang_diizinkan(): void
    {
        $admin = User::factory()->admin()->create();

        $middleware = new CheckRole();
        $request = Request::create('/dashboard', 'GET');
        $request->setUserResolver(fn () => $admin);

        $result = $middleware->handle($request, function ($req) {
            return new Response('lolos');
        }, 'admin', 'pengelola');

        $this->assertEquals('lolos', $result->getContent());
    }

    public function test_middleware_meloloskan_salah_satu_dari_multi_role(): void
    {
        $pengelola = User::factory()->pengelola()->create();

        $middleware = new CheckRole();
        $request = Request::create('/data-barang', 'GET');
        $request->setUserResolver(fn () => $pengelola);

        $result = $middleware->handle($request, function ($req) {
            return new Response('lolos');
        }, 'admin', 'pengelola');

        $this->assertEquals('lolos', $result->getContent());
    }
}