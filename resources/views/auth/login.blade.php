@extends('layouts.auth')

@section('content')
<div class="w-full max-w-md">
    <div class="glass p-8 rounded-3xl shadow-2xl">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-white mb-2 neon-text">Kasir<span class="text-brand-neon">Narwi</span></h1>
            <p class="text-slate-400">Silakan login ke akun Anda</p>
        </div>

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                <input type="email" name="email" id="email" required 
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-neon transition-all"
                    placeholder="nama@email.com" value="{{ old('email') }}">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <input type="password" name="password" id="password" required 
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-brand-neon transition-all"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-white/10 bg-white/5 text-brand-neon focus:ring-brand-neon">
                    <label for="remember" class="ml-2 text-sm text-slate-400">Remember me</label>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-brand-primary hover:bg-blue-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-500/20 transform hover:-translate-y-1 transition-all">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-slate-500 text-xs italic">
                &copy; {{ date('Y') }} KasirNarwi POS System. Premium Dashboard.
            </p>
        </div>
    </div>
</div>
@endsection
