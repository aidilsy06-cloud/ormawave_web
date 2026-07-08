<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\DocumentRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentRequestTest extends TestCase
{
    use RefreshDatabase;

    private User $ormawaAdmin;
    private User $student;
    private Ormawa $ormawa;
    private User $mpmUser;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Create Ormawa
        $this->ormawa = Ormawa::create([
            'name' => 'Himpunan Mahasiswa Teknik Informatika (HIMA TI)',
            'slug' => 'hima-ti',
            'category' => 'Himpunan',
            'description' => 'Himpunan mahasiswa TI.',
        ]);

        // Create Ormawa Admin User
        $this->ormawaAdmin = User::create([
            'name' => 'Admin HIMA TI',
            'email' => 'himati@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $this->ormawa->id,
        ]);

        // Create Student User
        $this->student = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@student.polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'student',
            'nim' => '3103211001',
        ]);

        // Create MPM User
        $this->mpmUser = User::create([
            'name' => 'Auditor MPM',
            'email' => 'mpm@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mpm',
        ]);
    }

    /**
     * Test student can request active organization letter only if they are a member.
     */
    public function test_student_can_request_letter_if_member()
    {
        // 1. Attempt request without membership (should fail)
        $response = $this->actingAs($this->student)
            ->post(route('student.documents.store'), [
                'ormawa_id' => $this->ormawa->id,
                'purpose' => 'Persyaratan Beasiswa',
                'content' => 'Request aktif pengurus.',
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('document_requests', ['user_id' => $this->student->id]);

        // 2. Add student to memberships
        OrmawaMember::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'position' => 'Anggota',
            'is_bph' => false,
        ]);

        // 3. Request again (should succeed)
        $response = $this->actingAs($this->student)
            ->post(route('student.documents.store'), [
                'ormawa_id' => $this->ormawa->id,
                'purpose' => 'Persyaratan Beasiswa',
                'content' => 'Request aktif pengurus.',
            ]);

        $response->assertRedirect(route('student.documents.index'));
        $this->assertDatabaseHas('document_requests', [
            'user_id' => $this->student->id,
            'ormawa_id' => $this->ormawa->id,
            'type' => 'aktif_organisasi',
            'purpose' => 'Persyaratan Beasiswa',
            'status' => 'pending',
        ]);
    }

    /**
     * Test Ormawa Admin can approve or reject student requests.
     */
    public function test_ormawa_admin_can_process_requests()
    {
        // Add membership & create request
        OrmawaMember::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'position' => 'Anggota',
        ]);

        $requestDoc = DocumentRequest::create([
            'user_id' => $this->student->id,
            'ormawa_id' => $this->ormawa->id,
            'type' => 'aktif_organisasi',
            'purpose' => 'Lomba Karya Tulis',
            'content' => 'Details.',
        ]);

        // 1. Approve request with signature
        $signature = UploadedFile::fake()->create('ttd.png', 50, 'image/png');
        
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.documents.process', $requestDoc->id), [
                'status' => 'approved',
                'signature' => $signature,
            ]);

        $response->assertRedirect(route('ormawa.documents.index'));
        
        $requestDoc->refresh();
        $this->assertEquals('approved', $requestDoc->status);
        $this->assertNotNull($requestDoc->signed_path);
        Storage::disk('public')->assertExists($requestDoc->signed_path);
        $this->assertEquals($this->ormawaAdmin->id, $requestDoc->processed_by);

        // 2. Reject request (recreate pending request first)
        $requestDoc2 = DocumentRequest::create([
            'user_id' => $this->student->id,
            'ormawa_id' => $this->ormawa->id,
            'type' => 'aktif_organisasi',
            'purpose' => 'Beasiswa Lain',
            'content' => 'Details 2.',
        ]);

        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.documents.process', $requestDoc2->id), [
                'status' => 'rejected',
                'status_note' => 'Format tujuan salah. Harap direvisi.',
            ]);

        $response->assertRedirect(route('ormawa.documents.index'));
        
        $requestDoc2->refresh();
        $this->assertEquals('rejected', $requestDoc2->status);
        $this->assertEquals('Format tujuan salah. Harap direvisi.', $requestDoc2->status_note);
    }

    /**
     * Test Ormawa Admin can request official letter from MPM, and MPM can process it.
     */
    public function test_ormawa_admin_request_to_mpm_and_mpm_approval()
    {
        // 1. Admin requests to MPM
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.documents.store'), [
                'purpose' => 'Izin Kegiatan Dies Natalis',
                'content' => 'Pelaksanaan tanggal 25 Juni di Aula Utama.',
            ]);

        $response->assertRedirect(route('ormawa.documents.index'));
        $this->assertDatabaseHas('document_requests', [
            'ormawa_id' => $this->ormawa->id,
            'type' => 'izin_kegiatan',
            'purpose' => 'Izin Kegiatan Dies Natalis',
            'status' => 'pending',
        ]);

        $requestDoc = DocumentRequest::where('type', 'izin_kegiatan')->first();

        // 2. MPM views inbox
        $response = $this->actingAs($this->mpmUser)
            ->get(route('mpm.documents.index'));
        $response->assertStatus(200);
        $response->assertSee('Izin Kegiatan Dies Natalis');

        // 3. MPM approves request
        $signature = UploadedFile::fake()->create('ttd_mpm.png', 50, 'image/png');
        $response = $this->actingAs($this->mpmUser)
            ->post(route('mpm.documents.process', $requestDoc->id), [
                'status' => 'approved',
                'signature' => $signature,
            ]);

        $response->assertRedirect(route('mpm.documents.index'));
        
        $requestDoc->refresh();
        $this->assertEquals('approved', $requestDoc->status);
        Storage::disk('public')->assertExists($requestDoc->signed_path);
    }

    /**
     * Test admin of another Ormawa cannot process this Ormawa's requests.
     */
    public function test_cross_ormawa_admin_cannot_process_requests()
    {
        $otherOrmawa = Ormawa::create([
            'name' => 'UKM Seni & Budaya',
            'slug' => 'ukm-seni',
            'category' => 'UKM',
        ]);

        $otherAdmin = User::create([
            'name' => 'Admin Seni',
            'email' => 'seni@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $otherOrmawa->id,
        ]);

        OrmawaMember::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'position' => 'Anggota',
        ]);

        $requestDoc = DocumentRequest::create([
            'user_id' => $this->student->id,
            'ormawa_id' => $this->ormawa->id,
            'type' => 'aktif_organisasi',
            'purpose' => 'Persyaratan Lomba',
            'content' => 'Details.',
        ]);

        // Cross-processing attempt (should fail with 403)
        $signature = UploadedFile::fake()->create('ttd.png', 50, 'image/png');
        $response = $this->actingAs($otherAdmin)
            ->post(route('ormawa.documents.process', $requestDoc->id), [
                'status' => 'approved',
                'signature' => $signature,
            ]);

        $response->assertStatus(403);
        $requestDoc->refresh();
        $this->assertEquals('pending', $requestDoc->status); // unchanged
    }
}
