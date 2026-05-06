@extends('layouts.app')

@section('content')

    <!-- HERO -->
    <div class="py-20 text-center px-8 border-b border-blood">
        <p class="text-primary uppercase tracking-widest text-sm animate-pulse">Enter The Mouth of Corpse of King Minos</p>
        <h1 class="text-6xl font-bold text-white uppercase tracking-widest mt-2">
            Make A <span class="text-primary">Reservation</span>
        </h1>
        <p class="text-gray-400 mt-4 text-lg max-w-2xl mx-auto">
            Choose thy room. State thy sins. Minos will decide if you are worthy.
        </p>
    </div>

    <div class="max-w-5xl mx-auto py-20 px-8">

        @if(session('success'))
            <div class="alert alert-success mb-8">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

            <!-- ROOM CHOICES -->
            <div class="flex flex-col gap-6">
                <h2 class="text-3xl font-bold text-white uppercase tracking-widest">
                    Choose Thy <span class="text-primary">Room</span>
                </h2>

                @foreach($rooms as $room)
                    <div class="card bg-neutral border border-blood hover:border-primary transition-all duration-300 cursor-pointer room-card"
                         data-room-id="{{ $room->id }}"
                         data-room-name="{{ $room->name }}"
                         data-room-price="{{ $room->price }}">
                        <div class="card-body flex-row items-center gap-4">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-white uppercase">{{ $room->name }}</h3>
                                <p class="text-gray-400 text-sm uppercase tracking-wider">{{ $room->type }}</p>
                                <p class="text-gray-300 text-sm mt-1">{{ $room->description }}</p>
                                <p class="text-primary font-bold mt-2">₱{{ number_format($room->price, 2) }}/night</p>
                            </div>
                            <input
                                type="radio"
                                name="room_select"
                                class="radio radio-primary"
                                value="{{ $room->id }}"
                            />
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- RESERVATION FORM -->
            <div class="card bg-neutral border border-blood p-8">
                <h2 class="text-2xl font-bold text-white uppercase tracking-widest mb-6">
                    Thy <span class="text-primary">Details</span>
                </h2>

                <form action="/reservation" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <input type="hidden" name="room_id" id="room_id" value="{{ old('room_id') }}" />

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Selected Chamber</span>
                        </label>
                        <input
                            type="text"
                            id="room_display"
                            placeholder="Select a room first"
                            class="input input-bordered bg-base-100 border-blood text-white"
                            readonly
                        />
                        @error('room_id')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Check In</span>
                        </label>
                        <input
                            type="date"
                            name="check_in"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('check_in') }}"
                            required
                        />
                        @error('check_in')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Check Out</span>
                        </label>
                        <input
                            type="date"
                            name="check_out"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('check_out') }}"
                            required
                        />
                        @error('check_out')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Number of People</span>
                        </label>
                        <input
                            type="number"
                            name="guests"
                            min="1"
                            placeholder="How many sinners?"
                            class="input input-bordered bg-base-100 border-blood focus:border-primary text-white"
                            value="{{ old('guests') }}"
                            required
                        />
                        @error('guests')
                            <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text text-gray-300 uppercase tracking-wider">Special Requests </span>
                        </label>
                        <textarea
                            name="notes"
                            placeholder="Special requests to be sent to King Minos himself"
                            class="textarea textarea-bordered bg-base-100 border-blood focus:border-primary text-white h-28"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary uppercase tracking-widest mt-2">
                        Submit
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        // Room selection logic
        document.querySelectorAll('.room-card').forEach(card => {
            card.addEventListener('click', function() {
                // Unselect all
                document.querySelectorAll('.room-card').forEach(c => {
                    c.classList.remove('border-primary')
                    c.classList.add('border-blood')
                    c.querySelector('input[type="radio"]').checked = false
                })

                // Select clicked
                this.classList.remove('border-blood')
                this.classList.add('border-primary')
                this.querySelector('input[type="radio"]').checked = true

                // Update hidden input and display
                document.getElementById('room_id').value = this.dataset.roomId
                document.getElementById('room_display').value =
                    this.dataset.roomName + ' — ₱' + parseFloat(this.dataset.roomPrice).toLocaleString() + '/night'
            })
        })
    </script>

@endsection