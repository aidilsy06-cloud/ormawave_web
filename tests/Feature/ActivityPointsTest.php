<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ActivityPoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ActivityPointsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $mpmUser;
    private User $student;
    private User $otherStudent;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Create Super Admin
        $this->superAdmin = User::create([
            'name' => 'Super Admin Polbeng',
            'email' => 'admin@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // Create MPM
        $this->mpmUser = User::create([
            'name' => 'Auditor MPM',
            'email' => 'mpm@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mpm',
        ]);

        // Create Student
        $this->student = User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'student',
            'nim' => '3103221001',
        ]);

        // Create Other Student
        $this->otherStudent = User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'student',
            'nim' => '3103221002',
        ]);
    }

    public function test_student_can_submit_point_claim()
    {
        $response = $this->actingAs($this->student)
            ->get(route('student.points.index'));
        $response->assertStatus(200);

        // Upload fake certificate document
        $file = UploadedFile::fake()->create('sertifikat.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->student)
            ->post(route('student.points.store'), [
                'title' => 'Panitia LDKM 2026',
                'category' => 'kepanitiaan',
                'proof' => $file,
            ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('activity_points', [
            'user_id' => $this->student->id,
            'title' => 'Panitia LDKM 2026',
            'category' => 'kepanitiaan',
            'points' => 15, // Kepanitiaan = 15 points
            'status' => 'pending',
        ]);
    }

    public function test_points_matrix_mapping()
    {
        $categories = [
            'prestasi' => 25,
            'pengurus' => 20,
            'kepanitiaan' => 15,
            'pelatihan' => 10,
            'seminar' => 5,
        ];

        foreach ($categories as $cat => $expectedPoints) {
            $file = UploadedFile::fake()->create("proof_{$cat}.png", 100, 'image/png');

            $this->actingAs($this->student)
                ->post(route('student.points.store'), [
                    'title' => "Kegiatan {$cat}",
                    'category' => $cat,
                    'proof' => $file,
                ]);

            $this->assertDatabaseHas('activity_points', [
                'user_id' => $this->student->id,
                'title' => "Kegiatan {$cat}",
                'category' => $cat,
                'points' => $expectedPoints,
            ]);
        }
    }

    public function test_mpm_can_approve_claim()
    {
        $claim = ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Panitia Futsal Cup',
            'category' => 'kepanitiaan',
            'points' => 15,
            'proof_path' => 'proofs/fake.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->mpmUser)
            ->get(route('mpm.points.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->mpmUser)
            ->post(route('mpm.points.process', $claim->id), [
                'status' => 'approved',
            ]);

        $response->assertRedirect();
        $this->assertEquals('approved', $claim->fresh()->status);
        $this->assertEquals($this->mpmUser->id, $claim->fresh()->processed_by);

        // Student should receive notification
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Klaim Poin Keaktifan DISETUJUI ✅',
        ]);
    }

    public function test_mpm_can_reject_claim_with_note()
    {
        $claim = ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Peserta Webinar AWS',
            'category' => 'seminar',
            'points' => 5,
            'proof_path' => 'proofs/fake.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->mpmUser)
            ->post(route('mpm.points.process', $claim->id), [
                'status' => 'rejected',
                'status_note' => 'Bukti sertifikat terpotong/buram.',
            ]);

        $response->assertRedirect();
        $this->assertEquals('rejected', $claim->fresh()->status);
        $this->assertEquals('Bukti sertifikat terpotong/buram.', $claim->fresh()->status_note);

        // Student should receive notification
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Klaim Poin Keaktifan DITOLAK ❌',
        ]);
    }

    public function test_super_admin_can_approve_claim()
    {
        $claim = ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Juara 1 Hackathon',
            'category' => 'prestasi',
            'points' => 25,
            'proof_path' => 'proofs/fake.png',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.points.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.points.process', $claim->id), [
                'status' => 'approved',
            ]);

        $response->assertRedirect();
        $this->assertEquals('approved', $claim->fresh()->status);
    }

    public function test_cross_roles_cannot_process_claims()
    {
        $claim = ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Peserta Seminar Coding',
            'category' => 'seminar',
            'points' => 5,
            'proof_path' => 'proofs/fake.png',
            'status' => 'pending',
        ]);

        // Student cannot process
        $response = $this->actingAs($this->otherStudent)
            ->post(route('mpm.points.process', $claim->id), [
                'status' => 'approved',
            ]);
        $response->assertStatus(403);

        // Status remains pending
        $this->assertEquals('pending', $claim->fresh()->status);
    }

    public function test_points_calculation_only_includes_approved()
    {
        // 1. Approved Claim (15 Poin)
        ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Panitia Event A',
            'category' => 'kepanitiaan',
            'points' => 15,
            'proof_path' => 'proofs/fake.png',
            'status' => 'approved',
        ]);

        // 2. Pending Claim (5 Poin)
        ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Seminar B',
            'category' => 'seminar',
            'points' => 5,
            'proof_path' => 'proofs/fake.png',
            'status' => 'pending',
        ]);

        // 3. Rejected Claim (10 Poin)
        ActivityPoint::create([
            'user_id' => $this->student->id,
            'title' => 'Workshop C',
            'category' => 'pelatihan',
            'points' => 10,
            'proof_path' => 'proofs/fake.png',
            'status' => 'rejected',
        ]);

        $this->assertEquals(15, $this->student->totalApprovedPoints());
    }
}
