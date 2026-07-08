<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\OrmawaApplication;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RecruitmentTest extends TestCase
{
    use RefreshDatabase;

    private User $ormawaAdmin;
    private User $student;
    private Ormawa $ormawa;

    protected function setUp(): void
    {
        parent::setUp();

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
    }

    /**
     * Test Ormawa Admin can manage recruitment settings.
     */
    public function test_ormawa_admin_can_toggle_recruitment_settings()
    {
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.recruitment.settings'), [
                'recruitment_open' => '1',
                'recruitment_description' => 'Ayo bergabung bersama HIMA TI Polbeng!',
            ]);

        $response->assertRedirect(route('ormawa.recruitment'));
        $this->ormawa->refresh();
        $this->assertTrue($this->ormawa->recruitment_open);
        $this->assertEquals('Ayo bergabung bersama HIMA TI Polbeng!', $this->ormawa->recruitment_description);
    }

    /**
     * Test student can apply when recruitment is open.
     */
    public function test_student_can_apply_when_recruitment_is_open()
    {
        // 1. Open recruitment
        $this->ormawa->update([
            'recruitment_open' => true,
            'recruitment_description' => 'Syarat: Mahasiswa aktif semester 2 atau 4.',
        ]);

        Storage::fake('public');
        $fakeDoc = UploadedFile::fake()->create('cv.pdf', 1000, 'application/pdf');

        // 2. Submit application
        $response = $this->actingAs($this->student)
            ->post(route('ormawa.apply', $this->ormawa->slug), [
                'document' => $fakeDoc,
                'notes' => 'Saya ingin berkontribusi aktif di divisi humas.',
            ]);

        $response->assertRedirect(route('ormawa.show', ['slug' => $this->ormawa->slug, 'tab' => 'recruitment']));
        $this->assertDatabaseHas('ormawa_applications', [
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'notes' => 'Saya ingin berkontribusi aktif di divisi humas.',
            'status' => 'pending',
        ]);
    }

    /**
     * Test student cannot apply when recruitment is closed.
     */
    public function test_student_cannot_apply_when_recruitment_is_closed()
    {
        $this->ormawa->update(['recruitment_open' => false]);

        Storage::fake('public');
        $fakeDoc = UploadedFile::fake()->create('cv.pdf', 1000, 'application/pdf');

        $response = $this->actingAs($this->student)
            ->post(route('ormawa.apply', $this->ormawa->slug), [
                'document' => $fakeDoc,
                'notes' => 'Saya mau daftar.',
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('ormawa_applications', [
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
        ]);
    }

    /**
     * Test student cannot apply multiple times to the same Ormawa.
     */
    public function test_student_cannot_apply_multiple_times()
    {
        $this->ormawa->update(['recruitment_open' => true]);

        // Create initial application
        OrmawaApplication::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'document_path' => 'cv.pdf',
            'status' => 'pending',
        ]);

        Storage::fake('public');
        $fakeDoc = UploadedFile::fake()->create('cv2.pdf', 1000, 'application/pdf');

        // Try applying again
        $response = $this->actingAs($this->student)
            ->post(route('ormawa.apply', $this->ormawa->slug), [
                'document' => $fakeDoc,
            ]);

        $response->assertSessionHas('error');
        $this->assertEquals(1, OrmawaApplication::where('ormawa_id', $this->ormawa->id)->where('user_id', $this->student->id)->count());
    }

    /**
     * Test Ormawa Admin can accept student application.
     */
    public function test_ormawa_admin_can_accept_application()
    {
        $application = OrmawaApplication::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'document_path' => 'cv.pdf',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.recruitment.accept', $application->id));

        $response->assertRedirect(route('ormawa.recruitment'));
        
        $application->refresh();
        $this->assertEquals('accepted', $application->status);

        // Verify automatically added to members
        $this->assertDatabaseHas('ormawa_members', [
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'position' => 'Anggota',
            'is_bph' => false,
        ]);

        // Verify notification was created
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'is_read' => false,
        ]);
    }

    /**
     * Test Ormawa Admin can reject student application.
     */
    public function test_ormawa_admin_can_reject_application()
    {
        $application = OrmawaApplication::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'document_path' => 'cv.pdf',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.recruitment.reject', $application->id));

        $response->assertRedirect(route('ormawa.recruitment'));
        
        $application->refresh();
        $this->assertEquals('rejected', $application->status);

        // Verify NOT added to members
        $this->assertDatabaseMissing('ormawa_members', [
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
        ]);

        // Verify notification was created
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Pendaftaran Ditolak',
        ]);
    }

    /**
     * Test student can mark notification as read.
     */
    public function test_student_can_mark_notification_as_read()
    {
        $notification = Notification::create([
            'user_id' => $this->student->id,
            'title' => 'Pendaftaran Diterima 🎉',
            'message' => 'Selamat!',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.notifications.read', $notification->id));

        $response->assertRedirect();
        $notification->refresh();
        $this->assertTrue($notification->is_read);
    }

    /**
     * Test student can view their joined organizations (Organisasiku).
     */
    public function test_student_can_view_my_organizations()
    {
        // 1. Create a membership for the student
        $membership = \App\Models\OrmawaMember::create([
            'ormawa_id' => $this->ormawa->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'position' => 'Bendahara',
            'is_bph' => true,
        ]);

        // 2. Access my-organizations page
        $response = $this->actingAs($this->student)
            ->get(route('student.my_organizations'));

        $response->assertStatus(200);
        $response->assertSee('Bendahara');
        $response->assertSee($this->ormawa->name);
    }
}
