@extends('layouts.main')

@section('content')
    <h1 class="mb-4">Worker create</h1>

    <form method="post" class="w-50 center" action="{{ route('workers.update', $worker) }}">
        @csrf
        @method('patch')
        <div class="mb-3">
            <label for="first_name" class="form-label">First name</label>
            <input name="first_name" type="text" class="form-control" id="first_name" aria-describedby="emailHelp"
                   value="{{ old('first_name') ?? $worker->first_name }}">
            @error('first_name')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="last_name" class="form-label">Last name</label>
            <input name="last_name" type="text" class="form-control" id="last_name" aria-describedby="emailHelp"
                   value="{{ old('last_name') ?? $worker->last_name }}">
            @error('last_name')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="profession" class="form-label">Profession</label>
            <input name="profession" type="text" class="form-control" id="profession" aria-describedby="emailHelp"
                   value="{{ old('profession') ?? $worker->profession }}">
            @error('profession')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input name="email" type="email" class="form-control" id="email" aria-describedby="emailHelp"
                   value="{{ old('email') ?? $worker->email }}">
            @error('email')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input name="age" type="number" class="form-control" id="age" aria-describedby="emailHelp"
                   value="{{ old('age') ?? $worker->age }}">
            @error('age')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input name="is_married" type="checkbox" class="form-check-input"
                   id="is_married" {{ old('is_married') ?? $worker->is_married ? 'checked' : '' }}>
            <label class="form-check-label" for="is_married">Is married</label>
            @error('is_married')
            <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
    </form>

@endsection
