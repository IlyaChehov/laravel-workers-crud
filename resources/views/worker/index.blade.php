@extends('layouts.main')

@section('content')
    <h1 class="mb-4">Worker list</h1>

    <button class="btn btn-primary mb-4" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">Filter</button>

    <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">Filter</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">

            <form action="{{ route('workers.index') }}" method="get">
                <div class="mb-3">
                    <label for="first_name" class="form-label">First name</label>
                    <input name="first_name" type="text" class="form-control" id="first_name" aria-describedby="emailHelp" value="{{ request()->get('first_name') }}">
                </div>

                <div class="mb-3">
                    <label for="last_name" class="form-label">Last name</label>
                    <input name="last_name" type="text" class="form-control" id="last_name" aria-describedby="emailHelp" value="{{ request()->get('last_name') }}">
                </div>

                <div class="mb-3">
                    <label for="profession" class="form-label">Profession</label>
                    <input name="profession" type="text" class="form-control" id="profession" aria-describedby="emailHelp" value="{{ request()->get('profession') }}">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input name="email" type="text" class="form-control" id="email" aria-describedby="emailHelp" value="{{ request()->get('email') }}">
                </div>

                <div class="mb-3">
                    <label for="ageFrom" class="form-label">Age from</label>
                    <input name="ageFrom" type="number" class="form-control" id="ageFrom" aria-describedby="emailHelp" value="{{ request()->get('ageFrom') }}">
                </div>

                <div class="mb-3">
                    <label for="ageTo" class="form-label">Age to</label>
                    <input name="ageTo" type="number" class="form-control" id="ageTo" aria-describedby="emailHelp" value="{{ request()->get('ageTo') }}">
                </div>

                <div class="mb-3 form-check">
                    <input name="is_married" type="checkbox" class="form-check-input" id="is_married" {{ request()->get('is_married') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_married">Is married</label>
                </div>
                <button type="submit" class="btn btn-primary mb-1">Filtered</button>
                <div><a href="{{ route('workers.index') }}" class="btn btn-danger">Reset</a></div>
            </form>

        </div>
    </div>

    <table class="table">
        <thead>
        <tr>
            <th scope="col">№</th>
            <th scope="col">First name</th>
            <th scope="col">Last name</th>
            <th scope="col">Profession</th>
            <th scope="col">Email</th>
            <th scope="col">Age</th>
            <th scope="col">Is married</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($workers as $worker)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $worker->first_name }}</td>
                <td>{{ $worker->last_name }}</td>
                <td>{{ $worker->profession }}</td>
                <td>{{ $worker->email }}</td>
                <td>{{ $worker->age }}</td>
                <td>{{ $worker->is_married ? 'Yes' : 'No' }}</td>
                <td>
                    <div>
                        <a href="{{ route('workers.show', $worker) }}" class="btn btn-primary">Show</a>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="pag">
        {{ $workers->withQueryString()->links() }}
    </div>

@endsection
