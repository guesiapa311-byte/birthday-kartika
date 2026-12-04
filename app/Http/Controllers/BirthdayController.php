<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BirthdayController extends Controller
{


    // HALAMAN LOGIN
    public function login()
    {
        if (session('birthday_guest')) {
            return redirect()->route('home');
        }

        return view('birthday.login');
    }

    // PROSES LOGIN
    public function authenticate(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
        ]);

        $name = trim($request->name);

        if (strcasecmp($name, 'Kartika Ambarwati') !== 0) {
            return back()->withErrors([
                'name' => 'Nama yang dimasukkan belum benar.',
            ])->withInput();
        }

        session([
            'birthday_guest' => true,
            'guest_name' => 'Kartika Ambarwati',
        ]);

        return redirect()->route('home');
    }

    // LOGOUT
    public function logout()
    {
        session()->forget(['birthday_guest', 'guest_name']);

        return redirect()->route('login');
    }

    // HALAMAN UTAMA
    public function home()
    {
        return view('birthday.home');
    }

    // DAFTAR UCAPAN
    public function wishes()
    {
        $wishes = [
            ['title' => 'Happy Birthday!', 'category' => 'Ucapan', 'message' => 'Selamat ulang tahun, Kartika! Semoga hari spesial ini penuh kebahagiaan.'],
            ['title' => 'Panjang Umur', 'category' => 'Doa', 'message' => 'Semoga selalu diberikan umur panjang dan kesehatan.'],
            ['title' => 'Semua Impian Tercapai', 'category' => 'Harapan', 'message' => 'Semoga semua impian dan cita-citamu bisa tercapai.'],
            ['title' => 'Bahagia Selalu', 'category' => 'Doa', 'message' => 'Semoga kebahagiaan selalu menyertai setiap langkahmu.'],
            ['title' => 'Terima Kasih', 'category' => 'Ucapan', 'message' => 'Terima kasih sudah menjadi pribadi yang menyenangkan.'],
            ['title' => 'Tetap Semangat', 'category' => 'Motivasi', 'message' => 'Jangan mudah menyerah dalam mengejar apa yang kamu inginkan.'],
            ['title' => 'Masa Depan Cerah', 'category' => 'Harapan', 'message' => 'Semoga masa depanmu dipenuhi kesempatan baik.'],
            ['title' => 'Tetap Jadi Diri Sendiri', 'category' => 'Motivasi', 'message' => 'Jadilah dirimu sendiri dan terus berkembang menjadi lebih baik.'],
            ['title' => 'Sehat Selalu', 'category' => 'Doa', 'message' => 'Semoga selalu sehat dan diberikan kekuatan menjalani hari.'],
            ['title' => 'Banyak Rezeki', 'category' => 'Doa', 'message' => 'Semoga segala urusan dan rezekimu dilancarkan.'],
            ['title' => 'Jangan Lupakan Senyum', 'category' => 'Harapan', 'message' => 'Semoga selalu ada alasan untuk tersenyum setiap hari.'],
            ['title' => 'Pengalaman Baru', 'category' => 'Harapan', 'message' => 'Semoga tahun ini membawa banyak pengalaman berharga.'],
            ['title' => 'Orang-Orang Baik', 'category' => 'Doa', 'message' => 'Semoga selalu dikelilingi orang-orang yang tulus dan baik.'],
            ['title' => 'Jangan Menyerah', 'category' => 'Motivasi', 'message' => 'Teruslah melangkah meskipun perjalanan tidak selalu mudah.'],
            ['title' => '18 Tahun yang Indah', 'category' => 'Spesial', 'message' => 'Selamat memasuki usia 18 tahun. Semoga menjadi awal yang indah.'],
            ['title' => 'Untuk Kartika', 'category' => 'Spesial', 'message' => 'Semoga hari ini menjadi salah satu kenangan terbaikmu.'],
            ['title' => 'Doa Terbaik', 'category' => 'Doa', 'message' => 'Semua doa baik untukmu, hari ini dan seterusnya.'],
            ['title' => 'Dari Kakek', 'category' => 'Spesial', 'message' => 'Selamat ulang tahun, Kartika. Tetap bahagia dan semangat selalu!'],
        ];

        return view('birthday.wishes', compact('wishes'));
    }

    // HALAMAN KENANGAN
    public function memories()
    {
        return view('birthday.memories');
    }

    // HALAMAN SURAT
    public function letter()
    {
        return view('birthday.letter');
    }

    // HALAMAN KEJUTAN
    public function surprise()
    {
        return view('birthday.surprise');
    }

    // HALAMAN MAKE A WISH
    public function wish()
    {
        return view('birthday.wish');
    }
}
