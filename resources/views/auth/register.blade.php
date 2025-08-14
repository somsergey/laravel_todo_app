@extends("layouts.auth")
@section("title", "Login")
@section("content")
    <main class="mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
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
                        <h3 class="card-header text-center">Register</h3>
                        <div class="card-body">
                            <form action="{{ route('register.post') }}" method="post">
                                @csrf
                                <div class="form-group mb-3">
                                    <input type="text"
                                           placeholder="Fullname"
                                           class="form-control"
                                           name="fullname" id="name"
                                           autofocus>
                                    @if($errors->has('fullname'))
                                        <span class="text-danger mt-1">
                                            {{ $errors->first('fullname') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <input type="text"
                                           placeholder="Email"
                                           class="form-control"
                                           name="email" id="email"
                                           autofocus>
                                    @if($errors->has('email'))
                                        <span class="text-danger mt-1">
                                            {{ $errors->first('email') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <input placeholder="Password"
                                           type="password" name="password"
                                           id="password" class="form-control"
                                    >
                                    @if($errors->has('password'))
                                        <span class="text-danger mt-1">
                                            {{ $errors->first('password') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="d-grid ms-auto">
                                    <button type="submit" class="btn btn-dark btn-block">
                                        Sign Up
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
