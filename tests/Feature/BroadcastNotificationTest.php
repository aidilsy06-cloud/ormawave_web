<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BroadcastNotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $mpmUser;
    private User $bemAdmin;
    private User $himatiAdmin;
    private User $student;
    private Ormawa $bem;
    private Ormawa $himati;

    protected function setUp(): void
    {
        parent::setUp();

        // Create BEM
        $this->bem = Ormawa::create([
            'name' => 'Badan Eksekutif Mahasiswa (BEM) Polbeng',
            'slug' => 'bem-polbeng',
            'category' => 'BEM',
            'description' => 'BEM Polbeng.',
        ]);

        // Create HIMA TI
        $this->himati = Ormawa::create([
            'name' => 'Himpunan Mahasiswa Teknik Informatika (HIMA TI)',
            'slug' => 'hima-ti',
            'category' => 'Himpunan',
            'description' => 'HIMA TI.',
        ]);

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

        // Create BEM Admin
        $this->bemAdmin = User::create([
            'name' => 'BEM Admin',
            'email' => 'bem@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $this->bem->id,
        ]);

        // Create HIMA TI Admin
        $this->himatiAdmin = User::create([
            'name' => 'HIMA TI Admin',
            'email' => 'himati@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $this->himati->id,
        ]);

        // Create Student
        $this->student = User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'student',
            'nim' => '3103221001',
        ]);
    }

    public function test_super_admin_can_send_broadcast()
    {
        $response = $this->actingAs($this->superAdmin)
            ->get(route('admin.broadcasts.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->superAdmin)
            ->post(route('admin.broadcasts.store'), [
                'title' => 'Pengumuman Akademik Penting',
                'message' => 'Harap isi KRS segera.',
                'category' => 'akademik',
            ]);

        $response->assertRedirect();
        
        // Assert notification created for student
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Pengumuman Akademik Penting',
            'message' => 'Harap isi KRS segera.',
            'type' => 'broadcast',
            'category' => 'akademik',
            'is_read' => false,
        ]);

        // Assert notification created for BEM admin
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->bemAdmin->id,
            'title' => 'Pengumuman Akademik Penting',
            'type' => 'broadcast',
        ]);
    }

    public function test_mpm_can_send_broadcast()
    {
        $response = $this->actingAs($this->mpmUser)
            ->get(route('mpm.broadcasts.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->mpmUser)
            ->post(route('mpm.broadcasts.store'), [
                'title' => 'Audit Laporan Ormawa',
                'message' => 'Diberitahukan kepada seluruh Ormawa untuk menyerahkan LPJ.',
                'category' => 'organisasi',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Audit Laporan Ormawa',
            'type' => 'broadcast',
            'category' => 'organisasi',
        ]);
    }

    public function test_bem_admin_can_send_broadcast()
    {
        $response = $this->actingAs($this->bemAdmin)
            ->get(route('ormawa.broadcasts.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->bemAdmin)
            ->post(route('ormawa.broadcasts.store'), [
                'title' => 'Polbeng Fest 2026',
                'message' => 'Ayo daftarkan tim Anda.',
                'category' => 'perlombaan',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Polbeng Fest 2026',
            'type' => 'broadcast',
            'category' => 'perlombaan',
            'ormawa_id' => $this->bem->id,
        ]);
    }

    public function test_non_bem_admin_can_access_broadcasts_page()
    {
        $response = $this->actingAs($this->himatiAdmin)
            ->get(route('ormawa.broadcasts.index'));
        $response->assertStatus(200);
        $response->assertSee('Kegiatan Organisasi');
    }

    public function test_non_bem_admin_can_send_broadcast_under_organisasi()
    {
        $response = $this->actingAs($this->himatiAdmin)
            ->post(route('ormawa.broadcasts.store'), [
                'title' => 'Workshop Coding HIMA TI',
                'message' => 'Daftar workshop.',
                'category' => 'organisasi',
            ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Workshop Coding HIMA TI',
            'type' => 'broadcast',
            'category' => 'organisasi',
            'ormawa_id' => $this->himati->id,
        ]);
    }

    public function test_non_bem_admin_cannot_send_broadcast_under_other_categories()
    {
        $response = $this->actingAs($this->himatiAdmin)
            ->post(route('ormawa.broadcasts.store'), [
                'title' => 'Pengumuman Akademik HIMA TI',
                'message' => 'Ujian akhir semester.',
                'category' => 'akademik',
            ]);
        $response->assertSessionHasErrors('category');

        $this->assertDatabaseMissing('notifications', [
            'title' => 'Pengumuman Akademik HIMA TI',
        ]);
    }

    public function test_non_bem_admin_only_sees_organisasi_broadcasts_in_history()
    {
        // Setup BEM or Super Admin sending akademik broadcast
        Notification::create([
            'user_id' => $this->student->id,
            'title' => 'Akademik Broadcast',
            'message' => 'This is akademik.',
            'type' => 'broadcast',
            'category' => 'akademik',
            'is_read' => false,
        ]);

        // Setup Himpunan sending organisasi broadcast
        Notification::create([
            'user_id' => $this->student->id,
            'title' => 'Organisasi Broadcast',
            'message' => 'This is organisasi.',
            'type' => 'broadcast',
            'category' => 'organisasi',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->himatiAdmin)
            ->get(route('ormawa.broadcasts.index'));

        $response->assertStatus(200);
        $response->assertSee('Organisasi Broadcast');
        $response->assertDontSee('Akademik Broadcast');
    }

    public function test_non_bem_admin_cannot_delete_other_category_broadcasts()
    {
        // Setup akademik broadcast
        Notification::create([
            'user_id' => $this->student->id,
            'title' => 'Akademik to Delete',
            'message' => 'Delete me.',
            'type' => 'broadcast',
            'category' => 'akademik',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->himatiAdmin)
            ->delete(route('ormawa.broadcasts.destroy'), [
                'title' => 'Akademik to Delete',
                'message' => 'Delete me.',
            ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('notifications', [
            'title' => 'Akademik to Delete',
        ]);
    }

    public function test_non_bem_admin_can_delete_organisasi_broadcasts()
    {
        // Setup organisasi broadcast sent by HIMA TI (himatiAdmin)
        Notification::create([
            'user_id' => $this->student->id,
            'ormawa_id' => $this->himati->id,
            'title' => 'Organisasi to Delete',
            'message' => 'Delete me.',
            'type' => 'broadcast',
            'category' => 'organisasi',
            'is_read' => false,
        ]);

        $response = $this->actingAs($this->himatiAdmin)
            ->delete(route('ormawa.broadcasts.destroy'), [
                'title' => 'Organisasi to Delete',
                'message' => 'Delete me.',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('notifications', [
            'title' => 'Organisasi to Delete',
        ]);
    }

    public function test_non_bem_admin_cannot_delete_other_ormawa_organisasi_broadcast()
    {
        // Setup BEM sending an organisasi broadcast
        Notification::create([
            'user_id' => $this->student->id,
            'ormawa_id' => $this->bem->id,
            'title' => 'Organisasi Broadcast BEM',
            'message' => 'BEM Organisasi Announcement.',
            'type' => 'broadcast',
            'category' => 'organisasi',
            'is_read' => false,
        ]);

        // HIMA TI admin tries to delete it
        $response = $this->actingAs($this->himatiAdmin)
            ->delete(route('ormawa.broadcasts.destroy'), [
                'title' => 'Organisasi Broadcast BEM',
                'message' => 'BEM Organisasi Announcement.',
            ]);

        $response->assertStatus(403);
        $this->assertDatabaseHas('notifications', [
            'title' => 'Organisasi Broadcast BEM',
        ]);
    }

    public function test_student_cannot_send_broadcast()
    {
        $response = $this->actingAs($this->student)
            ->post(route('admin.broadcasts.store'), [
                'title' => 'Spam',
                'message' => 'Spam message.',
                'category' => 'lainnya',
            ]);
        $response->assertStatus(403);
    }

    public function test_student_can_see_and_dismiss_broadcast()
    {
        // Setup broadcast
        $notification = Notification::create([
            'user_id' => $this->student->id,
            'title' => 'Beasiswa Prestasi Polbeng',
            'message' => 'Pendaftaran dibuka.',
            'type' => 'broadcast',
            'category' => 'beasiswa',
            'is_read' => false,
        ]);

        // Access dashboard
        $response = $this->actingAs($this->student)
            ->get(route('dashboard.student'));
        $response->assertStatus(200);
        $response->assertSee('Beasiswa Prestasi Polbeng');
        $response->assertSee('📢 Beasiswa');

        // Dismiss broadcast
        $response = $this->actingAs($this->student)
            ->post(route('student.notifications.read', $notification->id));
        
        $response->assertRedirect();
        
        // Assert is_read updated
        $this->assertTrue($notification->fresh()->is_read);

        // Access dashboard again, should not see the broadcast alert card
        $response = $this->actingAs($this->student)
            ->get(route('dashboard.student'));
        $response->assertDontSee('Beasiswa Prestasi Polbeng');
    }

    public function test_admin_can_delete_broadcast()
    {
        // Send broadcast
        $this->actingAs($this->superAdmin)
            ->post(route('admin.broadcasts.store'), [
                'title' => 'Broadcast to Delete',
                'message' => 'This message will be deleted.',
                'category' => 'lainnya',
            ]);

        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->student->id,
            'title' => 'Broadcast to Delete',
        ]);

        // Delete broadcast
        $response = $this->actingAs($this->superAdmin)
            ->delete(route('admin.broadcasts.destroy'), [
                'title' => 'Broadcast to Delete',
                'message' => 'This message will be deleted.',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseMissing('notifications', [
            'title' => 'Broadcast to Delete',
        ]);
    }
}
