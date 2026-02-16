@extends('layouts.app') {{-- Jo tamaro admin layout alag hoy to te extend karo --}}

@section('content')
<div class="flex min-h-screen bg-pink-50">
    <aside class="w-64 bg-white shadow-xl">
        <div class="p-5 border-b">
            <h1 class="text-xl font-bold text-pink-600">🎁 GiftShop Admin</h1>
        </div>
        <nav class="p-4 text-sm space-y-1">
            <a href="{{ route('admin.admin-dashboard') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="{{ route('admin.admin-products') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
                <i class="fa-solid fa-box"></i> Products
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 p-2 rounded-lg bg-pink-100 text-pink-700 font-semibold">
                <i class="fa-solid fa-users"></i> Customers
            </a>
            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-gray-100">
                <i class="fa-solid fa-cart-shopping"></i> Orders
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold text-gray-700 mb-6">Registered Customers</h2>
            
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <th class="p-3 border text-left">Customer ID</th>
                            <th class="p-3 border text-left">Name</th>
                            <th class="p-3 border text-left">Email</th>
                            <th class="p-3 border text-left">Phone</th>
                            <th class="p-3 border text-center">Total Orders</th>
                            <th class="p-3 border text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="text-center hover:bg-gray-50">
                            <td class="p-3 border text-left font-semibold text-pink-600">#C{{ $user->id }}</td>
                            <td class="p-3 border text-left">{{ $user->name }}</td>
                            <td class="p-3 border text-left">{{ $user->email }}</td>
                            <td class="p-3 border text-left">{{ $user->phone ?? 'N/A' }}</td>
                            <td class="p-3 border text-center">3</td> {{-- Aiya tame count function muki shako --}}
                            <td class="p-3 border space-x-2">
                                <button class="text-blue-600 hover:scale-110 transition"><i class="fa-solid fa-eye"></i></button>
                                <button class="text-red-600 hover:scale-110 transition"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection