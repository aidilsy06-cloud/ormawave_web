<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ormawa;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FinanceTransparencyTest extends TestCase
{
    use RefreshDatabase;

    private User $ormawaAdmin;
    private User $student;
    private Ormawa $ormawa;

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
    }

    /**
     * Test Ormawa Admin can manage cash flow transactions.
     */
    public function test_ormawa_admin_can_manage_transactions()
    {
        // 1. View finance index page
        $response = $this->actingAs($this->ormawaAdmin)
            ->get(route('ormawa.finance.index'));
        $response->assertStatus(200);

        // 2. Store a transaction with receipt
        $receipt = UploadedFile::fake()->create('kuitansi.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->ormawaAdmin)
            ->post(route('ormawa.finance.store'), [
                'type' => 'debit',
                'amount' => 5000000,
                'description' => 'Dana Hibah Kampus',
                'transaction_date' => '2026-06-18',
                'receipt' => $receipt,
            ]);

        $response->assertRedirect(route('ormawa.finance.index'));
        $this->assertDatabaseHas('transactions', [
            'ormawa_id' => $this->ormawa->id,
            'type' => 'debit',
            'amount' => 5000000,
            'description' => 'Dana Hibah Kampus',
        ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction->receipt);
        Storage::disk('public')->assertExists($transaction->receipt);

        // 3. Update transaction details
        $newReceipt = UploadedFile::fake()->create('kuitansi_baru.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->ormawaAdmin)
            ->put(route('ormawa.finance.update', $transaction->id), [
                'type' => 'credit',
                'amount' => 1500000,
                'description' => 'Pembelian Alat Tulis HIMA',
                'transaction_date' => '2026-06-19',
                'receipt' => $newReceipt,
            ]);

        $response->assertRedirect(route('ormawa.finance.index'));
        
        $transaction->refresh();
        $this->assertEquals('credit', $transaction->type);
        $this->assertEquals(1500000, $transaction->amount);
        $this->assertEquals('Pembelian Alat Tulis HIMA', $transaction->description);
        Storage::disk('public')->assertExists($transaction->receipt);

        // 4. Delete transaction
        $receiptPath = $transaction->receipt;
        $response = $this->actingAs($this->ormawaAdmin)
            ->delete(route('ormawa.finance.destroy', $transaction->id));

        $response->assertRedirect(route('ormawa.finance.index'));
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
        Storage::disk('public')->assertMissing($receiptPath);
    }

    /**
     * Test public user / student can view financial transparency tab.
     */
    public function test_public_and_student_can_view_financial_transparency()
    {
        // Add some transactions
        $this->ormawa->transactions()->create([
            'type' => 'debit',
            'amount' => 10000000,
            'description' => 'Sponsorship Perusahaan',
            'transaction_date' => '2026-06-10',
        ]);

        $this->ormawa->transactions()->create([
            'type' => 'credit',
            'amount' => 3000000,
            'description' => 'Sewa Gedung Kegiatan',
            'transaction_date' => '2026-06-12',
        ]);

        // Student views Ormawa profile tab=finance
        $response = $this->actingAs($this->student)
            ->get(route('ormawa.show', ['slug' => $this->ormawa->slug, 'tab' => 'finance']));

        $response->assertStatus(200);
        $response->assertSee('Sponsorship Perusahaan');
        $response->assertSee('Sewa Gedung Kegiatan');
        $response->assertSee('Rp. 10.000.000');
        $response->assertSee('Rp. 3.000.000');
        $response->assertSee('Rp. 7.000.000'); // current balance

        // Guest (not logged in) views Ormawa profile tab=finance
        $response = $this->get(route('ormawa.show', ['slug' => $this->ormawa->slug, 'tab' => 'finance']));
        $response->assertStatus(200);
        $response->assertSee('Sponsorship Perusahaan');
    }

    /**
     * Test admin from another Ormawa cannot manipulate this Ormawa's transactions.
     */
    public function test_cross_ormawa_admin_cannot_manipulate_transactions()
    {
        // Create another Ormawa and its Admin
        $otherOrmawa = Ormawa::create([
            'name' => 'UKM Seni & Budaya',
            'slug' => 'ukm-seni',
            'category' => 'UKM',
            'description' => 'UKM Seni.',
        ]);

        $otherAdmin = User::create([
            'name' => 'Admin Seni',
            'email' => 'seni@polbeng.ac.id',
            'password' => bcrypt('password'),
            'role' => 'ormawa_admin',
            'ormawa_id' => $otherOrmawa->id,
        ]);

        // Create transaction in HIMA TI
        $transaction = $this->ormawa->transactions()->create([
            'type' => 'debit',
            'amount' => 2000000,
            'description' => 'Uang Kas HIMA TI',
            'transaction_date' => '2026-06-10',
        ]);

        // Attempt update from UKM Seni Admin
        $response = $this->actingAs($otherAdmin)
            ->put(route('ormawa.finance.update', $transaction->id), [
                'type' => 'credit',
                'amount' => 500000,
                'description' => 'Hacked Transaction',
                'transaction_date' => '2026-06-10',
            ]);

        $response->assertStatus(403);
        $transaction->refresh();
        $this->assertEquals(2000000, $transaction->amount); // unchanged

        // Attempt delete from UKM Seni Admin
        $response = $this->actingAs($otherAdmin)
            ->delete(route('ormawa.finance.destroy', $transaction->id));

        $response->assertStatus(403);
        $this->assertDatabaseHas('transactions', ['id' => $transaction->id]); // not deleted
    }
}
