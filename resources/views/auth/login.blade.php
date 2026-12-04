@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto flex min-h-[calc(100vh-8rem)] max-w-md items-center py-8">
        <div class="w-full">

            {{-- Kartu login --}}
            <div class="overflow-hidden rounded-lg border border-slate-300 bg-white shadow-sm">

                {{-- Area logo (putih, agar warna asli logo terlihat) --}}
                <div class="bg-white px-6 pb-6 pt-8 sm:px-8">
                    <div class="mx-auto flex items-center justify-center gap-5">
                        <img src="{{ asset('images/URBAN copy.png') }}" alt="Logo Urban Access" class="h-14 w-auto max-w-[8rem] object-contain">
                        <div class="h-10 w-px bg-slate-300"></div>
                        <img src="{{ asset('images/dipointer.png') }}" alt="Logo Dipointer" class="h-14 w-auto max-w-[8rem] object-contain">
                    </div>
                </div>

                {{-- Judul (biru tua) --}}
                <div class="bg-[#082567] px-6 py-5 text-center sm:px-8">
                    <h1 class="text-xl font-bold tracking-tight text-white">Masuk ke Urban Access</h1>
                    <p class="mt-1 text-sm text-[#F8E6A0]">PT. Distribution Point International</p>
                </div>

                {{-- Garis aksen kuning --}}
                <div class="h-1.5 bg-[#F8E6A0]"></div>

                {{-- Form --}}
                <div class="px-6 pb-8 pt-7 sm:px-8">
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800">Email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#082567]">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                       placeholder="admin@urbanaccess.id"
                                       class="w-full rounded-md border bg-[#F8F9FA] py-3 pl-11 pr-3.5 text-sm text-slate-800 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2
                                              @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 hover:border-[#6082B6] focus:border-[#082567] focus:ring-[#6082B6]/40 @enderror">
                            </div>
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kata sandi --}}
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-800">Kata Sandi</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#082567]">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                </span>
                                <input type="password" id="password" name="password" required autocomplete="current-password"
                                       placeholder="••••••••"
                                       class="w-full rounded-md border bg-[#F8F9FA] py-3 pl-11 pr-3.5 text-sm text-slate-800 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2
                                              @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-200 @else border-slate-300 hover:border-[#6082B6] focus:border-[#082567] focus:ring-[#6082B6]/40 @enderror">
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Ingat saya --}}
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-700">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="h-4 w-4 cursor-pointer rounded border-slate-300 text-[#082567] focus:ring-[#6082B6]">
                            Ingat saya
                        </label>

                        {{-- Tombol masuk --}}
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-md bg-[#082567] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#061C4D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                            Masuk
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Footer --}}
            <p class="mt-6 text-center text-xs text-slate-600">
                &copy; {{ date('Y') }} PT. Distribution Point International
            </p>
        </div>
    </div>
@endsection