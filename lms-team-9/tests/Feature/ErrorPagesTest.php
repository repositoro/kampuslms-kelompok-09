<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_forbidden_request_uses_the_custom_403_page(): void
    {
        Route::get('/test-forbidden', fn () => abort(403));

        $this->get('/test-forbidden')
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }

    public function test_missing_page_uses_the_custom_404_page(): void
    {
        $this->get('/test-page-that-does-not-exist')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_expired_session_uses_the_custom_419_page(): void
    {
        Route::get('/test-session-expired', fn () => abort(419));

        $this->get('/test-session-expired')
            ->assertStatus(419)
            ->assertSee('Sesi berakhir')
            ->assertSee('Sesi Anda telah berakhir.');
    }

    public function test_server_error_uses_the_custom_500_page(): void
    {
        config(['app.debug' => false]);
        Route::get('/test-server-error', fn () => throw new \RuntimeException('Test exception'));

        $this->get('/test-server-error')
            ->assertInternalServerError()
            ->assertSee('Terjadi kesalahan')
            ->assertDontSee('Test exception');
    }
}
