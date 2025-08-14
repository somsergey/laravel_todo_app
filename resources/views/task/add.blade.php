@extends('layouts.default')

@section('content')
    <div class="container">
        <div class="row mt-3">
            <form method="post" action="{{route('task.add.post')}}">
                @csrf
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
                <div class="mb-3">
                    <label for="task-name" class="form-label">Title of task</label>
                    <input type="text" name="title" class="form-control" id="task-name">
                </div>
                <div class="mb-3">
                    <input type="datetime-local" name="deadline" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Put the details of task</label>
                    <textarea name="description" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-danger">Submit</button>
            </form>
        </div>
    </div>

@endsection
