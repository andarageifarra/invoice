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
                            <input type="password" id="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full rounded-md border bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:outline-none focus:ring-2
                                          @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 hover:border-slate-400 focus:border-blue-600 focus:ring-blue-600/20 @enderror">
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
@endsection