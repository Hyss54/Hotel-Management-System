<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_user_guide(): void
    {
        $this->get(route('user-guide.index'))->assertRedirect(route('login'));
        $this->get(route('user-guide.pdf'))->assertRedirect(route('login'));
    }

    public function test_authenticated_staff_can_view_user_guide_and_download_pdf(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create(['is_active' => true]);

        $webResponse = $this->actingAs($user)->get(route('user-guide.index'));
        $webResponse->assertOk();
        $webResponse->assertSee('Welcome to Gold Plus Hotel System');
        $webResponse->assertSee('Download PDF Guide');
        $webResponse->assertSee('Booking a Room, Check-In &amp; Check-Out', false);
        $webResponse->assertSee('Quick "I Want To..." Cheat Sheet', false);
        $webResponse->assertSee('images/guide/01-dashboard.jpg');
        $webResponse->assertSee('images/guide/07-housekeeping.jpg');
        $webResponse->assertSee('images/guide/10-users-privileges.jpg');

        $pdfResponse = $this->actingAs($user)->get(route('user-guide.pdf'));
        $pdfResponse->assertOk();
        $pdfResponse->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }
}
