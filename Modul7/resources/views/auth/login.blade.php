@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl shadow p-8">
    <h1 class="text-2xl font-bold mb-2">Login</h1>
    <p class="text-slate-500 mb-6">Silakan login untuk mengakses halaman CRUD buku</p>

    <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1 font-medium">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                placeholder="admin@gmail.com"
            >
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Password</label>
            <input
                type="password"
                name="password"
                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-blue-200"
                placeholder="password"
            >
            @error('password')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
            Login
        </button>
    </form>

    <div class="mt-6 text-sm text-slate-500 bg-slate-100 rounded-lg p-3">
        Akun demo: <br>
        Email: <b>admin@ulm.ac.id</b><br>
        Password: <b>admin123</b>
    </div>
</div>
@endsection