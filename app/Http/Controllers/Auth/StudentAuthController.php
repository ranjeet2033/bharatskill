<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            return redirect()->intended(route('student.dashboard'));
        }
        return view('pages.student-login');
    }

    /**
     * Resolve an active Student User from Registration No, Roll No, Email, or Mobile.
     */
    protected function resolveStudentUser(string $loginId, string $password): ?array
    {
        $trimmed = trim($loginId);
        $lower = strtolower($trimmed);

        $student = Student::whereRaw('LOWER(TRIM(registration_no)) = ?', [$lower])
            ->orWhereRaw('LOWER(TRIM(roll_no)) = ?', [$lower])
            ->orWhereRaw('LOWER(TRIM(email)) = ?', [$lower])
            ->orWhere('mobile', $trimmed)
            ->first();

        if ($student && $student->user_id) {
            $user = User::where('id', $student->user_id)
                ->where('is_active', true)
                ->first();

            if ($user && Hash::check($password, $user->password)) {
                return [$user, $student];
            }
        }

        // Direct fallback via User table (email or mobile)
        $userDirect = User::where('role', 'student')
            ->where('is_active', true)
            ->where(function ($q) use ($trimmed, $lower) {
                $q->whereRaw('LOWER(TRIM(email)) = ?', [$lower])
                  ->orWhere('mobile', $trimmed);
            })
            ->first();

        if ($userDirect && Hash::check($password, $userDirect->password)) {
            $linkedStudent = $student ?: Student::where('user_id', $userDirect->id)->first();
            return [$userDirect, $linkedStudent];
        }

        return null;
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $resolved = $this->resolveStudentUser($request->login_id, $request->password);

        if ($resolved) {
            [$user, $student] = $resolved;
            if (Auth::check() && Auth::id() !== $user->id) {
                Auth::logout();
            }
            Auth::login($user, $request->filled('remember'));
            $request->session()->regenerate();

            $name = $student?->full_name ?? $user->name;
            return redirect()->intended(route('student.dashboard'))
                ->with('success', "Welcome to your Student Portal, {$name}!");
        }

        return back()->withInput($request->only('login_id', 'remember'))
            ->with('error', 'Invalid Student Registration / Roll No / Mobile / Email or Password. Please check with your study centre.');
    }

    /**
     * Separate Study & Mock Test Portal Login Form for Registered Students.
     */
    public function showMockTestLoginForm()
    {
        if (Auth::check() && Auth::user()->isStudent()) {
            return redirect()->route('study.index');
        }

        return view('pages.mocktest-login');
    }

    /**
     * Authenticate Registered Student on Study & Mock Test Login URL and redirect to Unified Study Portal.
     */
    public function mockTestLogin(Request $request)
    {
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ]);

        $resolved = $this->resolveStudentUser($request->login_id, $request->password);

        if ($resolved) {
            [$user, $student] = $resolved;
            if (Auth::check() && Auth::id() !== $user->id) {
                Auth::logout();
            }
            Auth::login($user, $request->filled('remember'));
            $request->session()->regenerate();

            $name = $student?->full_name ?? $user->name;
            return redirect()->route('study.index')
                ->with('success', "Welcome to the Study & Mock Test Portal, {$name}!");
        }

        return back()->withInput($request->only('login_id', 'remember'))
            ->with('error', 'Only registered students with valid credentials can access Student Login.');
    }

    /**
     * Seamless SSO Login into Study Portal (study.bharatskillnova.com) from Student Dashboard.
     */
    public function ssoLogin(Request $request)
    {
        $uid = (int) $request->query('uid', 0);
        $exp = (int) $request->query('exp', 0);
        $section = (string) $request->query('section', 'mock-tests');
        $sig = (string) $request->query('sig', '');

        if ($uid <= 0 || $exp < time() || empty($sig)) {
            return redirect()->route('study.login')
                ->with('error', 'Your Study Portal session link has expired. Please click Study Portal from your dashboard again.');
        }

        $payload = "{$uid}|{$exp}|{$section}";
        $expected = hash_hmac('sha256', $payload, (string) config('app.key'));

        if (!hash_equals($expected, $sig)) {
            abort(403, 'Invalid Study Portal SSO signature.');
        }

        $user = User::where('id', $uid)
            ->where('role', 'student')
            ->where('is_active', true)
            ->first();

        if (!$user) {
            return redirect()->route('study.login')
                ->with('error', 'Student account is inactive or not found.');
        }

        if (Auth::check() && Auth::id() !== $user->id) {
            Auth::logout();
        }
        Auth::login($user, true);
        $request->session()->regenerate();

        $baseStudyUrl = config('bharatskillnova.study_host')
            ? rtrim((string) config('bharatskillnova.destinations.study'), '/')
            : route('study.index');

        if ($section === 'pdf-library') {
            $pdfUrl = config('bharatskillnova.study_host')
                ? rtrim((string) config('bharatskillnova.destinations.study'), '/') . '/pdf-library'
                : route('study.pdf-library.index');
            return redirect()->to($pdfUrl);
        }

        $fragment = $section === 'materials' ? '#studyNotesSection' : '#freeMockTestsSection';

        return redirect()->to($baseStudyUrl . $fragment);
    }
}
