<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'name' => 'Rizki Eka Prasodio',
                'nim' => '12.11.5866',
                'position' => 'Master',
                'description' => 'Bertanggung jawab mengembangkan backend dan mengelola database website.',
                'about' => 'Halo, aku Rizki! Si tukang racik backend yang percaya kalau database yang rapi bikin hidup tenang. Kalau lagi buntu, aku curhat ke bebek karet di meja 🦆.',
                'tasks' => "Mengembangkan backend dengan Laravel\nMerancang migration dan mengelola database SQLite\nMembuat controller, model, dan routing CRUD\nMemimpin koordinasi kelompok",
                'hobby' => 'Ngoding sambil dengerin lo-fi, ngopi susu ☕',
                'motto' => 'Error itu cuma plot twist, bukan akhir cerita.',
                'fun_fact' => 'Pernah debug 2 jam, ternyata cuma salah ketik nama variabel 🥲',
            ],
            [
                'name' => 'Andi Agus Salim',
                'nim' => '12.11.6018',
                'position' => 'Collaborator',
                'description' => 'Bertanggung jawab membantu pengembangan frontend dan tampilan website.',
                'about' => 'Aku Andi, penjaga kerapian tampilan. Geser satu pixel pun pasti kelihatan sama aku 🔍. Tombol harus manis, layout harus rapi!',
                'tasks' => "Membantu membuat tampilan dengan Bootstrap 5\nMenyusun layout responsif (desktop, tablet, smartphone)\nMerapikan card, navbar, dan footer\nMenjaga konsistensi warna dan tipografi",
                'hobby' => 'Ngulik warna & font, main gim santai 🎮',
                'motto' => 'Rapi di mata, tenang di hati.',
                'fun_fact' => 'Pernah betah 30 menit cuma buat milih satu warna biru 💙',
            ],
            [
                'name' => 'Anggota Ketiga',
                'nim' => 'Isi NIM',
                'position' => 'Anggota',
                'description' => 'Bertanggung jawab dalam pengembangan dan pengujian website.',
                'about' => 'Hai! Aku pemburu bug profesional 🐞. Satu bug ketemu, rasanya kayak nemu koin di saku jaket lama.',
                'tasks' => "Membantu pengembangan fitur website\nMenguji fitur tambah, ubah, dan hapus data\nMelaporkan bug kepada Master",
                'hobby' => 'Rebahan sambil scroll meme 😴',
                'motto' => 'Kalau belum error, berarti belum dites.',
                'fun_fact' => 'Pernah nemu bug gara-gara klik tombol yang sama 20 kali.',
            ],
            [
                'name' => 'Anggota Keempat',
                'nim' => 'Isi NIM',
                'position' => 'Anggota',
                'description' => 'Bertanggung jawab dalam pengelolaan konten dan dokumentasi website.',
                'about' => 'Halo, aku si juru dokumentasi 📸. Semua momen kelompok kita kucatat, termasuk momen panik jam 2 pagi.',
                'tasks' => "Menyiapkan konten dan teks website\nMembuat dokumentasi dan laporan\nMengumpulkan foto dan data anggota",
                'hobby' => 'Foto-foto, nulis catatan, ngemil 🍪',
                'motto' => 'Kalau nggak didokumentasi, nggak kejadian.',
                'fun_fact' => 'Galeri HP-nya 70% screenshot tugas.',
            ],
            [
                'name' => 'Anggota Kelima',
                'nim' => 'Isi NIM',
                'position' => 'Anggota',
                'description' => 'Bertanggung jawab dalam pengujian fitur dan pemeriksaan website.',
                'about' => 'Aku Inspektur Kelima 🔎. Tugasku memastikan semua tombol benar-benar bisa diklik dan nggak cuma pura-pura berfungsi.',
                'tasks' => "Memeriksa seluruh tombol dan tautan\nMengecek tampilan di berbagai ukuran layar\nMemastikan data tetap tersimpan setelah refresh",
                'hobby' => 'Main teka-teki, minum boba 🧋',
                'motto' => 'Percaya, tapi tetap dites.',
                'fun_fact' => 'Selalu refresh halaman tiga kali "buat jaga-jaga".',
            ],
        ];

        foreach ($members as $m) {
            Member::create($m + ['study_program' => 'S1 Teknik Informatika', 'class_name' => 'Kelas A']);
        }
    }
}
