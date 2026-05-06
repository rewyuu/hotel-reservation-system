@extends('layouts.app')

@section('content')

    <div class="min-h-screen flex items-center justify-center px-8">
        <div class="card bg-neutral border border-blood w-full max-w-md">
            <div class="card-body gap-6">

                <!-- HEADER -->
                <div class="text-center">
                    <p class="text-primary uppercase tracking-widest text-sm animate-pulse">LOG IN</p>
                    <h1 class="text-4xl font-bold text-white uppercase tracking-widest mt-2">
                        Enter Minos Hotel
                    </h1>
                </div>

                @if($errors->any())
                    <div class="alert alert-error">
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="/login" method="POST" class="flex flex-col gap-4">
                    @csrf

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
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            required
                        />
                    </div>

                    <div class="form-control">
                        <label class="cursor-pointer label justify-start gap-3">
                            <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm" />
                            <span class="label-text text-gray-400">Remember me</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary uppercase tracking-widest mt-2">
                        Enter The Hotel
                    </button>
                </form>

                <div class="divider text-gray-600">OR</div>

                <p class="text-center text-gray-400 text-sm">
                    No account yet?
                    <a href="/register" class="text-primary hover:underline uppercase tracking-wider">Register Now</a>
                </p>

            </div>
        </div>
    </div>

@endsection