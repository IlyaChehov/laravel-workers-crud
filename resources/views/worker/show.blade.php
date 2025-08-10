@extends('layouts.main')
@section('content')
    <h1 class="mb-4">Worker show</h1>

    <table class="table mb-4">
        <thead>
        <tr>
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
            <tr>
                <td>{{ $worker->first_name }}</td>
                <td>{{ $worker->last_name }}</td>
                <td>{{ $worker->profession }}</td>
                <td>{{ $worker->email }}</td>
                <td>{{ $worker->age }}</td>
                <td>{{ $worker->is_married ? 'Yes' : 'No' }}</td>
                <td>
                    <div class="d-flex gap-3">
                        <a href="{{ route('workers.edit', $worker) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('workers.destroy', $worker) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('workers.index') }}" class="btn btn-primary">Back</a>

@endsection
