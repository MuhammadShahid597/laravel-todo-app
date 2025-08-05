<!-- @extends('layouts.default')
@section('content')
<main class="flex-shrink-0 mt-5">
    <div class="container">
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
        <div class="my-3 p-3 bg-body rounded shadow-sm">
            <h6 class="border-bottom pb-2 mb-0">Suggestions</h6>
            @foreach($tasks as $task)
            <div class="d-flex text-body-secondary pt-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-arrow-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8" />
                </svg>
                <div class="pb-3 mb-0 small lh-sm border-bottom w-100">
                    <div class="d-flex justify-content-between"> <strong
                            class="text-gray-dark">{{$task->title}}</strong> <a href="#">Follow</a> </div> <span
                        class="d-block">{{$task->description}}</span>
                </div>
            </div>
            @endforeach

            <small class="d-block text-end mt-3">
                <a href="#">All suggestions</a>
            </small>
        </div>
    </div>
    </div>
</main>
@endsection -->