<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventPresenceTest extends TestCase
{
    use RefreshDatabase;

    private User $ormawaAdmin;
    private User $student;
    private Ormawa $ormawa;
    private Event $event;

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

        // Create Event
        $this->event = Event::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Workshop Programming Laravel 12',
            'slug' => 'workshop-laravel',
            'location' => 'Lab Komputer 3',
            'start_date' => now()->subHours(2),
            'end_date' => now()->addHours(2),
            'status' => 'ongoing',
        ]);
    }

    /**
     * Test Ormawa Admin can access and update event presence code settings.
     */
    public function test_ormawa_admin_can_manage_presence_code()
    {
        // 1. Check access
        $response = $this->actingAs($this->ormawaAdmin)
            ->get(route('ormawa.events.presence', $this->event->id));
        $response->assertStatus(200);

        // 2. Set active presence code
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.events.presence.update', $this->event->id), [
                'presence_active' => '1',
                'presence_code' => 'KODE-HADIR',
                'presence_expires_at' => now()->addMinutes(30)->format('Y-m-d H:i:s'),
            ]);

        $response->assertRedirect(route('ormawa.events.presence', $this->event->id));
        $this->event->refresh();
        $this->assertTrue($this->event->presence_active);
        $this->assertEquals('KODE-HADIR', $this->event->presence_code);
        $this->assertNotNull($this->event->presence_expires_at);
    }

    /**
     * Test student can verify presence with a correct code.
     */
    public function test_student_can_verify_presence_with_correct_code()
    {
        // Register student to event
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'registered',
        ]);

        // Setup active presence code
        $this->event->update([
            'presence_active' => true,
            'presence_code' => 'CODELARAVEL',
            'presence_expires_at' => now()->addHour(),
        ]);

        // Submit presence
        $response = $this->actingAs($this->student)
            ->post(route('student.events.presence', $this->event->id), [
                'presence_code' => 'CODELARAVEL',
            ]);

        $response->assertRedirect();
        
        $registration->refresh();
        $this->assertEquals('attended', $registration->status);

        // Assert certificate was created
        $this->assertDatabaseHas('certificates', [
            'event_registration_id' => $registration->id,
        ]);
    }

    /**
     * Test student cannot verify presence with incorrect code.
     */
    public function test_student_cannot_verify_presence_with_incorrect_code()
    {
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'registered',
        ]);

        $this->event->update([
            'presence_active' => true,
            'presence_code' => 'CODELARAVEL',
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.events.presence', $this->event->id), [
                'presence_code' => 'WRONGCODE',
            ]);

        $response->assertSessionHasErrors('presence_code');
        
        $registration->refresh();
        $this->assertEquals('registered', $registration->status);
        $this->assertDatabaseMissing('certificates', [
            'event_registration_id' => $registration->id,
        ]);
    }

    /**
     * Test student cannot verify presence with expired code.
     */
    public function test_student_cannot_verify_presence_with_expired_code()
    {
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'registered',
        ]);

        $this->event->update([
            'presence_active' => true,
            'presence_code' => 'EXPIRED123',
            'presence_expires_at' => now()->subMinute(),
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.events.presence', $this->event->id), [
                'presence_code' => 'EXPIRED123',
            ]);

        $response->assertSessionHas('error');
        
        $registration->refresh();
        $this->assertEquals('registered', $registration->status);
    }

    /**
     * Test student can view certificate if marked attended.
     */
    public function test_student_can_view_certificate()
    {
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'attended',
        ]);

        $certificate = Certificate::create([
            'event_registration_id' => $registration->id,
            'certificate_code' => 'CERT/HTI/2026/0001',
            'verification_hash' => 'dummyhash123',
        ]);

        $response = $this->actingAs($this->student)
            ->get(route('student.certificates.show', $registration->id));

        $response->assertStatus(200);
        $response->assertSee('CERT/HTI/2026/0001');
        $response->assertSee('Budi Santoso');
    }

    /**
     * Test student cannot view certificate if not attended.
     */
    public function test_student_cannot_view_certificate_if_not_attended()
    {
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'registered',
        ]);

        $response = $this->actingAs($this->student)
            ->get(route('student.certificates.show', $registration->id));

        $response->assertRedirect(route('dashboard.student'));
        $response->assertSessionHas('error');
    }

    /**
     * Test Ormawa Admin can manually toggle attendance for registered students.
     */
    public function test_ormawa_admin_can_toggle_participant_attendance()
    {
        $registration = EventRegistration::create([
            'event_id' => $this->event->id,
            'user_id' => $this->student->id,
            'status' => 'registered',
        ]);

        // Toggle to attended
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.events.participants.toggle', ['event' => $this->event->id, 'registration' => $registration->id]));

        $response->assertRedirect();
        $registration->refresh();
        $this->assertEquals('attended', $registration->status);
        $this->assertDatabaseHas('certificates', [
            'event_registration_id' => $registration->id,
        ]);

        // Toggle back to absent/registered
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.events.participants.toggle', ['event' => $this->event->id, 'registration' => $registration->id]));

        $response->assertRedirect();
        $registration->refresh();
        $this->assertEquals('registered', $registration->status);
        $this->assertDatabaseMissing('certificates', [
            'event_registration_id' => $registration->id,
        ]);
    }
}
