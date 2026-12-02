<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<string> */
    private array $avatarPaths = [];

    protected function tearDown(): void
    {
        foreach ($this->avatarPaths as $path) {
            $fullPath = public_path($path);

            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }

        parent::tearDown();
    }

    public function test_guests_are_redirected_from_the_profile_page(): void
    {
        $this->get(route('admin.profile'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_users_cannot_access_the_profile_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.profile'))
            ->assertForbidden();
    }

    public function test_admin_can_view_the_profile_page(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee($admin->email);
    }

    public function test_admin_can_update_name_and_email(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin Baru',
                'email' => 'admin.baru@sekolah.test',
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Admin Baru',
            'email' => 'admin.baru@sekolah.test',
        ]);
    }

    public function test_admin_can_upload_a_profile_photo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 320, 320),
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasNoErrors();

        $admin->refresh();
        $this->trackAvatar($admin->avatar);

        $this->assertNotNull($admin->avatar);
        $this->assertStringStartsWith('uploads/avatars/', $admin->avatar);
        $this->assertFileExists(public_path($admin->avatar));
    }

    public function test_admin_can_replace_an_existing_profile_photo(): void
    {
        $admin = $this->admin();
        $oldPath = 'uploads/avatars/old-avatar.jpg';

        $this->writeAvatarFile($oldPath);
        $admin->update(['avatar' => $oldPath]);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'avatar' => UploadedFile::fake()->image('avatar.jpg', 320, 320),
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasNoErrors();

        $admin->refresh();
        $this->trackAvatar($admin->avatar);

        $this->assertFileDoesNotExist(public_path($oldPath));
        $this->assertFileExists(public_path($admin->avatar));
    }

    public function test_admin_can_remove_a_profile_photo(): void
    {
        $admin = $this->admin();
        $path = 'uploads/avatars/remove-me.jpg';

        $this->writeAvatarFile($path);
        $admin->update(['avatar' => $path]);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'remove_avatar' => '1',
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasNoErrors();

        $this->assertNull($admin->fresh()->avatar);
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_profile_photo_must_be_a_supported_image(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
                'avatar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('avatar');

        $this->assertNull($admin->fresh()->avatar);
    }

    public function test_email_must_be_unique(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $other->email,
            ])
            ->assertSessionHasErrors('email');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function writeAvatarFile(string $path): void
    {
        $fullPath = public_path($path);

        if (! is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0775, true);
        }

        file_put_contents($fullPath, 'test');

        $this->trackAvatar($path);
    }

    private function trackAvatar(?string $path): void
    {
        if (! $path || in_array($path, $this->avatarPaths, true)) {
            return;
        }

        $this->avatarPaths[] = $path;
    }
}
