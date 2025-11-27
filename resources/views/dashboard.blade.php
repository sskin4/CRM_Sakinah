<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Greeting --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="text-lg font-semibold">
                    Welcome back, {{ Auth::user()->name }} 👋
                </h3>
                <p class="text-sm text-gray-600">
                    You are logged in to the system dashboard.
                </p>
            </div>

            {{-- Quick Navigation --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">Quick Access</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    
                    {{-- Companies --}}
                    <a href="{{ route('companies.index') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg flex items-center justify-center text-center font-semibold">
                        🔹 Companies Module
                    </a>

                    {{-- Employees --}}
                    <a href="{{ route('employees.index') }}"
                       class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg flex items-center justify-center text-center font-semibold">
                        👥 Employees Module
                    </a>

                </div>
            </div>

            {{-- System Overview --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4 text-gray-700">System Overview</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="p-4 text-center border rounded-lg">
            <div class="text-2xl font-bold">{{ $companyCount }}</div>
            <div class="text-gray-600 text-sm">Companies</div>
            </div>

            <div class="p-4 text-center border rounded-lg">
            <div class="text-2xl font-bold">{{ $employeeCount }}</div>
            <div class="text-gray-600 text-sm">Employees</div>
            </div>
            </div>
            
            </div>
           </div>
    </div>
</x-app-layout>
