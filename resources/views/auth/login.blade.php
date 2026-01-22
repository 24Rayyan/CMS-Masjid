@extends('layouts.frontend')

@section('content')
<div class="flex justify-center items-center py-12">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <div class="text-center mb-8">
            <span class="text-4xl">🕌</span>
            <h2 class="text-2xl font-bold text-gray-800 mt-4">Login Pengurus</h2>
            <p class="text-gray-500 text-sm">Silakan masukkan akun Anda</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="admin@masjid.com" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" class="w-full mt-1 p-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="********" required>
                </div>
                
                @if ($errors->any())
                    <p class="text-red-500 text-xs italic">{{ $errors->first() }}</p>
                @endif

                <button type="submit" class="w-full bg-emerald-700 text-white py-3 rounded-xl font-bold hover:bg-emerald-800 transition shadow-lg">
                    Masuk ke Dashboard
                </button>
            </div>
        </form>
    </div>
</div>
@endsection