@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-md items-center py-8">
        <div class="w-full">

            {{-- Kartu login --}}
            <div class="rounded-md border border-slate-200 bg-white shadow-sm">

                {{-- Logo --}}
                <div class="flex items-center justify-center gap-5 border-b border-slate-200 px-6 py-6 sm:px-8">
                    <img src="{{ asset('images/URBAN copy.png') }}" alt="Logo Urban Access" class="h-12 w-auto max-w-[8rem] object-contain">
                    <div class="h-8 w-px bg-slate-200"></div>
                    <img src="{{ asset('images/dipointer.png') }}" alt="Logo Dipointer" class="h-12 w-auto max-w-[8rem] object-contain">
                </div>

                <div class="px-6 pb-8 pt-7 sm:px-8">

                    {{-- Judul --}}
                    <div class="mb-6">
                        <h1 class="text-xl font-semibold tracking-tight text-slate-900">Masuk ke Urban Access</h1>
                        <p class="mt-1 text-sm text-slate-500">PT. Distribution Point International</p>
                    </div>

                    {{-- Form --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                   placeholder="admin@urbanaccess.id"
                                   class="w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2
                                          @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 hover:border-slate-400 focus:border-blue-600 focus:ring-blue-600/20 @enderror">
                            @error('email')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kata sandi --}}
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata Sandi</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required autocomplete="current-password"
                                       placeholder="••••••••"
                                       class="w-full rounded-md border bg-white py-2.5 pl-3.5 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2
                                              @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 hover:border-slate-400 focus:border-blue-600 focus:ring-blue-600/20 @enderror">

                                <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600/40">
                                    {{-- Mata terbuka (kata sandi tersembunyi) --}}
                                    <svg id="iconEyeOn" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    {{-- Mata dicoret (kata sandi terlihat) --}}
                                    <svg id="iconEyeOff" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Ingat saya --}}
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="h-4 w-4 cursor-pointer rounded border-slate-300 text-blue-600 focus:ring-blue-600/30">
                            Ingat saya
                        </label>

                        {{-- Tombol masuk --}}
                        <button type="submit"
                                class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 focus-visible:ring-offset-2">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>

            {{-- Footer --}}
            <p class="mt-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} PT. Distribution Point International
            </p>
        </div>
    </div>

    <script>
        (function () {
            var input = document.getElementById('password');
            var button = document.getElementById('togglePassword');
            var iconOn = document.getElementById('iconEyeOn');
            var iconOff = document.getElementById('iconEyeOff');

            button.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                iconOn.classList.toggle('hidden', show);
                iconOff.classList.toggle('hidden', !show);
                button.setAttribute('aria-pressed', show ? 'true' : 'false');
                button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        })();
    </script>
@endsection