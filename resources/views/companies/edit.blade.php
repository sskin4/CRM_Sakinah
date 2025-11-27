@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Company</h2>

    <form action="{{ route('companies.update', $company) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Company Name *</label>
            <input type="text" 
                   name="name" 
                   class="form-control" 
                   value="{{ $company->name }}"
                   required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" 
                   name="email" 
                   class="form-control"
                   value="{{ $company->email }}">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Website</label>
            <input type="text"
                   name="website"
                   class="form-control"
                   value="{{ $company->website }}">
            @error('website')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Logo</label>
            @if($company->logo)
                <div>
                    <img src="{{ asset('storage/' . $company->logo) }}" 
                         width="100" height="100" 
                         alt="logo">
                </div>
            @endif
            <input type="file" name="logo" class="form-control">
            @error('logo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Back</a>

    </form>
</div>
@endsection
