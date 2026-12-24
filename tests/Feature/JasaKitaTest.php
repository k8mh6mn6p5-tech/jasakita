<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JasaKitaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private User $rina;

    private User $dedi;

    private User $admin;

    private User $budi;

    private WorkerProfile $p;

    private array $payload;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (['rina', 'dedi', 'budi', 'admin'] as $key) {
            $this->$key = User::whereEmail("$key@jasakita.test")->firstOrFail();
        }
        $this->p = $this->dedi->profile;
        $this->payload = ['skill_id' => $this->p->skills->first()->id, 'description' => 'Tolong perbaiki pintu kamar tidur yang rusak.',
            'address' => 'Jalan Rahasia 75', 'scheduled_at' => now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i')];
    }

    private function signup(): array
    {
        return ['name' => 'Anita Sari', 'phone' => '081234567890', 'email' => 'anita@example.test', 'role' => 'customer', 'password' => 'Contoh123!', 'password_confirmation' => 'Contoh123!'];
    }

    private function book(): Booking
    {
        $this->actingAs($this->rina)->post('/pesan/'.$this->p->id, $this->payload)->assertSessionHasNoErrors()->assertRedirect();

        return Booking::latest('id')->first();
    }

    private function change($b, $status, $extra = [])
    {
        return $this->patch("/pesanan/$b->id", ['status' => $status] + $extra);
    }

    public function test_ac01_register_login_logout(): void
    {
        $this->post('/daftar', $this->signup())->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Anita');
        $this->assertDatabaseHas('users', ['email' => 'anita@example.test', 'is_active' => true, 'role' => 'customer']);
        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/pesan/1')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => $this->rina->email, 'password' => 'Rina123!'])->assertRedirect('/pesan/1');
    }

    public function test_ac02_duplicate_and_admin_registration(): void
    {
        $this->post('/daftar', ['email' => $this->rina->email, 'phone' => $this->rina->phone, 'role' => 'admin'] + $this->signup())->assertSessionHasErrors(['email', 'phone', 'role']);
        $this->assertDatabaseMissing('users', ['name' => 'Anita Sari']);
    }

    public function test_ac03_filter_and_visibility(): void
    {
        $this->assertSame(20, WorkerProfile::listed()->count());
        $this->get('/')->assertOk()->assertSee('Kategori jasa')->assertSee('3 pekerja');
        $this->get('/cari?q=tukang&area=Coblong')->assertOk()->assertSee('Dedi Suherman')->assertSee('Tukang kayu')->assertSee('Rp150.000')->assertDontSee('Agus Setiawan');
        $this->get('/cari?stars=4&category=1&min=100&max=200000&sort=price')->assertOk()->assertSee('Dedi Suherman');
        $this->get('/cari?page=2')->assertOk()->assertSee('Belum ada ulasan');
        $this->get('/cari?q=KosongXYZ')->assertOk()->assertSee('Belum ada pekerja')->assertSee('Reset filter');
        $this->get('/pekerja/1')->assertOk()->assertSee('Rina P.')->assertDontSee('Rina Putri')->assertDontSee($this->dedi->phone)->assertDontSee($this->dedi->email);
        $this->p->update(['available' => false]);
        $this->get('/pekerja/1')->assertSee('Belum tersedia');
        $this->actingAs($this->rina)->post('/pesan/1', $this->payload)->assertSessionHasErrors('skill_id');
        $this->actingAs($this->admin)->patch('/admin/pengguna/'.$this->dedi->id);
        $this->get('/cari?q=Dedi')->assertDontSee('Dedi Suherman');
        $this->get('/pekerja/1')->assertNotFound();
        $this->post('/keluar');
        $this->post('/masuk', ['email' => $this->dedi->email, 'password' => 'Dedi123!'])->assertSessionHasErrors();
    }

    public function test_ac04_pending_privacy_and_price(): void
    {
        $b = $this->book();
        $this->assertSame('PENDING', $b->status);
        $this->p->update(['estimated_rate' => 999]);
        $this->actingAs($this->dedi)->get('/pesanan?status=PENDING')->assertSee('Tukang kayu');
        $this->get("/pesanan/$b->id")->assertOk()->assertSee('Coblong')->assertSee('Rp150.000')->assertDontSee($b->address)->assertDontSee($this->rina->phone);
        $this->actingAs($this->budi)->get("/pesanan/$b->id")->assertNotFound();
        $this->change($b, 'ACCEPTED')->assertNotFound();
    }

    public function test_ac05_accept_conflict_and_finality(): void
    {
        $b = $this->book();
        $other = $this->book();
        $this->actingAs($this->dedi);
        $this->change($b, 'ACCEPTED')->assertSessionHasNoErrors();
        $this->change($other, 'ACCEPTED')->assertSessionHasErrors('status');
        $this->get("/pesanan/$b->id")->assertSee($b->address)->assertSee($this->rina->phone);
        $this->actingAs($this->rina)->get("/pesanan/$b->id")->assertSee($this->dedi->phone);
        $this->change($b, 'COMPLETED')->assertSessionHasErrors('status');
        $this->change($b, 'CANCELLED');
        $this->actingAs($this->dedi);
        $this->change($b, 'COMPLETED')->assertSessionHasErrors('status');
        $this->assertSame('CANCELLED', $b->fresh()->status);
        $this->get("/pesanan/$b->id")->assertDontSee($b->address);
    }

    public function test_ac06_completion_review_and_crud(): void
    {
        $b = $this->book();
        $path = "/pesanan/$b->id/ulasan";
        $this->actingAs($this->dedi);
        $this->change($b, 'ACCEPTED');
        $this->change($b, 'COMPLETED');
        $this->actingAs($this->rina)->get($path)->assertOk();
        $review = ['rating' => 1, 'comment' => 'Perlu perbaikan lagi.'];
        $this->post($path, ['rating' => 6, 'comment' => 'abc'])->assertSessionHasErrors(['rating', 'comment']);
        $this->post($path, $review)->assertSessionHasNoErrors();
        $this->get('/pekerja/1')->assertSee('7 ulasan')->assertSee('4,3')->assertSee($review['comment']);
        $this->post($path, $review)->assertSessionHasErrors('rating');
        $this->put($path, ['rating' => 5, 'comment' => 'Sudah diperbaiki kembali.']);
        $this->get('/pekerja/1')->assertSee('Sudah diperbaiki kembali.');
        $this->delete($path);
        $this->get('/pekerja/1')->assertSee('6 ulasan');
        $this->post($path, $review)->assertSessionHasErrors('rating');
    }

    public function test_ac07_no_premature_reviews(): void
    {
        $b = $this->book();
        $path = "/pesanan/$b->id/ulasan";
        $this->get($path)->assertRedirect("/pesanan/$b->id")->assertSessionHasErrors('rating');
        $this->post($path, ['rating' => 4, 'comment' => 'Ulasan sebelum selesai'])->assertSessionHasErrors('rating');
        $this->assertNull($b->review);
    }

    public function test_ac08_moderation(): void
    {
        $review = $this->p->ratings()->first();
        $path = "/admin/ulasan/$review->id";
        $this->actingAs($this->admin)->patch($path, ['is_visible' => 0])->assertSessionHasErrors('moderation_note');
        $this->patch($path, ['is_visible' => 0, 'moderation_note' => 'Perlu pemeriksaan']);
        $this->get('/pekerja/1')->assertSee('5 ulasan')->assertSee('5,0')->assertDontSee($review->comment);
        $this->assertSame('Perlu pemeriksaan', $review->fresh()->moderation_note);
        $this->patch($path, ['is_visible' => 1, 'moderation_note' => 'Sudah diperiksa']);
        $this->get('/pekerja/1')->assertSee('6 ulasan')->assertSee($review->comment);
    }

    public function test_ac09_role_access(): void
    {
        $this->actingAs($this->rina)->get('/admin')->assertRedirect('/dashboard')->assertSessionHasErrors();
        $this->get('/admin/pengguna')->assertRedirect('/dashboard');
        $this->get('/profil')->assertRedirect('/dashboard');
        $this->actingAs($this->admin)->patch('/admin/pengguna/'.$this->admin->id)->assertSessionHasErrors();
        $this->get('/pesanan/1')->assertOk()->assertDontSee('Jalan Contoh');
    }

    public function test_pages_and_catalog_rules(): void
    {
        foreach (['/masuk', '/daftar'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach (['rina' => ['/pesan/1'], 'admin' => ['/admin/kategori', '/admin/pengguna?role=worker&active=1', '/ulasan'], 'dedi' => ['/profil', '/ulasan']] as $key => $urls) {
            $this->actingAs($this->$key);
            foreach (array_merge($urls, ['/dashboard', '/akun', '/pesanan', '/pesanan/1']) as $url) {
                $this->get($url)->assertOk();
            }
        }
        $this->actingAs($this->admin);
        $this->post('/admin/kategori/keahlian/1', ['action' => 'delete'])->assertSessionHasErrors();
        $this->post('/admin/kategori/kategori', ['name' => 'Binatu', 'description' => 'Cuci pakaian', 'is_active' => 1])->assertSessionHasNoErrors();
        $id = Category::latest('id')->first()->id;
        $this->post('/admin/kategori/keahlian', ['category_id' => $id, 'name' => 'Setrika', 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('skills', ['name' => 'Setrika']);
        $this->post('/admin/kategori/kategori/1', ['name' => 'Pertukangan', 'description' => 'Contoh', 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get('/cari?q=Dedi')->assertDontSee('Dedi Suherman');
    }

    public function test_profile_and_upload(): void
    {
        Storage::fake('local');
        $this->post('/daftar', ['role' => 'worker'] + $this->signup());
        $this->get('/profil')->assertOk();
        $data = ['bio' => 'Saya membantu pertukangan', 'skills' => [1], 'estimated_rate' => 45000, 'rate_unit' => 'jam', 'available' => 1, 'service_area' => 'Coblong'];
        $this->put('/profil', ['photo' => UploadedFile::fake()->create('berkas.pdf', 100)] + $data)->assertSessionHasErrors('photo');
        $this->put('/profil', ['photo' => UploadedFile::fake()->image('foto.jpg')] + $data)->assertSessionHasNoErrors();
        $this->get('/foto/'.auth()->user()->photo)->assertOk();
        $this->get('/cari?q=Anita')->assertSeeText('Anita Sari')->assertSee('1 pekerja ditemukan');
        $this->delete('/profil');
        $this->get('/cari?q=Anita')->assertDontSeeText('Anita Sari')->assertSee('0 pekerja ditemukan');
    }

    public function test_order_rules_and_worker_cancellation(): void
    {
        $this->actingAs($this->rina)->post('/pesan/1', ['scheduled_at' => '2020-01-01T10:00', 'description' => 'halo'] + $this->payload)->assertSessionHasErrors(['scheduled_at', 'description']);
        $b = $this->book();
        $this->actingAs($this->dedi);
        $this->change($b, 'ACCEPTED');
        $this->change($b, 'CANCELLED')->assertSessionHasErrors('reason');
        $this->change($b, 'CANCELLED', ['reason' => 'Ada keperluan']);
        $this->assertSame('CANCELLED', $b->fresh()->status);
        $b = $this->book();
        $this->actingAs($this->dedi);
        $this->change($b, 'REJECTED', ['reason' => 'Di luar area']);
        $this->assertSame('REJECTED', $b->fresh()->status);
    }

    public function test_account_and_password_verification(): void
    {
        $this->actingAs($this->rina)->put('/akun', ['name' => 'Rina Uji', 'phone' => '080099990000', 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['id' => $this->rina->id, 'role' => 'customer', 'name' => 'Rina Uji']);
        $password = ['password' => 'AmanUji123!', 'password_confirmation' => 'AmanUji123!'];
        $this->put('/sandi', ['current_password' => 'keliru'] + $password)->assertSessionHasErrors('current_password');
        $this->put('/sandi', ['current_password' => 'Rina123!'] + $password)->assertSessionHasNoErrors();
        $this->post('/keluar');
        $this->post('/masuk', ['email' => $this->rina->email, 'password' => 'AmanUji123!'])->assertRedirect('/dashboard');
    }

    public function test_portfolio_and_different_skill(): void
    {
        Storage::fake('local');
        $this->actingAs($this->rina)->post('/pesan/1', ['skill_id' => 8] + $this->payload)->assertSessionHasErrors('skill_id');
        $data = ['bio' => 'Ahli kayu', 'skills' => [1, 2], 'estimated_rate' => 150000, 'rate_unit' => 'hari', 'available' => 1, 'service_area' => 'Coblong'];
        $files = array_map(fn ($i) => UploadedFile::fake()->image("foto$i.png"), range(1, 4));
        $this->actingAs($this->dedi)->put('/profil', ['portfolio' => $files] + $data)->assertSessionHasErrors('portfolio');
        $this->put('/profil', ['portfolio' => array_slice($files, 0, 3)] + $data)->assertSessionHasNoErrors();
        $this->assertCount(3, $this->p->fresh()->portfolio);
        $this->get('/cari?skill=2')->assertSee('Tukang cat');
        $this->get('/pekerja/1')->assertSee('Portofolio')->assertSee('Ahli kayu');
    }

    public function test_search_with_100_profiles_and_300_reviews(): void
    {
        $template = Booking::first();
        for ($i = 21; $i <= 100; $i++) {
            $worker = $this->dedi->replicate();
            $worker->email = "tambahan$i@example.test";
            $worker->phone = '08111'.sprintf('%06d', $i);
            $worker->name = "Contoh $i";
            $worker->save();
            $profile = $this->p->replicate();
            $profile->user_id = $worker->id;
            $profile->save();
            $profile->skills()->sync([1]);
            for ($j = 0; $j < ($i < 87 ? 3 : 2); $j++) {
                $order = $template->replicate();
                $order->worker_id = $worker->id;
                $order->save();
                $order->review()->create(['customer_id' => $order->customer_id, 'worker_id' => $worker->id, 'rating' => '4', 'comment' => 'Layanan sangat memuaskan.']);
            }
        }
        $this->assertDatabaseCount('worker_profiles', 100);
        $this->assertDatabaseCount('reviews', 300);
        $this->get('/')->assertOk();
        $this->get('/cari')->assertOk()->assertSee('100 pekerja ditemukan')->assertViewHas('profiles',fn ($result) => $result->count() === 12);
        $this->get('/pekerja/1')->assertOk()->assertSee('6 ulasan');
    }
}
