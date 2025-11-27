<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Employee</h2>
    </x-slot>

    <form action="{{ route('employees.update', $employee) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')

        <div>
            <label>First Name *</label>
            <input type="text" name="first_name" value="{{ $employee->first_name }}" class="form-control" required>
        </div>

        <div>
            <label>Last Name *</label>
            <input type="text" name="last_name" value="{{ $employee->last_name }}" class="form-control" required>
        </div>

        <div>
            <label>Company</label>
            <select name="company_id" class="form-control">
                <option value="">-- Select --</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" 
                        @if($employee->company_id == $company->id) selected @endif>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="form-control">
        </div>

        <div>
            <label>Phone</label>
            <input type="text" name="phone" value="{{ $employee->phone }}" class="form-control">
        </div>

        <button class="btn btn-success mt-4">Update</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary mt-4">Back</a>
    </form>
</x-app-layout>
