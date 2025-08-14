@extends('layouts.default')

@section('content')
    <main class="flex-shrink-0 mt-5">
        <div class="container">
            <h4>Welcome, {{ auth()->user()->name }}</h4>
            <div class="row gap-1.5">
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                @if(session()->has('error'))
                    <div class="alert alert-success">
                        {{ session()->get('error') }}
                    </div>
                @endif
                @foreach($tasks as $task)
                        <div class="col-md-6 card text-center">
                            <div class="card-header">
                                {{ $task->created_at }}
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">
                                    {{ $task->title }}
                                </h5>
                                <p class="card-text">
                                    {{ $task->description }}
                                </p>
                                <div>
                                    <a href="{{ route('task.status.update', $task->id) }}" class="btn btn-primary">Complete</a>
                                    <a href="{{ route('task.delete', $task->id) }}" class="btn btn-primary">Delete</a>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                {{ $task->deadline }}
                            </div>
                        </div>
                @endforeach
                <small class="d-block text-end mt-5 mt-0">
                    {{ $tasks->links() }}
                </small>
            </div>
        </div>
    </main>
@endsection
