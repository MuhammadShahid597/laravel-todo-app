@extends('layouts.default')
@section('content')
<div class="container  mb-3" style="margin-top: 80px;">
    <div class="card shadow-lg rounded-4">
        <div class="card-body">
            <h3 class="card-title mb-4 text-center text-primary">Add New Task</h3>
            <form method="post" action="{{route('tasks.add')}}">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Task Title</label>
                    <input type="text" class="form-control" name="title" id="title" placeholder="Enter task title">
                </div>

                <div class="mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="datetime-local" name="deadline" class="form-control" id="deadline">
                </div>

                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Task Description</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"
                        placeholder="Write something..." name="description"></textarea>
                </div>
                @if(session()->has('success'))
                <div class="alert alert-success">
                    {{session()->get('success')}}
                </div>
                @endif
                @if(session('Error'))
                <div class="alert alert-danger">
                    {{session('Error')}}
                </div>
                @endif

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Submit Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection