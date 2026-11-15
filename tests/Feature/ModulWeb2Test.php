<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ModulWeb2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /**
     * P8: Seeder dan Pagination (Slide 1 - 19)
     */
    public function test_p8_post_pagination_and_views(): void
    {
        // Jalankan seeder P8 (Slide 6 & 7)
        $this->seed();

        // Slide 15: Buka /post, hitung 10 data, tombol halaman muncul
        $response = $this->get('/post');
        $response->assertStatus(200);
        $response->assertSee('Post Judul Ke-10');
        $response->assertSee('Halaman : 1');
        $response->assertSee('Jumlah Data : 10');
        $response->assertSee('Data Per Halaman : 10');

        // Klik halaman 2
        $responsePage2 = $this->get('/post?page=2');
        $responsePage2->assertStatus(200);

        // Ubah URL menjadi /post?page=99 -> halaman 99 tampil kosong tanpa error
        $responsePage99 = $this->get('/post?page=99');
        $responsePage99->assertStatus(200);
    }

    /**
     * P9: Authentication dan Middleware (Slide 20 - 37)
     */
    public function test_p9_auth_and_middleware(): void
    {
        // Buat user admin sesuai slide 26
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $regularUser = User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Slide 33: Guest diarahkan ke /login saat buka /post/projects
        $guestResponse = $this->get('/post/projects');
        $guestResponse->assertRedirect('/login');

        // Slide 33: Login dengan password salah -> pesan error
        $wrongPassResponse = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'passwordsalah',
        ]);
        $wrongPassResponse->assertSessionHasErrors();

        // Slide 33: Login sukses masuk /post/projects (Slide 27 & 35)
        $loginResponse = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
        $this->assertAuthenticatedAs($admin);
        $loginResponse->assertRedirect('/post/projects');

        // Setelah login, buka /post/projects lagi -> sukses
        $authResponse = $this->actingAs($admin)->get('/post/projects');
        $authResponse->assertStatus(200);

        // Slide 31 & 32: Middleware EnsureAdmin
        // Guest buka /admin -> redirect ke login
        $this->post('/logout');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/login');

        // User biasa (bukan admin@example.com) -> 403
        $this->actingAs($regularUser)->get('/admin')->assertStatus(403);

        // User admin (admin@example.com) -> 200
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    /**
     * P10: Dashboard Admin, File Upload dan Gallery (Slide 38 - 71)
     */
    public function test_p10_dashboard_and_file_upload_and_gallery(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $category = Category::create([
            'name' => 'Web',
            'slug' => 'web',
        ]);

        $technology = Technology::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
        ]);

        // Slide 42 & 45: Dashboard dengan Stat Card
        $dashboardResponse = $this->actingAs($admin)->get('/post/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard Admin');
        $dashboardResponse->assertSee('Projects');
        $dashboardResponse->assertSee('Categories');
        $dashboardResponse->assertSee('Technologies');
        $dashboardResponse->assertSee('Skills');

        // Slide 66: Validasi menolak non-gambar (pdf) dan gambar terlalu kecil (<400x300)
        $pdfFile = UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf');
        $smallImage = UploadedFile::fake()->image('kecil.jpg', 200, 200);

        $failResponse1 = $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Project Fail 1',
            'category_id' => $category->id,
            'status' => 'published',
            'thumbnail' => $pdfFile,
        ]);
        $failResponse1->assertSessionHasErrors('thumbnail');

        $failResponse2 = $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Project Fail 2',
            'category_id' => $category->id,
            'status' => 'published',
            'thumbnail' => $smallImage,
        ]);
        $failResponse2->assertSessionHasErrors('thumbnail');

        // Slide 57 & 66: Upload thumbnail valid (>=400x300)
        $validImage = UploadedFile::fake()->image('thumbnail.jpg', 500, 400);
        $storeResponse = $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Laravel Portfolio Project',
            'category_id' => $category->id,
            'status' => 'published',
            'short_description' => 'Ringkasan singkat project',
            'description' => 'Deskripsi lengkap project',
            'technologies' => [$technology->id],
            'thumbnail' => $validImage,
        ]);
        $storeResponse->assertRedirect('/post/projects/create');

        $project = Project::where('name', 'Laravel Portfolio Project')->first();
        $this->assertNotNull($project);
        $this->assertEquals('laravel-portfolio-project', $project->slug); // Slide 78
        Storage::disk('public')->assertExists($project->thumbnail);

        // Slide 58: Update + Hapus File Lama
        $newThumbnail = UploadedFile::fake()->image('new_thumb.png', 600, 400);
        $oldThumbnailPath = $project->thumbnail;

        $updateResponse = $this->actingAs($admin)->put("/post/projects/{$project->id}", [
            'name' => 'Laravel Portfolio Project Updated',
            'category_id' => $category->id,
            'status' => 'published',
            'thumbnail' => $newThumbnail,
        ]);
        $updateResponse->assertRedirect('/post/projects');

        $project->refresh();
        Storage::disk('public')->assertMissing($oldThumbnailPath);
        Storage::disk('public')->assertExists($project->thumbnail);

        // Slide 61 & 66: Upload multiple gambar sebagai gallery (3 gambar)
        $galleryImages = [
            UploadedFile::fake()->image('gallery1.jpg', 800, 600),
            UploadedFile::fake()->image('gallery2.jpg', 800, 600),
            UploadedFile::fake()->image('gallery3.jpg', 800, 600),
        ];

        $uploadGalleryResponse = $this->actingAs($admin)->post("/post/projects/{$project->id}/gallery", [
            'images' => $galleryImages,
        ]);
        $uploadGalleryResponse->assertSessionHasNoErrors();
        $this->assertEquals(3, $project->images()->count());

        // Slide 62 & 66: Hapus 1 gambar gallery
        $imageToDelete = $project->images()->first();
        $imagePath = $imageToDelete->image;
        Storage::disk('public')->assertExists($imagePath);

        $deleteGalleryResponse = $this->actingAs($admin)->delete("/post/projects/{$project->id}/gallery/{$imageToDelete->id}");
        $deleteGalleryResponse->assertSessionHasNoErrors();
        $this->assertEquals(2, $project->images()->count());
        Storage::disk('public')->assertMissing($imagePath);

        // Slide 59: Hapus Project + File
        $currentThumbnail = $project->thumbnail;
        $remainingGalleryImage = $project->images()->first()->image;

        $deleteProjectResponse = $this->actingAs($admin)->delete("/post/projects/{$project->id}");
        $deleteProjectResponse->assertRedirect('/post/projects');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($currentThumbnail);
        Storage::disk('public')->assertMissing($remainingGalleryImage);
    }

    /**
     * P11: Search, Filter dan Sorting (Slide 72 - 103)
     */
    public function test_p11_search_filter_sorting_and_slug_detail(): void
    {
        $categoryWeb = Category::create(['name' => 'Web Development', 'slug' => 'web-dev']);
        $categoryMobile = Category::create(['name' => 'Mobile Development', 'slug' => 'mobile-dev']);

        $techLaravel = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $techAndroid = Technology::create(['name' => 'Android Studio', 'slug' => 'android-studio']);

        // Buat 10 project published (Slide 80)
        for ($i = 1; $i <= 10; $i++) {
            $p = Project::create([
                'name' => 'Project Web ' . $i,
                'slug' => 'project-web-' . $i,
                'category_id' => $categoryWeb->id,
                'short_description' => 'Deskripsi web ' . $i,
                'description' => 'Detail deskripsi web ' . $i,
                'status' => 'published',
            ]);
            $p->technologies()->attach($techLaravel->id);
        }

        // 1 project mobile published
        $mobileProj = Project::create([
            'name' => 'Android Studio Mobile App',
            'slug' => 'android-studio-mobile-app',
            'category_id' => $categoryMobile->id,
            'short_description' => 'Aplikasi android studio',
            'description' => 'Detail aplikasi mobile',
            'status' => 'published',
        ]);
        $mobileProj->technologies()->attach($techAndroid->id);

        // 1 project draft (tidak boleh tampil di publik - Slide 80 & 94)
        $draftProj = Project::create([
            'name' => 'Project Rahasia Draft',
            'slug' => 'project-rahasia-draft',
            'category_id' => $categoryWeb->id,
            'status' => 'draft',
        ]);

        // Slide 95: Buka /projects tanpa parameter -> semua yang status published tampil, 9 item per halaman
        $response = $this->get('/projects');
        $response->assertStatus(200);
        $response->assertDontSee('Project Rahasia Draft'); // draft tidak tampil

        // Slide 95: Cari 'Android Studio'
        $searchResponse = $this->get('/projects?search=Android+Studio');
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Android Studio Mobile App');
        $searchResponse->assertDontSee('Project Web 1');

        // Slide 95: Tambah filter category
        $filterResponse = $this->get('/projects?category=mobile-dev');
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Android Studio Mobile App');
        $filterResponse->assertDontSee('Project Web 1');

        // Slide 95: Sort az
        $sortResponse = $this->get('/projects?sort=az');
        $sortResponse->assertStatus(200);

        // Slide 93 & 94: Route ID ke Slug /projects/{project:slug}
        // Project published -> 200
        $showResponse = $this->get('/projects/android-studio-mobile-app');
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Android Studio Mobile App');

        // Project draft dibuka lewat URL harus 404 (Slide 94)
        $draftShowResponse = $this->get('/projects/project-rahasia-draft');
        $draftShowResponse->assertStatus(404);
    }
}
