<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rules;
use App\Services\WhatsAppService;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nim' => ['required', 'string', 'max:20', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'], // Phone/WhatsApp number is required for OTP
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM ini sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Check if OTP is enabled for registration
        if (config('services.whatsapp.enabled', false)) {
            // Generate 6-digit OTP code
            $otp = rand(100000, 999999);

            // Temporarily save user registration data in session
            session()->put('registration_data', [
                'name' => $request->name,
                'email' => $request->email,
                'nim' => $request->nim,
                'phone' => $request->phone,
                'password' => Hash::make($request->password), // already hashed
            ]);

            // Save OTP in Cache for 10 minutes
            Cache::put('register_otp_' . $request->phone, $otp, now()->addMinutes(10));

            // Send OTP via WhatsApp Service
            WhatsAppService::sendOTP($request->phone, $otp);

            // In mock mode, flash the OTP to the session so it can be viewed on the page
            if (config('services.whatsapp.mode', 'mock') === 'mock') {
                session()->flash('demo_otp', $otp);
            }

            return redirect()->route('register.otp');
        }

        // If OTP is disabled, register directly
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim' => $request->nim,
            'phone' => $request->phone,
            'role' => 'student', // Default role is student
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang di Pusat Ormawa Polbeng.');
    }

    /**
     * Show registration OTP form.
     */
    public function showOtpForm()
    {
        if (!session()->has('registration_data')) {
            return redirect()->route('register')->withErrors(['email' => 'Silakan isi form registrasi terlebih dahulu.']);
        }

        $regData = session('registration_data');
        $phone = $regData['phone'];

        // Mask phone number for display (e.g. 087898578671 -> 0878******71)
        $maskedPhone = '';
        if (strlen($phone) > 6) {
            $maskedPhone = substr($phone, 0, 4) . str_repeat('*', strlen($phone) - 6) . substr($phone, -2);
        } else {
            $maskedPhone = $phone;
        }

        return view('auth.register-otp', compact('maskedPhone'));
    }

    /**
     * Verify registration OTP.
     */
    public function verifyOtp(Request $request)
    {
        if (!session()->has('registration_data')) {
            return redirect()->route('register');
        }

        $regData = session('registration_data');
        $phone = $regData['phone'];

        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.size' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $cachedOtp = Cache::get('register_otp_' . $phone);

        if ($cachedOtp && $cachedOtp == $request->otp) {
            // Correct OTP! Create User in Database
            $user = User::create([
                'name' => $regData['name'],
                'email' => $regData['email'],
                'nim' => $regData['nim'],
                'phone' => $regData['phone'],
                'role' => 'student',
                'password' => $regData['password'], // already hashed
            ]);

            // Log in User
            Auth::login($user);

            // Clean up session & cache
            Cache::forget('register_otp_' . $phone);
            session()->forget('registration_data');

            return redirect()->route('dashboard')
                ->with('success', 'Registrasi berhasil! Selamat datang di Pusat Ormawa Polbeng.');
        }

        // Maintain demo OTP in mock mode if verification fails
        if (config('services.whatsapp.mode', 'mock') === 'mock') {
            session()->flash('demo_otp', $cachedOtp);
        }

        return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
    }

    /**
     * Resend registration OTP.
     */
    public function resendOtp(Request $request)
    {
        if (!session()->has('registration_data')) {
            return redirect()->route('register');
        }

        $regData = session('registration_data');
        $phone = $regData['phone'];

        // Generate new OTP
        $otp = rand(100000, 999999);
        Cache::put('register_otp_' . $phone, $otp, now()->addMinutes(10));

        // Resend WhatsApp message
        WhatsAppService::sendOTP($phone, $otp);

        if (config('services.whatsapp.mode', 'mock') === 'mock') {
            session()->flash('demo_otp', $otp);
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke nomor WhatsApp Anda.');
    }
}
