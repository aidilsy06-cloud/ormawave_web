<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Vote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EVotingTest extends TestCase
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
     * Test Ormawa Admin can manage elections (CRUD).
     */
    public function test_ormawa_admin_can_manage_elections()
    {
        // 1. Access elections index
        $response = $this->actingAs($this->ormawaAdmin)
            ->get(route('ormawa.elections.index'));
        $response->assertStatus(200);

        // 2. Create election
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.elections.store'), [
                'title' => 'Pemilihan Ketua HIMA TI 2026',
                'description' => 'Memilih ketua HIMA TI periode 2026/2027.',
                'start_date' => now()->addHour()->format('Y-m-d\TH:i'),
                'end_date' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'status' => 'upcoming',
            ]);

        $response->assertRedirect(route('ormawa.elections.index'));
        $this->assertDatabaseHas('elections', [
            'title' => 'Pemilihan Ketua HIMA TI 2026',
            'status' => 'upcoming',
        ]);

        $election = Election::first();

        // 3. Update election
        $response = $this->actingAs($this->ormawaAdmin)
            ->put(route('ormawa.elections.update', $election->id), [
                'title' => 'Pemilihan Ketua HIMA TI 2026 - Updated',
                'description' => 'Updated description.',
                'start_date' => now()->subHour()->format('Y-m-d\TH:i'),
                'end_date' => now()->addDays(2)->format('Y-m-d\TH:i'),
                'status' => 'active',
            ]);

        $response->assertRedirect(route('ormawa.elections.index'));
        $election->refresh();
        $this->assertEquals('Pemilihan Ketua HIMA TI 2026 - Updated', $election->title);
        $this->assertEquals('active', $election->status);

        // 4. Delete election
        $response = $this->actingAs($this->ormawaAdmin)
            ->delete(route('ormawa.elections.destroy', $election->id));

        $response->assertRedirect(route('ormawa.elections.index'));
        $this->assertDatabaseMissing('elections', [
            'id' => $election->id,
        ]);
    }

    /**
     * Test Ormawa Admin can manage candidates (CRUD).
     */
    public function test_ormawa_admin_can_manage_candidates()
    {
        $election = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu Ketua HIMA TI',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
            'status' => 'active',
        ]);

        // 1. Get candidates page
        $response = $this->actingAs($this->ormawaAdmin)
            ->get(route('ormawa.elections.candidates', $election->id));
        $response->assertStatus(200);

        // 2. Add Candidate
        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.elections.candidates.store', $election->id), [
                'name' => 'Calon Ketua Satu',
                'nim' => '3103211005',
                'vision' => 'Visi Calon Satu',
                'mission' => 'Misi Calon Satu',
                'program_work' => 'Proker Calon Satu',
            ]);

        $response->assertRedirect(route('ormawa.elections.candidates', $election->id));
        $this->assertDatabaseHas('candidates', [
            'election_id' => $election->id,
            'name' => 'Calon Ketua Satu',
        ]);

        $candidate = Candidate::first();

        // 3. Update Candidate
        $response = $this->actingAs($this->ormawaAdmin)
            ->put(route('ormawa.elections.candidates.update', ['election' => $election->id, 'candidate' => $candidate->id]), [
                'name' => 'Calon Ketua Satu - Updated',
                'nim' => '3103211005',
                'vision' => 'Visi Baru',
                'mission' => 'Misi Baru',
                'program_work' => 'Proker Baru',
            ]);

        $response->assertRedirect(route('ormawa.elections.candidates', $election->id));
        $candidate->refresh();
        $this->assertEquals('Calon Ketua Satu - Updated', $candidate->name);
        $this->assertEquals('Visi Baru', $candidate->vision);

        // 4. Delete Candidate
        $response = $this->actingAs($this->ormawaAdmin)
            ->delete(route('ormawa.elections.candidates.destroy', ['election' => $election->id, 'candidate' => $candidate->id]));

        $response->assertRedirect(route('ormawa.elections.candidates', $election->id));
        $this->assertDatabaseMissing('candidates', [
            'id' => $candidate->id,
        ]);
    }

    /**
     * Test student can view list of elections.
     */
    public function test_student_can_view_elections_list()
    {
        $election = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu Mahasiswa TI',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->student)
            ->get(route('student.elections'));

        $response->assertStatus(200);
        $response->assertSee('Pemilu Mahasiswa TI');
    }

    /**
     * Test student can cast a vote in an active election.
     */
    public function test_student_can_vote_in_active_election()
    {
        $election = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu HIMA TI',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
            'status' => 'active',
        ]);

        $candidate = Candidate::create([
            'election_id' => $election->id,
            'name' => 'Andi',
            'nim' => '3103211010',
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.elections.vote', $election->id), [
                'candidate_id' => $candidate->id,
            ]);

        $response->assertRedirect(route('student.elections.show', $election->id));
        
        $this->assertDatabaseHas('votes', [
            'election_id' => $election->id,
            'candidate_id' => $candidate->id,
            'user_id' => $this->student->id,
        ]);
    }

    /**
     * Test student cannot vote twice.
     */
    public function test_student_cannot_vote_twice()
    {
        $election = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu HIMA TI',
            'start_date' => now()->subHour(),
            'end_date' => now()->addHour(),
            'status' => 'active',
        ]);

        $candidate1 = Candidate::create([
            'election_id' => $election->id,
            'name' => 'Andi',
            'nim' => '3103211010',
        ]);

        $candidate2 = Candidate::create([
            'election_id' => $election->id,
            'name' => 'Beni',
            'nim' => '3103211011',
        ]);

        // Cast first vote
        Vote::create([
            'election_id' => $election->id,
            'candidate_id' => $candidate1->id,
            'user_id' => $this->student->id,
        ]);

        // Attempt second vote
        $response = $this->actingAs($this->student)
            ->post(route('student.elections.vote', $election->id), [
                'candidate_id' => $candidate2->id,
            ]);

        $response->assertSessionHas('error');
        
        // Assert only 1 vote exists for this user in this election
        $this->assertEquals(1, Vote::where('election_id', $election->id)->where('user_id', $this->student->id)->count());
    }

    /**
     * Test student cannot vote in upcoming or completed elections.
     */
    public function test_student_cannot_vote_in_inactive_election()
    {
        // 1. Upcoming election
        $upcomingElection = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu Mendatang',
            'start_date' => now()->addHour(),
            'end_date' => now()->addDays(2),
            'status' => 'upcoming',
        ]);

        $candidate1 = Candidate::create([
            'election_id' => $upcomingElection->id,
            'name' => 'Andi',
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.elections.vote', $upcomingElection->id), [
                'candidate_id' => $candidate1->id,
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('votes', ['election_id' => $upcomingElection->id]);

        // 2. Completed election
        $completedElection = Election::create([
            'ormawa_id' => $this->ormawa->id,
            'title' => 'Pemilu Selesai',
            'start_date' => now()->subDays(2),
            'end_date' => now()->subHour(),
            'status' => 'completed',
        ]);

        $candidate2 = Candidate::create([
            'election_id' => $completedElection->id,
            'name' => 'Beni',
        ]);

        $response = $this->actingAs($this->student)
            ->post(route('student.elections.vote', $completedElection->id), [
                'candidate_id' => $candidate2->id,
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('votes', ['election_id' => $completedElection->id]);
    }
}
