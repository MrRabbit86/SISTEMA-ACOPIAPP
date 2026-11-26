<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#064e3b">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Reciclaje">
    <link rel="manifest" href="{{ route('manifest') }}">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>Iniciar sesión · Sistema de Reciclaje</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-emerald-900 px-4 py-8 font-sans text-gray-900">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <img src="{{ asset('images/login-logo.png') }}" alt="ACOPIAPP"
                 class="mx-auto w-72 max-w-full">
        </div>

        <div class="rounded-xl bg-white p-8 shadow-xl">
            @php $mostrarRegistro = old('tipo') !== null; @endphp
            <div class="mb-6 grid grid-cols-2 gap-1 rounded-lg bg-emerald-50 p-1">
                <button type="button" id="tab-login-btn" data-tab="login"
                        class="rounded-md px-4 py-2 text-sm font-medium transition {{ $mostrarRegistro ? '' : 'bg-emerald-700 text-white' }}"
                        onclick="cambiarPestana('login')">Ingresar</button>
                <button type="button" id="tab-registro-btn" data-tab="registro"
                        class="rounded-md px-4 py-2 text-sm font-medium transition {{ $mostrarRegistro ? 'bg-emerald-700 text-white' : '' }}"
                        onclick="cambiarPestana('registro')">Registrarse</button>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-md bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any() && $mostrarRegistro)
                <div class="mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <div id="panel-login" class="{{ $mostrarRegistro ? 'hidden' : '' }}">
                <h2 class="mb-4 text-center text-xl font-semibold">Iniciar sesión</h2>

                @if ($errors->any() && ! $mostrarRegistro)
                    <div class="mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <a href="{{ route('login.google') }}"
                   class="mb-4 flex w-full items-center justify-center gap-3 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                    <svg class="h-5 w-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.41 7.33 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.27 2.59 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98Z"/>
                    </svg>
                    <span>Iniciar sesión con Google</span>
                </a>

                <div class="relative my-4 flex items-center justify-center">
                    <div class="w-full border-t border-gray-200"></div>
                    <span class="absolute bg-white px-3 text-xs uppercase tracking-wider text-gray-400">o ingresa con correo</span>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium">Correo electrónico Google</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                               placeholder="ejemplo@gmail.com"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <p class="mt-1 text-xs text-gray-500 flex items-center gap-1.5">
                            <svg class="h-3.5 w-3.5 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.545,10.239v3.821h5.445c-0.712,2.315-2.647,3.972-5.445,3.972c-3.332,0-6.033-2.701-6.033-6.032s2.701-6.032,6.033-6.032c1.498,0,2.866,0.549,3.921,1.453l2.814-2.814C17.503,2.988,15.139,2,12.545,2C7.021,2,2.543,6.477,2.543,12s4.478,10,10.002,10c8.396,0,10.249-7.85,9.426-11.748L12.545,10.239z"/>
                            </svg>
                            Acceso con cuenta Google (@gmail.com) o credenciales autorizadas.
                        </p>
                    </div>
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium">Contraseña</label>
                        <input type="password" name="password" id="password" required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            Recordarme
                        </label>
                    </div>
                    <button type="submit"
                            class="w-full rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
                        Entrar
                    </button>
                </form>
            </div>

            <div id="panel-registro" class="{{ $mostrarRegistro ? '' : 'hidden' }}">
                <h2 class="mb-4 text-center text-xl font-semibold">Crear cuenta</h2>

                <a href="{{ route('login.google') }}"
                   class="mb-4 flex w-full items-center justify-center gap-3 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                    <svg class="h-5 w-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.66-5.17 3.66-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.27 21.41 7.33 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 10.03 0 12s.45 3.82 1.25 5.42l4.03-3.15Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.27 2.59 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98Z"/>
                    </svg>
                    <span>Registrarse con Google</span>
                </a>

                <div class="relative my-4 flex items-center justify-center">
                    <div class="w-full border-t border-gray-200"></div>
                    <span class="absolute bg-white px-3 text-xs uppercase tracking-wider text-gray-400">o completa tus datos</span>
                </div>

                <form method="POST" action="{{ route('registro.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="reg-tipo" class="mb-1 block text-sm font-medium">Tipo de cuenta</label>
                        <select name="tipo" id="reg-tipo" onchange="cambiarTipo()"
                                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="ciudadano" {{ old('tipo', 'ciudadano') === 'ciudadano' ? 'selected' : '' }}>Ciudadano</option>
                            <option value="empresa" {{ old('tipo') === 'empresa' ? 'selected' : '' }}>Empresa</option>
                        </select>
                    </div>
                    <div>
                        <label for="reg-name" id="reg-name-label" class="mb-1 block text-sm font-medium">{{ old('tipo') === 'empresa' ? 'Nombre de la empresa o centro de acopio' : 'Nombre completo' }}</label>
                        <input type="text" name="name" id="reg-name" value="{{ old('name') }}" required
                               placeholder="{{ old('tipo') === 'empresa' ? 'Ej: Recicladora San Miguel / EcoSur' : 'Ej: Juan Pérez' }}"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="reg-email" class="mb-1 block text-sm font-medium">Correo electrónico Google (@gmail.com)</label>
                        <input type="email" name="email" id="reg-email" value="{{ old('email') }}" required
                               placeholder="tu-correo@gmail.com"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <p class="mt-1 text-xs text-emerald-700 flex items-center gap-1.5 font-medium">
                            <svg class="h-3.5 w-3.5 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.545,10.239v3.821h5.445c-0.712,2.315-2.647,3.972-5.445,3.972c-3.332,0-6.033-2.701-6.033-6.032s2.701-6.032,6.033-6.032c1.498,0,2.866,0.549,3.921,1.453l2.814-2.814C17.503,2.988,15.139,2,12.545,2C7.021,2,2.543,6.477,2.543,12s4.478,10,10.002,10c8.396,0,10.249-7.85,9.426-11.748L12.545,10.239z"/>
                            </svg>
                            Obligatorio: debe ser una cuenta de Google activa (@gmail.com).
                        </p>
                    </div>
                    <div id="campos-ciudadano">
                        <label for="reg-zona" class="mb-1 block text-sm font-medium">Zona</label>
                        <input type="text" name="zona" id="reg-zona" value="{{ old('zona') }}"
                               placeholder="Ej: Valle Hermoso / Zona Sur"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="reg-password" class="mb-1 block text-sm font-medium">Contraseña (mínimo 8 caracteres)</label>
                        <input type="password" name="password" id="reg-password" required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label for="reg-password-confirm" class="mb-1 block text-sm font-medium">Confirmar contraseña</label>
                        <input type="password" name="password_confirmation" id="reg-password-confirm" required
                               class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="reg-telefono" class="mb-1 block text-sm font-medium">Teléfono</label>
                            <input type="text" name="telefono" id="reg-telefono" value="{{ old('telefono') }}"
                                   inputmode="numeric" minlength="7" maxlength="15" pattern="\d{7,15}"
                                   data-solo-enteros placeholder="Ej: 75951188" required
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label for="reg-direccion" class="mb-1 block text-sm font-medium">Dirección (opcional)</label>
                            <input type="text" name="direccion" id="reg-direccion" value="{{ old('direccion') }}"
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        </div>
                    </div>
                    <button type="submit" id="reg-submit"
                            class="w-full rounded-md bg-emerald-700 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-600">
                        Crear cuenta y entrar
                    </button>
                    <p id="reg-nota" class="text-center text-xs text-gray-500">Al registrarse como ciudadano su cuenta queda activa de inmediato.</p>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-gray-500">
                Cuentas de demostración:<br>
                admin@reciclaje.bo · ciudadano@reciclaje.bo · empresa@reciclaje.bo
            </p>
        </div>
    </div>

    <x-pwa-install-banner />
    <x-validacion-numerica />

    <script>
        function cambiarPestana(pestana) {
            const esLogin = pestana === 'login';

            document.getElementById('panel-login').classList.toggle('hidden', !esLogin);
            document.getElementById('panel-registro').classList.toggle('hidden', esLogin);

            const btnLogin = document.getElementById('tab-login-btn');
            const btnRegistro = document.getElementById('tab-registro-btn');

            btnLogin.classList.toggle('bg-emerald-700', esLogin);
            btnLogin.classList.toggle('text-white', esLogin);
            btnRegistro.classList.toggle('bg-emerald-700', !esLogin);
            btnRegistro.classList.toggle('text-white', !esLogin);
        }

        document.addEventListener('DOMContentLoaded', cambiarTipo);

        function cambiarTipo() {
            const tipo = document.getElementById('reg-tipo').value;
            const esEmpresa = tipo === 'empresa';

            document.getElementById('campos-ciudadano').classList.toggle('hidden', esEmpresa);

            const zona = document.getElementById('reg-zona');
            if (zona) zona.required = !esEmpresa;

            const nameLabel = document.getElementById('reg-name-label');
            const nameInput = document.getElementById('reg-name');
            if (nameLabel) {
                nameLabel.textContent = esEmpresa
                    ? 'Nombre de la empresa o centro de acopio'
                    : 'Nombre completo';
            }
            if (nameInput) {
                nameInput.placeholder = esEmpresa
                    ? 'Ej: Recicladora San Miguel / EcoSur'
                    : 'Ej: Juan Pérez';
            }

            document.getElementById('reg-submit').textContent = esEmpresa
                ? 'Registrar empresa'
                : 'Crear cuenta y entrar';
            document.getElementById('reg-nota').textContent = esEmpresa
                ? 'Su cuenta de empresa quedará pendiente de aprobación por un administrador.'
                : 'Al registrarse como ciudadano su cuenta queda activa de inmediato.';
        }
    </script>
</body>
</html>
