@extends('layouts.app')

@section('content')

    <div class="min-h-screen flex items-center justify-center px-8">
        <div class="card bg-neutral border border-blood w-full max-w-md">
            <div class="card-body gap-6">

                <!-- HEADER -->
                <div class="text-center">
                    <p class="text-primary uppercase tracking-widest text-sm animate-pulse">Register</p>
                    <h1 class="text-4xl font-bold text-white uppercase tracking-widest mt-2">
                        Join Us
                    </h1>
                </div>

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/register" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Thy Name</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            placeholder="What shall Minos call you?"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('name') }}"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Email</span>
                        </label>
                        <br>
                        <input
                            type="email"
                            name="email"
                            placeholder="your@soul.hell"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('email') }}"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Password</span>
                        </label>
                        <input
                            type="password"
                            name="password"
                            placeholder="Make it secure"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Confirm Password</span>
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            required
                        />
                    </div>

                    <button type="submit" class="btn btn-primary uppercase tracking-widest mt-2">
                        Register
                    </button>
                </form>

                <div class="divider text-gray-600">OR</div>

                <p class="text-center text-gray-400 text-sm">
                    Already have an account?
                    <a href="/login" class="text-primary hover:underline uppercase tracking-wider">Enter Here</a>
                </p>

            </div>
        </div>
    </div>

@endsection