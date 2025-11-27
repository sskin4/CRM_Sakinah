<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Employee</h2>
    </x-slot>

    <form action="{{ route('employees.store') }}" method="POST" class="p-6">
        @csrf

        <div>
            <label>First Name *</label>
            <input type="text" name="first_name" class="form-control" required>
            @error('first_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Last Name *</label>
            <input type="text" name="last_name" class="form-control" required>
            @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Company</label>
            <select name="company_id" class="form-control">
                <option value="">-- Select --</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <button class="btn btn-success mt-4">Save</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary mt-4">Back</a>
    </form>
</x-app-layout>
