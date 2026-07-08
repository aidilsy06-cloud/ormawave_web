<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\Event;
use App\Models\Documentation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OrmawaSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $ormawaAdmin;
    private User $student;
    private Ormawa $ormawa;
    private Event $event;

    protected function setUp(): void
    {
        parent::setUp();

        // Create Ormawa
        $this->ormawa = Ormawa::create([
            'name' => 'Badan Eksekutif Mahasiswa (BEM) Polbeng',
            'slug' => 'bem-polbeng',
            'category' => 'BEM',
            'description' => 'Lembaga eksekutif mahasiswa tertinggi.',
            'logo' => 'https://images.unsplash.com/photo-1521791136064-7986c295944b?w=150',
            'vision' => 'Visi BEM',
            'mission' => 'Misi BEM',
        ]);

        // Create Super Admin
        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Create Ormawa Admin
        $this->ormawaAdmin = User::create([
            'name' => 'Ormawa Admin',
            'email' => 'bem@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $this->ormawa->id,
        ]);

        // Create Student
        $this->student = User::create([
            'name' => 'Student User',
            'email' => 'student@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
            'nim' => '3103221001',
            'phone' => '081234567891',
        ]);

        // Create Event
        $this->event = Event::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Polbeng Fest 2026',
            'slug' => 'polbeng-fest-2026',
            'description' => 'Festival tahunan terbesar.',
            'location' => 'Gedung Serbaguna Polbeng',
            'start_date' => now()->addDays(15),
            'end_date' => now()->addDays(17),
            'status' => 'upcoming',
        ]);
    }

    /**
     * Test public pages accessibility.
     */
    public function test_public_pages_are_accessible(): void
    {
        $this->get(route('home'))->assertStatus(200);
        $this->get(route('ormawa.index'))->assertStatus(200);
        $this->get(route('ormawa.show', $this->ormawa->slug))->assertStatus(200);
        $this->get(route('events.index'))->assertStatus(200);
        $this->get(route('events.show', $this->event->slug))->assertStatus(200);
        $this->get(route('documentations.index'))->assertStatus(200);
    }

    /**
     * Test guest cannot access dashboard routes.
     */
    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('dashboard.admin'))->assertRedirect(route('login'));
        $this->get(route('dashboard.ormawa'))->assertRedirect(route('login'));
        $this->get(route('dashboard.student'))->assertRedirect(route('login'));
    }

    /**
     * Test student login and student dashboard features.
     */
    public function test_student_dashboard_access_and_profile_update(): void
    {
        $this->actingAs($this->student);

        // Access student dashboard
        $this->get(route('dashboard.student'))
            ->assertStatus(200)
            ->assertSee($this->student->name);

        // Access student profile
        $this->get(route('student.profile'))
            ->assertStatus(200)
            ->assertSee($this->student->nim);

        // Edit Profile
        $response = $this->put(route('student.profile.update'), [
            'name' => 'Student Updated Name',
            'phone' => '089999999999',
            'nim' => '3103221999',
            'email' => 'student_new@polbeng.ac.id',
        ]);

        $response->assertRedirect(route('student.profile'));
        $this->student->refresh();
        $this->assertEquals('Student Updated Name', $this->student->name);
        $this->assertEquals('3103221999', $this->student->nim);
    }

    /**
     * Test student event registration and cancellation.
     */
    public function test_student_can_register_and_cancel_event(): void
    {
        $this->actingAs($this->student);

        // Register for event
        $response = $this->post(route('events.register', $this->event->slug));
        $response->assertRedirect();
        
        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $this->student->id,
            'event_id' => $this->event->id,
        ]);

        // Cancel registration
        $response = $this->post(route('events.cancel', $this->event->slug));
        $response->assertRedirect();

        $this->assertDatabaseMissing('event_registrations', [
            'user_id' => $this->student->id,
            'event_id' => $this->event->id,
        ]);
    }

    /**
     * Test Ormawa Admin dashboard features (Add Member, Create Event).
     */
    public function test_ormawa_admin_dashboard_features(): void
    {
        $this->actingAs($this->ormawaAdmin);

        // Access dashboard
        $this->get(route('dashboard.ormawa'))
            ->assertStatus(200)
            ->assertSee($this->ormawa->name);

        $response = $this->put(route('ormawa.profile.update'), [
            'description' => 'Updated Description BEM',
            'vision' => 'Visi Baru BEM',
            'mission' => 'Misi Baru BEM',
            'instagram' => 'bem_updated',
            'facebook' => 'BEM Updated Facebook',
            'website' => 'https://bem-new.polbeng.ac.id',
        ]);
        $response->assertRedirect(route('ormawa.dashboard'));
        $this->ormawa->refresh();
        $this->assertEquals('Updated Description BEM', $this->ormawa->description);
        $this->assertEquals('Visi Baru BEM', $this->ormawa->vision);

        // Create Member
        $response = $this->post(route('ormawa.members.store'), [
            'name' => 'BPH Member Test',
            'position' => 'Sekretaris II',
            'is_bph' => 1,
        ]);
        $response->assertRedirect(route('ormawa.members'));
        $this->assertDatabaseHas('ormawa_members', [
            'ormawa_id' => $this->ormawa->id,
            'name' => 'BPH Member Test',
            'position' => 'Sekretaris II',
            'is_bph' => true,
        ]);

        // Create Event
        $response = $this->post(route('ormawa.events.store'), [
            'title' => 'Event Baru Ormawa',
            'description' => 'Description untuk Event baru',
            'location' => 'Aula Terbuka',
            'start_date' => now()->addDays(5)->format('Y-m-d H:i'),
            'end_date' => now()->addDays(5)->addHours(3)->format('Y-m-d H:i'),
            'status' => 'upcoming',
        ]);
        $response->assertRedirect(route('ormawa.events'));
        $this->assertDatabaseHas('events', [
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Event Baru Ormawa',
        ]);
    }

    /**
     * Test Super Admin features (CRUD Ormawa, Update User Role).
     */
    public function test_super_admin_features(): void
    {
        $this->actingAs($this->superAdmin);

        // Access dashboard
        $this->get(route('dashboard.admin'))
            ->assertStatus(200)
            ->assertSee('Super Admin');

        // Create new Ormawa
        $response = $this->post(route('admin.ormawas.store'), [
            'name' => 'HIMA Elektro Polbeng',
            'category' => 'Himpunan',
            'description' => 'Himpunan Mahasiswa Teknik Elektro Polbeng.',
            'vision' => 'Visi HIMA Elektro',
            'mission' => 'Misi HIMA Elektro',
        ]);
        $response->assertRedirect(route('admin.ormawas'));
        $this->assertDatabaseHas('ormawas', [
            'name' => 'HIMA Elektro Polbeng',
            'slug' => 'hima-elektro-polbeng',
        ]);

        // Update User Role to Ormawa Admin and assign Ormawa
        $response = $this->put(route('admin.users.update_role', $this->student->id), [
            'role' => 'ormawa_admin',
            'ormawa_id' => $this->ormawa->id,
        ]);
        $response->assertRedirect(route('admin.users'));
        $this->student->refresh();
        $this->assertEquals('ormawa_admin', $this->student->role);
        $this->assertEquals($this->ormawa->id, $this->student->ormawa_id);
    }

    /**
     * Test MPM dashboard access control.
     */
    public function test_mpm_dashboard_access_control(): void
    {
        $mpmUser = User::create([
            'name' => 'MPM User',
            'email' => 'mpm@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mpm',
        ]);

        // Student gets 403 on MPM dashboard
        $this->actingAs($this->student);
        $this->get(route('dashboard.mpm'))->assertStatus(403);

        // MPM gets 200
        $this->actingAs($mpmUser);
        $this->get(route('dashboard.mpm'))
            ->assertStatus(200)
            ->assertSee('Dashboard MPM');
    }

    /**
     * Test Ormawa Admin can upload LPJ PDF.
     */
    public function test_ormawa_admin_can_upload_lpj(): void
    {
        Storage::fake('public');
        $this->actingAs($this->ormawaAdmin);

        // Mark event as completed
        $this->event->update(['status' => 'completed']);

        // Upload fake LPJ PDF
        $file = UploadedFile::fake()->create('lpj_kegiatan.pdf', 500, 'application/pdf');

        $response = $this->post(route('ormawa.events.upload_lpj', $this->event->id), [
            'lpj_file' => $file,
            'actual_budget' => 3500000,
        ]);

        $response->assertRedirect(route('ormawa.lpj'));
        
        $this->event->refresh();
        $this->assertEquals('pending', $this->event->lpj_status);
        $this->assertEquals(3500000, $this->event->actual_budget);
        $this->assertNotNull($this->event->lpj_file);

        Storage::disk('public')->assertExists($this->event->lpj_file);
    }

    /**
     * Test MPM can approve LPJ.
     */
    public function test_mpm_can_approve_lpj(): void
    {
        $mpmUser = User::create([
            'name' => 'MPM User',
            'email' => 'mpm@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mpm',
        ]);

        $this->event->update([
            'status' => 'completed',
            'lpj_file' => 'lpj_reports/fake.pdf',
            'lpj_status' => 'pending',
            'actual_budget' => 4000000,
            'lpj_uploaded_at' => now(),
        ]);

        $this->actingAs($mpmUser);

        $response = $this->post(route('mpm.lpj.approve', $this->event->id));
        $response->assertRedirect(route('dashboard.mpm'));

        $this->event->refresh();
        $this->assertEquals('approved', $this->event->lpj_status);
        $this->assertNull($this->event->lpj_note);
    }

    /**
     * Test MPM can reject LPJ with revision notes.
     */
    public function test_mpm_can_reject_lpj_with_note(): void
    {
        $mpmUser = User::create([
            'name' => 'MPM User',
            'email' => 'mpm@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mpm',
        ]);

        $this->event->update([
            'status' => 'completed',
            'lpj_file' => 'lpj_reports/fake.pdf',
            'lpj_status' => 'pending',
            'actual_budget' => 4000000,
            'lpj_uploaded_at' => now(),
        ]);

        $this->actingAs($mpmUser);

        $response = $this->post(route('mpm.lpj.reject', $this->event->id), [
            'lpj_note' => 'Tanda tangan sekretaris tidak ada.',
        ]);
        $response->assertRedirect(route('dashboard.mpm'));

        $this->event->refresh();
        $this->assertEquals('rejected', $this->event->lpj_status);
        $this->assertEquals('Tanda tangan sekretaris tidak ada.', $this->event->lpj_note);
    }

    /**
     * Test registration password validation rules.
     */
    public function test_registration_password_validation_rules(): void
    {
        // 1. Password fails if it's too short (less than 8 chars) or simple
        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'email' => 'johndoe@polbeng.ac.id',
            'nim' => '3103221998',
            'phone' => '081234567890',
            'password' => 'pass123',
            'password_confirmation' => 'pass123',
        ]);
        $response->assertSessionHasErrors('password');

        // 2. Password fails if it lacks symbols/mixed case/numbers
        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'email' => 'johndoe@polbeng.ac.id',
            'nim' => '3103221998',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $response->assertSessionHasErrors('password');

        // 3. Password passes when it meets all criteria (8+ characters, mixed case, numbers, and symbols)
        $response = $this->post(route('register'), [
            'name' => 'John Doe',
            'email' => 'johndoe@polbeng.ac.id',
            'nim' => '3103221998',
            'phone' => '081234567890',
            'password' => 'P@ssw0rd123!',
            'password_confirmation' => 'P@ssw0rd123!',
        ]);
        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'johndoe@polbeng.ac.id',
            'nim' => '3103221998',
        ]);
    }
}
