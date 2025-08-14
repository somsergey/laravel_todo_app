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
                        <h3 class="card-header text-center">Login</h3>
                        <div class="card-body">
                            <form action="{{ route('login.post') }}" method="post">
                                @csrf
                                <div class="form-group mb-3">
                                    <input type="text"
                                           placeholder="Email"
                                           class="form-control"
                                           name="email" id="email"
                                           required autofocus>
                                    @if($errors->has('email'))
                                        <span class="text-danger">
                                            {{ $errors->first('email') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="form-group mb-3">
                                    <input placeholder="Password"
                                           type="password" name="password"
                                           id="password" class="form-control"
                                           required>
                                    @if($errors->has('password'))
                                        <span class="text-danger">
                                            {{ $errors->first('password') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="d-grid ms-auto">
                                    <button type="submit" class="btn btn-dark btn-block">
                                        Sign In
                                    </button>
                                </div>
                                <a href="{{ route('register') }}" class="btn btn-block btn-alert mt-2">Create a new user</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

@endsection
