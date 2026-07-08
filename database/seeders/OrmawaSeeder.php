<?php

namespace Database\Seeders;

use App\Models\Ormawa;
use App\Models\OrmawaMember;
use App\Models\Event;
use App\Models\Documentation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrmawaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Super Admin
        User::create([
            'name' => 'Super Admin Polbeng',
            'email' => 'admin@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '087898578691',
        ]);

        // 2. Create Student
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'student@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'student',
            'nim' => '3103221001',
            'phone' => '087898578691',
        ]);

        // 3. Create MPM Auditor (For LPJ reviewing)
        User::create([
            'name' => 'MPM Polbeng',
            'email' => 'mpm@polbeng.ac.id',
            'password' => Hash::make('password'),
            'role' => 'mpm',
            'phone' => '087898578691',
        ]);

        // 4. Define All Ormawas
        $ormawasData = [
            [
                'name' => 'Badan Eksekutif Mahasiswa (BEM) Polbeng',
                'slug' => 'bem-polbeng',
                'category' => 'BEM',
                'description' => 'Lembaga eksekutif mahasiswa tertinggi di tingkat Politeknik Negeri Bengkalis yang berfungsi sebagai wadah aspirasi dan perjuangan mahasiswa.',
                'logo' => 'https://images.unsplash.com/photo-1521791136064-7986c295944b?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan BEM Polbeng yang Sinergis, Aspiratif, dan Kontributif dalam menghadirkan kemanfaatan bagi mahasiswa dan masyarakat.',
                'mission' => "1. Membangun internal kabinet yang solid dan berintegritas.\n2. Mengoptimalkan advokasi pelayanan mahasiswa secara cepat dan responsif.\n3. Meningkatkan kolaborasi aktif dengan seluruh organisasi mahasiswa di lingkungan Polbeng.\n4. Menginisiasi gerakan sosial kemasyarakatan yang nyata.",
                'instagram' => 'bem_polbeng',
                'facebook' => 'BEM Politeknik Negeri Bengkalis',
                'website' => 'https://bem.polbeng.ac.id',
                'admin_email' => 'bem@polbeng.ac.id',
                'admin_name' => 'Ahmad Fauzi',
                'bph' => [
                    ['name' => 'Ahmad Fauzi', 'position' => 'Ketua Umum BEM', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Rina Amalia', 'position' => 'Wakil Ketua Umum BEM', 'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Siti Nurhaliza', 'position' => 'Sekretaris Jenderal', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Dedy Kurniawan', 'position' => 'Bendahara Umum', 'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&auto=format&fit=crop&q=80'],
                ],
                'members' => [
                    ['name' => 'Agus Priyono', 'position' => 'Menteri Dalam Negeri'],
                    ['name' => 'Lestari Wulandari', 'position' => 'Menteri Luar Negeri'],
                ],
                'events' => [
                    [
                        'title' => 'Polbeng Fest 2026',
                        'description' => 'Festival tahunan terbesar mahasiswa Politeknik Negeri Bengkalis yang menyajikan kompetisi seni, olahraga, kewirausahaan, serta seminar nasional.',
                        'location' => 'Gedung Serbaguna Polbeng',
                        'start_date' => now()->addDays(15)->setTime(7, 30),
                        'end_date' => now()->addDays(17)->setTime(17, 0),
                        'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&auto=format&fit=crop&q=80',
                        'status' => 'upcoming',
                    ],
                    [
                        'title' => 'Latihan Kepemimpinan Mahasiswa Tingkat Menengah (LKMTM)',
                        'description' => 'Program pelatihan kepemimpinan kepengurusan organisasi mahasiswa tingkat menengah untuk menumbuhkan jiwa kepemimpinan yang progresif dan berkarakter.',
                        'location' => 'Aula Pembelajaran Polbeng',
                        'start_date' => now()->subDays(10)->setTime(8, 0),
                        'end_date' => now()->subDays(8)->setTime(16, 0),
                        'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&auto=format&fit=crop&q=80',
                        'status' => 'completed',
                    ]
                ],
                'photos' => [
                    ['title' => 'Pembukaan LKMTM 2026', 'description' => 'Foto bersama para peserta dan pemateri LKMTM 2026.', 'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&auto=format&fit=crop&q=80'],
                    ['title' => 'Rapat Koordinasi BEM', 'description' => 'Rapat koordinasi menteri kabinet sinergi bem polbeng.', 'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&auto=format&fit=crop&q=80'],
                ]
            ],
            [
                'name' => 'Himpunan Mahasiswa Teknik Informatika (HIMA TI) Polbeng',
                'slug' => 'hima-ti-polbeng',
                'category' => 'Himpunan',
                'description' => 'Organisasi mahasiswa jurusan Teknik Informatika di Politeknik Negeri Bengkalis yang fokus pada pengembangan potensi akademis, kreatif, dan teknologi informasi mahasiswa.',
                'logo' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan HIMA TI Polbeng sebagai pusat kolaborasi teknologi mahasiswa yang unggul, inovatif, dan berintegritas.',
                'mission' => "1. Menyelenggarakan kegiatan peningkatan kapasitas skill coding dan teknologi.\n2. Membangun forum sharing alumni dan profesional industri.\n3. Mewadahi kompetisi pemrograman tingkat lokal dan nasional.\n4. Meningkatkan keakraban antar mahasiswa rumpun Informatika.",
                'instagram' => 'himati_polbeng',
                'facebook' => 'HIMA TI Politeknik Negeri Bengkalis',
                'website' => 'https://ti.polbeng.ac.id/himati',
                'admin_email' => 'himati@polbeng.ac.id',
                'admin_name' => 'Muhammad Rifqi',
                'bph' => [
                    ['name' => 'Muhammad Rifqi', 'position' => 'Ketua HIMA TI', 'avatar' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Dina Ameliana', 'position' => 'Wakil Ketua HIMA TI', 'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Putri Ayu', 'position' => 'Sekretaris', 'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=150&auto=format&fit=crop&q=80'],
                    ['name' => 'Rian Hidayat', 'position' => 'Bendahara', 'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=150&auto=format&fit=crop&q=80'],
                ],
                'members' => [
                    ['name' => 'Taufik Hidayat', 'position' => 'Kepala Divisi Pemrograman'],
                ],
                'events' => [
                    [
                        'title' => 'Web Development Workshop with TailwindCSS v4',
                        'description' => 'Workshop intensif kupas tuntas fitur terbaru Tailwind CSS v4 untuk membangun website responsif dan interaktif tingkat lanjut.',
                        'location' => 'Aula Jurusan Teknik Informatika',
                        'start_date' => now()->subDays(5)->setTime(9, 0),
                        'end_date' => now()->subDays(5)->setTime(15, 0),
                        'image' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?w=800&auto=format&fit=crop&q=80',
                        'status' => 'completed',
                    ]
                ],
                'photos' => [
                    ['title' => 'Sesi Coding Workshop', 'description' => 'Suasana peserta workshop fokus mengoding program web.', 'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800&auto=format&fit=crop&q=80'],
                ]
            ],
            [
                'name' => 'UKM Olahraga Polbeng',
                'slug' => 'ukm-olahraga-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa di bidang keolahragaan yang mewadahi minat bakat cabang olahraga Futsal, Voli, Basket, Bulutangkis, dan Tenis Meja.',
                'logo' => 'https://images.unsplash.com/photo-1517649763962-0c623066013b?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Melahirkan atlet-atlet mahasiswa Polbeng yang berprestasi, sehat jasmani, dan menjunjung tinggi sportivitas.',
                'mission' => "1. Menyelenggarakan latihan rutin masing-masing cabang olahraga.\n2. Berpartisipasi aktif dalam turnamen antar kampus (PORSENI dll).\n3. Mengadakan turnamen olahraga internal Polbeng.\n4. Menjaga solidaritas antar anggota melalui olahraga.",
                'instagram' => 'ukmolahraga_polbeng',
                'facebook' => 'UKM Olahraga Polbeng',
                'website' => null,
                'admin_email' => 'olahraga@polbeng.ac.id',
                'admin_name' => 'Faisal Tanjung',
                'bph' => [
                    ['name' => 'Faisal Tanjung', 'position' => 'Ketua UKM', 'avatar' => 'https://images.unsplash.com/photo-1500048993953-d23a436266cf?w=150&auto=format&fit=crop&q=80'],
                ],
                'members' => [
                    ['name' => 'Ronaldo Saputra', 'position' => 'Kordinator Futsal'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM Kesenian & Budaya Polbeng',
                'slug' => 'ukm-kesenian-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa wadah pemersatu kreativitas seni musik, tari tradisional, seni rupa, teater, dan pelestarian budaya Melayu di lingkungan kampus.',
                'logo' => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Menjadi pelopor pelestarian seni budaya daerah dan sarana kreativitas mahasiswa yang inspiratif.',
                'mission' => "1. Melestarikan tarian melayu dan kesenian lokal Riau.\n2. Membina band mahasiswa untuk penampilan kampus.\n3. Menggelar pertunjukan seni tahunan.",
                'instagram' => 'ukmkesenian_polbeng',
                'facebook' => 'UKM Kesenian Polbeng',
                'website' => null,
                'admin_email' => 'kesenian@polbeng.ac.id',
                'admin_name' => 'Angga Saputra',
                'bph' => [
                    ['name' => 'Angga Saputra', 'position' => 'Ketua UKM Kesenian', 'avatar' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=150&auto=format&fit=crop&q=80'],
                ],
                'members' => [
                    ['name' => 'Bayu Samudra', 'position' => 'Divisi Musik'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM EC.COM Polbeng',
                'slug' => 'ukm-ec-com',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa EC.COM (English Conversation Community) Politeknik Negeri Bengkalis yang berfokus pada pengembangan kemampuan berbicara dan berkomunikasi menggunakan bahasa Inggris bagi mahasiswa Polbeng.',
                'logo' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan mahasiswa Polbeng yang aktif, kompeten, dan percaya diri dalam berbahasa Inggris di era global.',
                'mission' => "1. Menyelenggarakan kegiatan English Club rutin.\n2. Mengadakan kelas pelatihan speaking, writing, dan TOEFL.\n3. Berpartisipasi dalam ajang kompetisi bahasa Inggris tingkat nasional.",
                'instagram' => 'eccompolbeng_official',
                'facebook' => 'EC.COM Polbeng',
                'website' => null,
                'admin_email' => 'eccom@polbeng.ac.id',
                'admin_name' => 'Fajar Alfarizi',
                'bph' => [
                    ['name' => 'Fajar Alfarizi', 'position' => 'Ketua UKM EC.COM', 'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&auto=format&fit=crop&q=80'],
                ],
                'members' => [
                    ['name' => 'Rizky Ramadhan', 'position' => 'Divisi Speaking'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Majelis Permusyawaratan Mahasiswa (MPM) Polbeng',
                'slug' => 'mpm-polbeng',
                'category' => 'BEM',
                'description' => 'Lembaga legislatif mahasiswa tertinggi di tingkat Politeknik Negeri Bengkalis yang bertugas mengawasi jalannya roda organisasi eksekutif mahasiswa.',
                'logo' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan MPM Polbeng sebagai lembaga legislatif yang kredibel, aspiratif, dan berintegritas.',
                'mission' => "1. Menjalankan fungsi pengawasan secara independen.\n2. Menyerap aspirasi mahasiswa secara aktif.\n3. Mengembangkan produk hukum organisasi yang relevan.",
                'instagram' => 'mpm_polbeng',
                'facebook' => 'MPM Politeknik Negeri Bengkalis',
                'website' => null,
                'admin_email' => 'mpm_admin@polbeng.ac.id',
                'admin_name' => 'Aditya Wijaya',
                'bph' => [
                    ['name' => 'Aditya Wijaya', 'position' => 'Ketua Umum MPM', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Rian Hidayat', 'position' => 'Anggota Komisi I'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Teknik Sipil (HIMA TS) Polbeng',
                'slug' => 'hima-ts-polbeng',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Jurusan Teknik Sipil Politeknik Negeri Bengkalis sebagai wadah pengembangan keilmuan konstruksi dan infrastruktur.',
                'logo' => 'https://images.unsplash.com/photo-1590069261209-f8e9b8642343?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan HIMA TS Polbeng yang aktif, kompeten, dan berkontribusi nyata dalam pembangunan bangsa.',
                'mission' => "1. Meningkatkan kompetensi teknik sipil praktis.\n2. Menyelenggarakan kuliah umum bidang konstruksi.\n3. Membangun keakraban seluruh sivitas akademik Teknik Sipil.",
                'instagram' => 'himats_polbeng',
                'facebook' => 'HIMA TS Polbeng',
                'website' => null,
                'admin_email' => 'ts@polbeng.ac.id',
                'admin_name' => 'Dedy Saputra',
                'bph' => [
                    ['name' => 'Dedy Saputra', 'position' => 'Ketua HIMA TS', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Faisal Reza', 'position' => 'Divisi Humas'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Administrasi Niaga (HIMA AN) Polbeng',
                'slug' => 'hima-an-polbeng',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Jurusan Administrasi Niaga Politeknik Negeri Bengkalis yang mendidik jiwa kewirausahaan, administrasi bisnis, dan kepemimpinan.',
                'logo' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Menjadi himpunan mahasiswa administrasi bisnis yang kreatif, berdaya saing global, dan mandiri.',
                'mission' => "1. Menumbuhkan jiwa enterpreneurship mahasiswa.\n2. Mengadakan simulasi bisnis dan kompetisi debat niaga.\n3. Menjalin kerja sama dengan instansi luar.",
                'instagram' => 'himaan_polbeng',
                'facebook' => 'HIMA AN Polbeng',
                'website' => null,
                'admin_email' => 'an@polbeng.ac.id',
                'admin_name' => 'Indra Wijaya',
                'bph' => [
                    ['name' => 'Indra Wijaya', 'position' => 'Ketua HIMA AN', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Rizky Fadillah', 'position' => 'Divisi Bisnis'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Teknik Mesin (HIMA TM) Polbeng',
                'slug' => 'hima-tm-polbeng',
                'category' => 'Himpunan',
                'description' => 'Organisasi mahasiswa rumpun Teknik Mesin Politeknik Negeri Bengkalis yang berfokus pada solidaritas mekanik dan pengembangan ilmu otomotif manufaktur.',
                'logo' => 'https://images.unsplash.com/photo-1537462715879-360eeb61a0bc?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Membangun Himpunan Teknik Mesin yang bersatu padu, tangguh, dan unggul di bidang manufaktur.',
                'mission' => "1. Menjaga solidaritas tanpa batas mahasiswa Mesin.\n2. Melaksanakan praktikum mandiri bidang mesin konversi energi.\n3. Berpartisipasi dalam kontes mobil hemat energi.",
                'instagram' => 'himatm_polbeng',
                'facebook' => 'HIMA Mesin Polbeng',
                'website' => null,
                'admin_email' => 'mesin@polbeng.ac.id',
                'admin_name' => 'Garry Pratama',
                'bph' => [
                    ['name' => 'Garry Pratama', 'position' => 'Ketua HIMA Mesin', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Andi Wijaya', 'position' => 'Divisi Bengkel'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Language Department Association (LDA) Polbeng',
                'slug' => 'lda-polbeng',
                'category' => 'Himpunan',
                'description' => 'Asosiasi mahasiswa Bahasa Politeknik Negeri Bengkalis untuk pengembangan studi bahasa asing, sastra, dan pariwisata.',
                'logo' => 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan LDA Polbeng sebagai wadah diplomasi bahasa dan budaya yang kreatif.',
                'mission' => "1. Membudayakan penggunaan bahasa asing di lingkungan kampus.\n2. Mengadakan ajang kompetisi drama dan pidato multibahasa.\n3. Memfasilitasi studi pariwisata daerah.",
                'instagram' => 'lda_polbeng',
                'facebook' => 'LDA Polbeng',
                'website' => null,
                'admin_email' => 'lda@polbeng.ac.id',
                'admin_name' => 'Sarah Amanda',
                'bph' => [
                    ['name' => 'Sarah Amanda', 'position' => 'Ketua LDA', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Hana Salsabila', 'position' => 'Divisi Budaya'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Teknik Elektro (HIMA TE) Polbeng',
                'slug' => 'hima-te-polbeng',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Teknik Elektro Politeknik Negeri Bengkalis sebagai wadah kreativitas elektronika, robotika, dan instalasi listrik.',
                'logo' => 'https://images.unsplash.com/photo-1517055729445-fa7d27394b48?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan HIMA TE yang inovatif, berdaya cipta tinggi, dan kontributif di bidang kelistrikan.',
                'mission' => "1. Mengembangkan laboratorium riset robotika mahasiswa.\n2. Mengadakan pengabdian masyarakat pasang listrik gratis.\n3. Menyelenggarakan turnamen mini kincir angin.",
                'instagram' => 'himate_polbeng',
                'facebook' => 'HIMA TE Polbeng',
                'website' => null,
                'admin_email' => 'elektro@polbeng.ac.id',
                'admin_name' => 'Rian Fauzi',
                'bph' => [
                    ['name' => 'Rian Fauzi', 'position' => 'Ketua HIMA TE', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Joni Iskandar', 'position' => 'Divisi Robotik'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Teknik Perkapalan (HIMA Kapal) Polbeng',
                'slug' => 'hima-kapal-polbeng',
                'category' => 'Himpunan',
                'description' => 'Organisasi mahasiswa Teknik Perkapalan Politeknik Negeri Bengkalis yang berfokus pada rancang bangun kapal dan kemaritiman nusantara.',
                'logo' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan HIMA Kapal Polbeng sebagai pusat inovasi maritim mahasiswa tingkat vokasi.',
                'mission' => "1. Mengadakan workshop software perkapalan CAD/Maxsurf.\n2. Berpartisipasi dalam kontes kapal cepat tak berawak nasional.\n3. Mempererat tali persaudaraan antar mahasiswa perkapalan.",
                'instagram' => 'himakapal_polbeng',
                'facebook' => 'HIMA Kapal Polbeng',
                'website' => null,
                'admin_email' => 'kapal@polbeng.ac.id',
                'admin_name' => 'Taufik Akbar',
                'bph' => [
                    ['name' => 'Taufik Akbar', 'position' => 'Ketua HIMA Kapal', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Andika Wijaya', 'position' => 'Divisi Desain Lambung'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM Pramuka Polbeng',
                'slug' => 'ukm-pramuka-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Pramuka Gugus Depan Bengkalis yang melatih kedisiplinan, kepemimpinan, kepanduan, dan pengabdian masyarakat.',
                'logo' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan pramuka perguruan tinggi yang berkarakter, mandiri, dan berjiwa pancasila.',
                'mission' => "1. Menyelenggarakan latihan kepanduan berkala.\n2. Berkontribusi aktif dalam kegiatan sosial kemasyarakatan.\n3. Mengikuti perkemahan bakti tingkat daerah dan nasional.",
                'instagram' => 'pramuka_polbeng',
                'facebook' => 'UKM Pramuka Polbeng',
                'website' => null,
                'admin_email' => 'pramuka@polbeng.ac.id',
                'admin_name' => 'Joni Iskandar',
                'bph' => [
                    ['name' => 'Joni Iskandar', 'position' => 'Ketua UKM Pramuka', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Ahmad Fauzi', 'position' => 'Anggota Divisi Humas'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM Radio Polbeng',
                'slug' => 'ukm-radio-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa bidang penyiaran radio kampus, podcaster, dan komunikasi penyiaran kreatif.',
                'logo' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Menjadi media penyiaran suara mahasiswa Polbeng yang edukatif, informatif, dan menghibur.',
                'mission' => "1. Mengudara secara rutin di stasiun radio kampus.\n2. Melatih skill public speaking, broadcasting, dan voice over.\n3. Mengembangkan program podcast kreatif mahasiswa.",
                'instagram' => 'radio_polbeng',
                'facebook' => 'UKM Radio Polbeng',
                'website' => null,
                'admin_email' => 'radio@polbeng.ac.id',
                'admin_name' => 'Rina Amalia',
                'bph' => [
                    ['name' => 'Rina Amalia', 'position' => 'Ketua UKM Radio', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Rian Hidayat', 'position' => 'Divisi Program Acara'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Himpunan Mahasiswa Taruna Kemaritiman Polbeng',
                'slug' => 'himatar-polbeng',
                'category' => 'Himpunan',
                'description' => 'Himpunan Mahasiswa Jurusan Kemaritiman yang membina kedisiplinan semi-militer, ilmu pelayaran, ketatalaksanaan pelabuhan, dan logistik laut.',
                'logo' => 'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan taruna kemaritiman Polbeng yang disiplin tinggi, loyal, dan berwawasan pelayaran global.',
                'mission' => "1. Melaksanakan bina mental dan kedisiplinan ketarunaan.\n2. Menyelenggarakan simulasi navigasi pelayaran.\n3. Memelihara kebersihan pelabuhan latihan.",
                'instagram' => 'himatar_polbeng',
                'facebook' => 'Taruna Kemaritiman Polbeng',
                'website' => null,
                'admin_email' => 'maritim@polbeng.ac.id',
                'admin_name' => 'Bayu Samudra',
                'bph' => [
                    ['name' => 'Bayu Samudra', 'position' => 'Ketua HIMA Taruna', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Faisal Tanjung', 'position' => 'Divisi Kedisiplinan'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM Mapala Polbeng',
                'slug' => 'ukm-mapala-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Pencinta Alam Politeknik Negeri Bengkalis yang berfokus pada pelestarian alam, arung jeram, susur gua, panjat tebing, dan pendakian.',
                'logo' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan Mapala Polbeng sebagai organisasi pelopor pelestarian lingkungan dan petualangan alam yang beretika.',
                'mission' => "1. Menyelenggarakan ekspedisi alam rutin.\n2. Melakukan kampanye reboisasi dan tanggap darurat bencana.\n3. Melatih keterampilan navigasi darat dan pertahanan hidup.",
                'instagram' => 'mapala_polbeng',
                'facebook' => 'Mapala Polbeng',
                'website' => null,
                'admin_email' => 'mapala@polbeng.ac.id',
                'admin_name' => 'Rian Hidayat',
                'bph' => [
                    ['name' => 'Rian Hidayat', 'position' => 'Ketua UKM Mapala', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Agus Priyono', 'position' => 'Divisi Panjat Tebing'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM AGP Polbeng',
                'slug' => 'ukm-agp-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Assosiasi Game Polbeng, mewadahi minat bakat mahasiswa di bidang e-sports, game development, dan teknologi hiburan digital.',
                'logo' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Menjadikan UKM AGP sebagai wadah e-sports mahasiswa yang berprestasi di tingkat nasional.',
                'mission' => "1. Menyelenggarakan latihan dan turnamen e-sports internal kampus.\n2. Mengadakan kelas game development dasar.\n3. Mengirim perwakilan tim e-sports dalam turnamen regional.",
                'instagram' => 'agp_polbeng',
                'facebook' => 'Assosiasi Game Polbeng',
                'website' => null,
                'admin_email' => 'agp@polbeng.ac.id',
                'admin_name' => 'Dedy Kurniawan',
                'bph' => [
                    ['name' => 'Dedy Kurniawan', 'position' => 'Ketua UKM AGP', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Eka Saputra', 'position' => 'Kordinator Divisi PUBG'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM UKMI Polbeng',
                'slug' => 'ukm-ukmi-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Islam Al-Ishlah Politeknik Negeri Bengkalis, berfokus pada dakwah kampus, kerohanian Islam, kajian keagamaan, dan pembinaan karakter muslim.',
                'logo' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan dakwah Islam yang rahmatan lil alamin and membina karakter mahasiswa muslim Polbeng yang religius.',
                'mission' => "1. Mengadakan kajian keislaman rutin mingguan.\n2. Menyelenggarakan peringatan hari besar Islam tingkat kampus.\n3. Mengelola rumah ibadah masjid/mushola kampus.",
                'instagram' => 'ukmi_polbeng',
                'facebook' => 'UKMI Al-Ishlah Polbeng',
                'website' => null,
                'admin_email' => 'ukmi@polbeng.ac.id',
                'admin_name' => 'Muhammad Rifqi',
                'bph' => [
                    ['name' => 'Muhammad Rifqi', 'position' => 'Ketua UKMI', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Siti Nurhaliza', 'position' => 'Divisi Syiar'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM KSR PMI Polbeng',
                'slug' => 'ukm-ksr-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Korps Sukarela Palang Merah Indonesia Unit Polbeng, melatih kesiapsiagaan bencana, pertolongan pertama, donor darah, dan kemanusiaan.',
                'logo' => 'https://images.unsplash.com/photo-1584515901387-a7a1a79d50f6?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan sukarelawan perguruan tinggi yang sigap, tangguh, dan menjunjung tinggi nilai kemainan.',
                'mission' => "1. Menyelenggarakan pelatihan pertolongan pertama (First Aid) berkala.\n2. Mengadakan aksi sosial donor darah sukarela.\n3. Siap siaga dalam aksi kemanusiaan darurat bencana.",
                'instagram' => 'ksrpmi_polbeng',
                'facebook' => 'KSR PMI Unit Polbeng',
                'website' => null,
                'admin_email' => 'ksr@polbeng.ac.id',
                'admin_name' => 'Sarah Amanda',
                'bph' => [
                    ['name' => 'Sarah Amanda', 'position' => 'Ketua UKM KSR', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Mega Utami', 'position' => 'Divisi Logistik Medis'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'UKM Jurnalistik Polbeng',
                'slug' => 'ukm-jurnalistik-polbeng',
                'category' => 'UKM',
                'description' => 'Unit Kegiatan Mahasiswa Jurnalistik Kampus, melatih skill reportase, fotografi berita, penulisan artikel, dan penerbitan majalah dinding serta portal berita mahasiswa.',
                'logo' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Menjadi pers mahasiswa Polbeng yang independen, kritis, edukatif, dan menjadi corong informasi tepercaya.',
                'mission' => "1. Menerbitkan berita kegiatan kampus secara berkala.\n2. Melatih anggota dalam penulisan berita, fotografi, dan layouting.\n3. Mengelola mading kampus dan website berita mahasiswa.",
                'instagram' => 'jurnalistik_polbeng',
                'facebook' => 'UKM Jurnalistik Polbeng',
                'website' => null,
                'admin_email' => 'jurnalistik@polbeng.ac.id',
                'admin_name' => 'Nabila Putri',
                'bph' => [
                    ['name' => 'Nabila Putri', 'position' => 'Ketua UKM Jurnalistik', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Bayu Samudra', 'position' => 'Divisi Fotografi Berita'],
                ],
                'events' => [],
                'photos' => []
            ],
            [
                'name' => 'Formadiksi KIP-K Polbeng',
                'slug' => 'formadiksi-polbeng',
                'category' => 'UKM',
                'description' => 'Forum Mahasiswa Bidikmisi dan KIP Kuliah Politeknik Negeri Bengkalis, wadah pemersatu, pembinaan prestasi, dan koordinasi penerima beasiswa KIP-K.',
                'logo' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=150&auto=format&fit=crop&q=80',
                'vision' => 'Mewujudkan penerima KIP-K Polbeng yang berprestasi, berkarakter, dan berkontribusi aktif bagi almamater.',
                'mission' => "1. Mengkoordinasikan informasi beasiswa dan akademik kepada seluruh penerima.\n2. Mengadakan kelas pembekalan kepenulisan PKM dan prestasi.\n3. Melaksanakan pengabdian masyarakat sebagai wujud bela negara.",
                'instagram' => 'formadiksikipk_polbeng',
                'facebook' => 'Formadiksi KIP-K Polbeng',
                'website' => null,
                'admin_email' => 'formadiksi@polbeng.ac.id',
                'admin_name' => 'Hana Salsabila',
                'bph' => [
                    ['name' => 'Hana Salsabila', 'position' => 'Ketua Formadiksi', 'avatar' => null],
                ],
                'members' => [
                    ['name' => 'Rian Hidayat', 'position' => 'Divisi Advokasi Beasiswa'],
                ],
                'events' => [],
                'photos' => []
            ]
        ];

        // 5. Seed database with Ormawas, Users (Admins), Members, Events, Documentations
        foreach ($ormawasData as $oData) {
            // Create Ormawa
            $ormawa = Ormawa::create([
                'name' => $oData['name'],
                'slug' => $oData['slug'],
                'category' => $oData['category'],
                'description' => $oData['description'],
                'logo' => $oData['logo'],
                'vision' => $oData['vision'],
                'mission' => $oData['mission'],
                'instagram' => $oData['instagram'],
                'facebook' => $oData['facebook'],
                'website' => $oData['website'],
            ]);

            // Create Admin User for this Ormawa
            $adminUser = User::create([
                'name' => $oData['admin_name'],
                'email' => $oData['admin_email'],
                'password' => Hash::make('password'),
                'role' => 'ormawa_admin',
                'ormawa_id' => $ormawa->id,
                'phone' => '087898578691',
            ]);

            // Create BPH Members
            foreach ($oData['bph'] as $bphData) {
                // Link Ketua to the admin user account
                $linkedUserId = null;
                if (Str::contains(strtolower($bphData['position']), 'ketua') && !Str::contains(strtolower($bphData['position']), 'wakil')) {
                    $linkedUserId = $adminUser->id;
                }

                OrmawaMember::create([
                    'ormawa_id' => $ormawa->id,
                    'user_id' => $linkedUserId,
                    'name' => $bphData['name'],
                    'position' => $bphData['position'],
                    'is_bph' => true,
                    'avatar' => $bphData['avatar'],
                ]);
            }

            // Create Regular Members
            foreach ($oData['members'] as $memData) {
                OrmawaMember::create([
                    'ormawa_id' => $ormawa->id,
                    'user_id' => null,
                    'name' => $memData['name'],
                    'position' => $memData['position'],
                    'is_bph' => false,
                    'avatar' => null,
                ]);
            }

            // Create Events
            $eventModels = [];
            foreach ($oData['events'] as $eData) {
                $eventModels[] = Event::create([
                    'ormawa_id' => $ormawa->id,
                    'title' => $eData['title'],
                    'slug' => Str::slug($eData['title']),
                    'description' => $eData['description'],
                    'location' => $eData['location'],
                    'start_date' => $eData['start_date'],
                    'end_date' => $eData['end_date'],
                    'image' => $eData['image'],
                    'status' => $eData['status'],
                ]);
            }

            // Create Documentations
            foreach ($oData['photos'] as $idx => $photoData) {
                // Optionally link photo to first event
                $linkedEventId = null;
                if (!empty($eventModels) && $idx == 0) {
                    $linkedEventId = $eventModels[0]->id;
                }

                Documentation::create([
                    'ormawa_id' => $ormawa->id,
                    'event_id' => $linkedEventId,
                    'title' => $photoData['title'],
                    'description' => $photoData['description'],
                    'image_path' => $photoData['image'],
                ]);
            }
        }
    }
}
