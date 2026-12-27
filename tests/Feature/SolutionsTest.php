<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class SolutionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_solutions_are_discoverable_and_prefill_sales_enquiries(): void
    {
        $home = $this->get('/')->assertOk()->assertSee('id="solutions"', false);
        $sitemap = $this->get('/sitemap.xml')->assertOk();

        foreach (config('solutions') as $slug => $solution) {
            $url = route('solutions.show', $slug);
            $home->assertSee($url);
            $sitemap->assertSee($url);
            $page = $this->get($url)->assertOk()->assertSeeText($solution['name']);
            $upcoming = $solution['upcoming'] ?? false;
            $subject = ($upcoming ? 'Launch interest - ' : 'Sales enquiry - ').$solution['name'].' APIs';
            $contact = route('contact', ['subject' => $subject]);
            $page->assertSee($contact);
            $this->get($contact)->assertOk()->assertSee('value="'.e($subject).'"', false);

            if ($upcoming) {
                $page->assertSee('Coming soon')->assertSee('Register interest')
                    ->assertDontSee('View pricing')->assertDontSee('GET /api/v1');
            } else {
                $page->assertSee('Talk to sales')->assertSee('View pricing');
                foreach ($solution['uses'] as [, $path]) {
                    $page->assertSee('GET /api/v1/'.$path);
                    $route = app('router')->getRoutes()->match(Request::create('/api/v1/'.$path));
                    $this->assertStringStartsWith('api/v1/', $route->uri());
                }
            }
        }

        $this->get('/solutions/unknown')->assertNotFound();
    }

    public function test_vehicle_interest_reaches_the_enquiry_queue(): void
    {
        $subject = 'Launch interest - RC Verification & Challan APIs';
        $this->post('/contact', [
            'first-name' => 'Test', 'last-name' => 'Buyer', 'email' => 'buyer@example.org',
            'subject' => $subject, 'message' => 'Please share the launch plans.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('website_queries', ['subject' => $subject, 'status' => 'pending']);
    }
}
