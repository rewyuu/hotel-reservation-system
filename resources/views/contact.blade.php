@extends('layouts.app')

@section('content')

    <!-- HERO -->
    <div class="py-20 text-center px-8 border-b border-blood">
        <p class="text-primary uppercase tracking-widest text-sm animate-pulse">Speak Thy Mind </p>
        <h1 class="text-6xl font-bold text-white uppercase tracking-widest mt-2">
            Contact <span class="text-primary">Us</span>
        </h1>
        <p class="text-gray-400 mt-4 text-lg max-w-2xl mx-auto">
            Minos Prime will personally read your message.
        </p>
    </div>

    <div class="max-w-5xl mx-auto py-20 px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

            <!-- CONTACT INFO -->
            <div class="flex flex-col gap-8">
                <div>
                    <h2 class="text-3xl font-bold text-white uppercase tracking-widest mb-6">
                        Find <span class="text-primary">Us</span>
                    </h2>
                    <div class="flex flex-col gap-6">
                        <div class="flex items-start gap-4">
                            <div>
                                <p class="text-white font-bold uppercase tracking-wider">Location</p>
                                <p class="text-gray-400">Second Layer of Hell, Ruins of the Throne Room</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div>
                                <p class="text-white font-bold uppercase tracking-wider">Phone</p>
                                <p class="text-gray-400">+67-MINOS-PRIME</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div>
                                <p class="text-white font-bold uppercase tracking-wider">Email</p>
                                <p class="text-gray-400">judgement@minosprime.hell</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div>
                                <p class="text-white font-bold uppercase tracking-wider">Hours</p>
                                <p class="text-gray-400">Forever. We never close.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QUOTE -->
                <div class="card bg-neutral border border-blood p-6">
                    <p class="text-primary text-xl font-bold uppercase tracking-widest">"DIE!"</p>
                    <p class="text-gray-400 mt-2 text-sm"> — Minos Prime, whenever someone asks for a refund.</p>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="card bg-neutral border border-blood p-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-widest mb-6">
                    Send A <span class="text-primary">Message</span>
                </h2>

                @if(session('success'))
                    <div class="alert alert-success mb-6">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="/contact" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Thy Name</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your name"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('name') }}"
                            required
                        />
                        @error('name')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Thy Email</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            placeholder="your@soul.hell"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('email') }}"
                            required
                        />
                        @error('email')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Subject</span>
                        </label>
                        <input
                            type="text"
                            name="subject"
                            placeholder="What troubles thee?"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('subject') }}"
                            required
                        />
                        @error('subject')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Thy Message</span>
                        </label>
                        <textarea
                            name="message"
                            placeholder="Speak thy truth."
                            class="textarea textarea-bordered bg-base-100 border-blood focus:border-primary text-white h-32"
                            required
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary uppercase tracking-widest mt-2">
                        Send To King Minos
                    </button>
                </form>
            </div>

        </div>
    </div>

@endsection