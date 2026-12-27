<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Option;
use App\Models\Product;
use App\Models\User;
use App\Support\SiteViewData;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SiteViewDataTest extends TestCase
{
    use DatabaseTransactions;

    protected function tearDown(): void
    {
        SiteViewData::flush();
        $this->app->forgetInstance(SiteViewData::class);

        parent::tearDown();
    }

    public function test_shared_data_queries_do_not_repeat_per_rendered_view(): void
    {
        $slug = Product::value('slug');

        $optionsQueries = 0;
        $celebrationsQueries = 0;
        DB::listen(function ($query) use (&$optionsQueries, &$celebrationsQueries) {
            if (preg_match('/from [`"]?options[`"]?/i', $query->sql)) {
                $optionsQueries++;
            }
            if (preg_match('/from [`"]?celebrations[`"]?/i', $query->sql)) {
                $celebrationsQueries++;
            }
        });

        foreach (['/', '/catalog', '/tovar/'.$slug, '/policy'] as $uri) {
            SiteViewData::flush();
            $this->app->forgetInstance(SiteViewData::class);
            $optionsQueries = 0;
            $celebrationsQueries = 0;

            $this->get($uri)->assertOk();

            $this->assertLessThanOrEqual(1, $optionsQueries, "Повторные запросы options на {$uri}");
            $this->assertLessThanOrEqual(1, $celebrationsQueries, "Повторные запросы celebrations на {$uri}");
        }
    }

    public function test_sitemap_does_not_load_public_view_shared_data(): void
    {
        SiteViewData::flush();
        $this->app->forgetInstance(SiteViewData::class);

        $sharedQueries = 0;
        DB::listen(function ($query) use (&$sharedQueries) {
            if (preg_match('/from [`"]?(options|celebrations)[`"]?/i', $query->sql)) {
                $sharedQueries++;
            }
        });

        $this->get('/sitemap.xml')->assertOk();
        $this->assertSame(0, $sharedQueries);
    }

    public function test_public_pages_and_catalog_menu_render_expected_data(): void
    {
        $phone = Option::where('name', 'phone')->value('value');
        $slug = Product::value('slug');

        $this->get('/')->assertOk()->assertSee($phone, false);
        $this->get('/policy')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contacts')->assertOk();
        $this->get('/tovar/'.$slug)->assertOk();

        $menuHtml = view('components.catalog-menu')->render();
        foreach ($this->mainCategoryTitles() as $title) {
            $this->assertStringContainsString($title, $menuHtml);
        }
    }

    public function test_yml_feed_keeps_its_own_full_category_list(): void
    {
        $response = $this->get('/yml-feed/all')->assertOk();
        $response->assertHeader('Content-Type', 'text/xml; charset=utf-8');

        $this->assertSame(Category::count(), substr_count($response->getContent(), '<category id='));
    }

    public function test_service_memoizes_results_within_request(): void
    {
        SiteViewData::flush();
        $this->app->forgetInstance(SiteViewData::class);
        $service = app(SiteViewData::class);

        $optionQueries = 0;
        DB::listen(function ($query) use (&$optionQueries) {
            if (preg_match('/from [`"]?options[`"]?/i', $query->sql)) {
                $optionQueries++;
            }
        });

        $first = $service->options();
        $second = $service->options();

        $this->assertSame($first, $second);
        $this->assertSame(1, $optionQueries);
    }

    public function test_edit_options_screen_invalidates_site_view_cache(): void
    {
        $admin = User::create([
            'name' => 'Temp Site Options Admin',
            'email' => 'temp_site_options_'.uniqid().'@example.test',
            'password' => bcrypt('temp-password'),
            'permissions' => ['platform.index' => true],
        ]);
        $option = Option::query()->firstOrFail();
        $newValue = 'Тестовое значение опции '.uniqid();

        app(SiteViewData::class)->options();
        $this->assertTrue(Cache::has('site_view.options'));

        $page = $this->actingAs($admin)->get('/admin/options/'.$option->id.'/edit');
        $page->assertOk();
        preg_match('/name="_state"[^>]*value="([^"]+)"/', $page->getContent(), $matches);
        $this->assertNotEmpty($matches, 'Не найдено поле состояния экрана');

        $response = $this->post('/admin/options/'.$option->id.'/edit/save_info', [
            '_state' => html_entity_decode($matches[1]),
            'value' => $newValue,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('options', [
            'id' => $option->id,
            'value' => $newValue,
        ]);
        $this->assertTrue(Cache::missing('site_view.options'));

        $this->app->forgetInstance(SiteViewData::class);
        $this->assertSame($newValue, app(SiteViewData::class)->options()[$option->name]);
    }

    private function mainCategoryTitles(): array
    {
        return Category::where('in_main', true)->pluck('title')->all();
    }
}
