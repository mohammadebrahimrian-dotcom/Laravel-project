<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_profile_photo_uses_a_versioned_private_url_and_square_dimensions(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);

        $this->actingAs($admin)->post(route('manage.profile.photo.update'), [
            'photo' => UploadedFile::fake()->image('portrait.jpg', 900, 1200)->size(1000),
        ])->assertSessionHasNoErrors();

        $path = $admin->fresh()->profile_photo_path;
        $version = substr(hash('sha256', $path), 0, 12);

        $this->get(route('manage.dashboard'))
            ->assertOk()
            ->assertSee(route('manage.profile.photo', ['v' => $version]), false)
            ->assertSee('width="40" height="40"', false);
    }

    public function test_missing_private_photo_file_uses_the_neutral_fallback_instead_of_a_broken_image(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create([
            'role' => 'Admin',
            'status' => 'Active',
            'profile_photo_path' => 'profile-photos/missing.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('manage.dashboard'))
            ->assertOk()
            ->assertDontSee('<img src="'.route('manage.profile.photo'), false);
    }

    public function test_photo_validation_error_reopens_the_account_menu(): void
    {
        $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);

        $response = $this->actingAs($admin)
            ->followingRedirects()
            ->from(route('manage.dashboard'))
            ->post(route('manage.profile.photo.update'), [
                'photo' => UploadedFile::fake()->create('avatar.svg', 20, 'image/svg+xml'),
            ]);

        $response
            ->assertOk()
            ->assertSee('admin-photo-error', false);
        $this->assertMatchesRegularExpression(
            '/<details\s+class="admin-account-menu"[^>]*\bopen\b[^>]*>/',
            $response->getContent(),
        );
    }
}
