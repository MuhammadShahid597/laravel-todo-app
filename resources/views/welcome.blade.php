@extends('layouts.default')

@section('content')
<main class="flex-shrink-0 mt-5 pt-5">
    <div class="container">

        @if(session()->has('success'))
        <div class="alert alert-success">
            {{ session()->get('success') }}
        </div>
        @endif

        @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session()->get('error') }}
        </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h3>welcome {{Auth()->user()->name}}</h3>
            </div>
            <div class="card-header bg-white">
                <h5 class="mb-0">List of Task</h5>
            </div>
            <div class="card-body">
                @if($tasks->count())
                <ul class="list-group list-group-flush">
                    @foreach($tasks as $task)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $task->title }}</h6>
                            <small class="text-muted">{{ $task->description }}</small>
                        </div>
                        <div class="d-flex gap-2">
                            @if($task->status !== 'completed')
                            <a href="{{ route('tasks.status.update', $task->id) }}" class="btn btn-success btn-sm"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-check2-circle" viewBox="0 0 16 16">
                                    <path
                                        d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0" />
                                    <path
                                        d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z" />
                                </svg></a>
                            @endif
                            <a href="{{ route('tasks.delete', $task->id) }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure to delete this task?')"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-trash" viewBox="0 0 16 16">
                                    <path
                                        d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                    <path
                                        d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z" />
                                </svg></a>
                        </div>
                    </li>

                    @endforeach
                </ul>
                <small class="d-block text-end mt-3">
                    {{ $tasks->links() }}
                </small>
                @else
                <p class="text-center text-muted">No Tasks Found.</p>
                @endif

            </div>
        </div>

    </div>
</main>
@endsection