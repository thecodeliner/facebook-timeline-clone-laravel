<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <a href="{{ route('home.index') }}" class="text-blue-500 underline">Go to Home</a>
                </div>


<!-- User Image -->
<div class="flex-shrink-0">
    <div class="user-data-box-item">
        @if(Auth::user()->profile_photo)
        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
            alt="Profile Photo" class="w-10 h-10 rounded-full">
        @else
        <img src="{{ asset('asset/images/user.png') }}"
            alt="Default Profile" class="w-10 h-10 rounded-full">
        @endif
        <span style="font-size:30px;">{{ Auth::user()->name }}</span>
    </div>



</div>

<style>
    .user-data-box-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: #ffffff;
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease-in-out;
    }
    .user-data-box-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .flex-shrink-0 {
        background: #f9fafb;
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1rem;
    }
    .user-data-box-item img {
        width: 8.5rem;
        height: 8.5rem;
        border-radius: 9999px;
        object-fit: cover;
    }
</style>
</div>





            </div>
        </div>
    </div>
</x-app-layout>
