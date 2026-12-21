<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_and_detail_routes_return_200_ok(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $program = StudyProgram::create([
            'name' => 'Pendidikan Guru Sekolah Dasar',
            'slug' => 'pendidikan-guru-sekolah-dasar',
            'degree' => 'S1',
            'faculty' => 'Fakultas Ilmu Pendidikan',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Program studi pencetak guru kelas sekolah dasar.',
            'image' => 'images/berita-3.jpg',
        ]);

        Facility::create([
            'name' => 'Microteaching Lab',
            'slug' => 'microteaching-lab',
            'category' => 'Laboratorium',
            'description' => 'Laboratorium simulasi mengajar modern.',
            'image' => 'images/fasilitas-1.jpg',
        ]);

        $post = Post::create([
            'user_id' => $admin->id,
            'title' => 'Seminar Nasional Kurikulum Digital',
            'slug' => 'seminar-nasional-kurikulum-digital',
            'type' => 'berita',
            'excerpt' => 'Ringkasan seminar nasional.',
            'content' => 'Konten lengkap seminar nasional kurikulum digital.',
            'thumbnail' => 'images/berita-1.jpg',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $material = TeachingMaterial::create([
            'user_id' => $admin->id,
            'study_program_id' => $program->id,
            'title' => 'RPS Pembelajaran Berbasis Proyek',
            'slug' => 'rps-pembelajaran-berbasis-proyek',
            'category' => 'RPS',
            'lecturer_name' => 'Dr. Ratna Wijaya, M.Pd.',
            'description' => 'Deskripsi RPS pembelajaran berbasis proyek.',
            'file_path' => 'materials/rps-pbl.pdf',
            'file_type' => 'PDF',
            'file_size' => '2.4 MB',
            'download_count' => 10,
            'is_published' => true,
        ]);

        $this->get('/')->assertStatus(200);
        $this->get('/program-studi')->assertStatus(200);
        $this->get('/fasilitas')->assertStatus(200);
        $this->get('/berita')->assertStatus(200);
        $this->get('/berita/' . $post->slug)->assertStatus(200);
        $this->get('/perangkat-ajar')->assertStatus(200);
        $this->get('/perangkat-ajar/' . $material->slug)->assertStatus(200);
    }

    public function test_downloading_teaching_material_increments_download_count(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('materials/contoh-rps.pdf', '%PDF-1.4 test');

        $admin = User::factory()->create(['role' => 'admin']);

        $material = TeachingMaterial::create([
            'user_id' => $admin->id,
            'title' => 'RPS Contoh Unduhan',
            'slug' => 'rps-contoh-unduhan',
            'category' => 'RPS',
            'lecturer_name' => 'Dr. Ratna Wijaya, M.Pd.',
            'description' => 'RPS untuk pengujian unduhan.',
            'file_path' => 'materials/contoh-rps.pdf',
            'file_type' => 'PDF',
            'file_size' => '120 KB',
            'download_count' => 5,
            'is_published' => true,
        ]);

        $response = $this->get('/perangkat-ajar/' . $material->slug . '/unduh');

        $response->assertStatus(200);
        $this->assertDatabaseHas('teaching_materials', [
            'id' => $material->id,
            'download_count' => 6,
        ]);
    }

    public function test_admin_can_crud_users_study_programs_and_facilities(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // 1. CRUD User
        $this->post('/admin/users', [
            'name' => 'Dosen Baru',
            'email' => 'dosen.baru@sarabakawa.ac.id',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/admin/users');

        $createdUser = User::where('email', 'dosen.baru@sarabakawa.ac.id')->firstOrFail();

        $this->put('/admin/users/' . $createdUser->id, [
            'name' => 'Dosen Baru Updated',
            'email' => 'dosen.baru@sarabakawa.ac.id',
            'role' => 'admin',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'name' => 'Dosen Baru Updated',
            'role' => 'admin',
        ]);

        $this->delete('/admin/users/' . $createdUser->id)->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);

        // 2. CRUD Program Studi
        $this->post('/admin/study-programs', [
            'name' => 'Pendidikan IPA',
            'degree' => 'S1',
            'faculty' => 'Fakultas Pendidikan MIPA',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Program studi pendidikan IPA.',
        ])->assertRedirect('/admin/study-programs');

        $program = StudyProgram::where('name', 'Pendidikan IPA')->firstOrFail();

        $this->put('/admin/study-programs/' . $program->id, [
            'name' => 'Pendidikan IPA Terpadu',
            'degree' => 'S1',
            'faculty' => 'Fakultas Pendidikan MIPA',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Deskripsi terbaru.',
        ])->assertRedirect('/admin/study-programs');

        $this->assertDatabaseHas('study_programs', [
            'id' => $program->id,
            'name' => 'Pendidikan IPA Terpadu',
        ]);

        $this->delete('/admin/study-programs/' . $program->id)->assertRedirect('/admin/study-programs');
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);

        // 3. CRUD Fasilitas
        $this->post('/admin/facilities', [
            'name' => 'Studio Podcast Kampus',
            'category' => 'Studio Digital',
            'description' => 'Studio produksi audio pendidikan.',
        ])->assertRedirect('/admin/facilities');

        $facility = Facility::where('name', 'Studio Podcast Kampus')->firstOrFail();

        $this->put('/admin/facilities/' . $facility->id, [
            'name' => 'Studio Podcast & Video',
            'category' => 'Studio Digital',
            'description' => 'Deskripsi fasilitas diperbarui.',
        ])->assertRedirect('/admin/facilities');

        $this->assertDatabaseHas('facilities', [
            'id' => $facility->id,
            'name' => 'Studio Podcast & Video',
        ]);

        $this->delete('/admin/facilities/' . $facility->id)->assertRedirect('/admin/facilities');
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_editor_can_create_and_update_posts_and_teaching_materials(): void
    {
        Storage::fake('public');

        $editor = User::factory()->create(['role' => 'editor']);
        $program = StudyProgram::create([
            'name' => 'Magister Teknologi Pendidikan',
            'slug' => 'magister-teknologi-pendidikan',
            'degree' => 'S2',
            'description' => 'Program pascasarjana teknologi pendidikan.',
        ]);

        $this->actingAs($editor);

        // Create & Update Post
        $this->post('/admin/posts', [
            'title' => 'Berita Uji Coba Editor',
            'type' => 'berita',
            'excerpt' => 'Ringkasan berita uji coba.',
            'content' => 'Isi berita uji coba editor.',
            'is_published' => '1',
        ])->assertRedirect('/admin/posts');

        $post = Post::where('title', 'Berita Uji Coba Editor')->firstOrFail();

        $this->put('/admin/posts/' . $post->id, [
            'title' => 'Berita Uji Coba Editor Diperbarui',
            'type' => 'pengumuman',
            'excerpt' => 'Ringkasan baru.',
            'content' => 'Isi berita diperbarui.',
            'is_published' => '1',
        ])->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Berita Uji Coba Editor Diperbarui',
            'type' => 'pengumuman',
        ]);

        // Create & Update TeachingMaterial
        $file = UploadedFile::fake()->create('modul-uji.pdf', 512, 'application/pdf');

        $this->post('/admin/teaching-materials', [
            'title' => 'Modul Uji Coba Editor',
            'study_program_id' => $program->id,
            'category' => 'Modul',
            'lecturer_name' => 'Bagus Santoso, M.Kom.',
            'description' => 'Deskripsi modul uji coba.',
            'file' => $file,
            'is_published' => '1',
        ])->assertRedirect('/admin/teaching-materials');

        $material = TeachingMaterial::where('title', 'Modul Uji Coba Editor')->firstOrFail();
        Storage::disk('public')->assertExists($material->file_path);

        $this->put('/admin/teaching-materials/' . $material->id, [
            'title' => 'Modul Uji Coba Editor V2',
            'study_program_id' => $program->id,
            'category' => 'Bahan Ajar',
            'lecturer_name' => 'Bagus Santoso, M.Kom.',
            'description' => 'Deskripsi diperbarui.',
            'is_published' => '1',
        ])->assertRedirect('/admin/teaching-materials');

        $this->assertDatabaseHas('teaching_materials', [
            'id' => $material->id,
            'title' => 'Modul Uji Coba Editor V2',
            'category' => 'Bahan Ajar',
        ]);
    }

    public function test_editor_is_forbidden_from_admin_only_routes(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor);

        $this->get('/admin/users')->assertStatus(403);
        $this->post('/admin/users', [])->assertStatus(403);

        $this->get('/admin/study-programs')->assertStatus(403);
        $this->post('/admin/study-programs', [])->assertStatus(403);

        $this->get('/admin/facilities')->assertStatus(403);
        $this->post('/admin/facilities', [])->assertStatus(403);
    }
}
