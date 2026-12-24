<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'email' => "$role@tes.test", 'password' => 'password123', 'role' => $role]);
    }

    public function test_editor_ditolak_di_manajemen_pengguna(): void
    {
        $this->actingAs($this->user('editor'))->get('/admin/users')->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/jobs')->assertRedirect('/login');
    }

    public function test_admin_bisa_menambah_lowongan_dengan_slug_unik(): void
    {
        $this->actingAs($this->user('admin'));
        $data = ['title' => 'Staf TI', 'company' => 'PT A', 'location' => 'Banjarmasin', 'deadline' => '2027-01-31', 'body' => 'Isi'];
        $this->post('/admin/jobs', $data);
        $this->post('/admin/jobs', $data);
        $this->assertDatabaseHas('jobs', ['slug' => 'staf-ti']);
        $this->assertDatabaseHas('jobs', ['slug' => 'staf-ti-2']);
    }

    public function test_lowongan_kosong_ditolak(): void
    {
        $this->actingAs($this->user('admin'))->post('/admin/jobs', [])->assertSessionHasErrors('title');
    }

    public function test_halaman_publik_terbuka(): void
    {
        foreach (['/', '/berita', '/pengumuman', '/lowongan', '/alumni'] as $url) $this->get($url)->assertOk();
    }
}
