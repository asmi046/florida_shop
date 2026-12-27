<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CssAssetLoadingTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_pages_load_only_shared_styles_and_five_module_entries(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertSame(3, $this->countBuiltStylesheets($html));
        $this->assertSame(5, $this->countModuleScripts($html));
        $this->assertSame(0, $this->countStylesheetAsset($html, '/build/assets/auth-'));
        $this->assertSame(0, $this->countStylesheetAsset($html, '/build/assets/cabinet-'));
        $this->assertSame(0, $this->countStylesheetAsset($html, '/build/assets/glightbox-'));
        $this->assertStringNotContainsString('mainsearch', $html);
    }

    public function test_auth_styles_are_loaded_only_on_auth_pages(): void
    {
        foreach (['/login', '/register', '/passrec'] as $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertSame(1, $this->countStylesheetAsset($html, '/build/assets/auth-'), $uri);
            $this->assertSame(0, $this->countStylesheetAsset($html, '/build/assets/cabinet-'), $uri);
        }
    }

    public function test_cabinet_styles_are_loaded_only_on_cabinet_pages(): void
    {
        $user = User::create([
            'name' => 'Temp CSS Cabinet User',
            'email' => 'temp_css_cabinet_'.uniqid().'@example.test',
            'password' => bcrypt('temp-password'),
        ]);

        $mainHtml = $this->actingAs($user)->get('/cabinet')->assertOk()->getContent();
        $this->assertSame(1, $this->countStylesheetAsset($mainHtml, '/build/assets/cabinet-'));
        $this->assertSame(0, $this->countStylesheetAsset($mainHtml, '/build/assets/auth-'));

        $ordersHtml = $this->actingAs($user)->get('/cabinet/orders')->assertOk()->getContent();
        $this->assertSame(1, $this->countStylesheetAsset($ordersHtml, '/build/assets/cabinet-'));
    }

    public function test_glightbox_is_not_imported_statically_in_global_app(): void
    {
        $appJs = file_get_contents(resource_path('js/app.js'));

        $this->assertStringNotContainsString("import Glightbox from 'glightbox'", $appJs);
        $this->assertStringNotContainsString("import 'glightbox/dist/css/glightbox.css'", $appJs);
        $this->assertStringContainsString("import('glightbox/dist/css/glightbox.css')", $appJs);
    }

    private function countStylesheetAsset(string $html, string $needle): int
    {
        preg_match_all('/<link[^>]+>/i', $html, $matches);
        $count = 0;
        foreach ($matches[0] as $tag) {
            if (str_contains($tag, 'rel="stylesheet"') && str_contains($tag, $needle)) {
                $count++;
            }
        }

        return $count;
    }

    private function countBuiltStylesheets(string $html): int
    {
        preg_match_all('/<link[^>]+>/i', $html, $matches);
        $count = 0;
        foreach ($matches[0] as $tag) {
            if (str_contains($tag, 'rel="stylesheet"') && str_contains($tag, '/build/assets/')) {
                $count++;
            }
        }

        return $count;
    }

    private function countModuleScripts(string $html): int
    {
        preg_match_all('/<script[^>]+type="module"[^>]+src="[^"]+\/build\/assets\/[^"]+\.js"/i', $html, $matches);

        return count($matches[0]);
    }
}
