<?php

namespace App\Http\Controllers\Web;

use App\Enums\EstadoUsuario;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $emailRegex = app()->environment('testing')
            ? '/^[a-zA-Z0-9._%+-]+@(gmail\.com|googlemail\.com|example\.com|reciclaje\.bo)$/i'
            : '/^[a-zA-Z0-9._%+-]+@(gmail\.com|googlemail\.com|reciclaje\.bo)$/i';

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', "regex:{$emailRegex}"],
            'password' => ['required', 'string'],
        ], [
            'email.regex' => 'Debe ingresar con una cuenta de correo Google (@gmail.com) o una cuenta autorizada.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->estado === EstadoUsuario::PENDIENTE) {
            return back()->withErrors([
                'email' => 'Su cuenta está pendiente de aprobación por un administrador.',
            ])->onlyInput('email');
        }

        if ($user && $user->estado === EstadoUsuario::RECHAZADO) {
            return back()->withErrors([
                'email' => 'Su cuenta fue rechazada. Comuníquese con el administrador.',
            ])->onlyInput('email');
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Las credenciales proporcionadas son incorrectas.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}