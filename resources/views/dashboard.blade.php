@extends('layouts.app')

@section('content')

    <!-- HERO -->
    <div class="py-20 text-center px-8 border-b border-blood">
        <p class="text-primary uppercase tracking-widest text-sm animate-pulse">SmileOS</p>
        <h1 class="text-6xl font-bold text-white uppercase tracking-widest mt-2">
            Welcome, <span class="text-primary">{{ auth()->user()->name }}</span>
        </h1>
    </div>

    <div class="max-w-6xl mx-auto py-20 px-8">

        @if(session('success'))
            <div class="alert alert-success mb-8">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- STATS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="stat bg-neutral border border-blood rounded-box">
                <div class="stat-title text-gray-400 uppercase tracking-wider">Total Reservations</div>
                <div class="stat-value text-primary">{{ $reservations->count() }}</div>
            </div>
            <div class="stat bg-neutral border border-secondary rounded-box">
                <div class="stat-title text-gray-400 uppercase tracking-wider">Approved</div>
                <div class="stat-value text-secondary">{{ $reservations->where('status', 'approved')->count() }}</div>
            </div>
            <div class="stat bg-neutral border border-red-500 rounded-box">
                <div class="stat-title text-gray-400 uppercase tracking-wider">Pending</div>
                <div class="stat-value text-red-400">{{ $reservations->where('status', 'pending')->count() }}</div>
            </div>
        </div>

        <!-- RESERVATIONS TABLE -->
        <div class="card bg-neutral border border-blood">
            <div class="card-body">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-white uppercase tracking-widest">
                        <span class="text-primary">Reservations</span>
                    </h2>
                </div>

                @if($reservations->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-gray-400 text-lg uppercase tracking-wider">No reservations yet.</p>
                        <p class="text-gray-600 text-sm mt-2">King Minos is disappointed.</p>
                        <a href="/reservation" class="btn btn-primary btn-sm uppercase tracking-widest mt-6">
                            Make Thy First Reservation
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-zebra">
                            <thead>
                                <tr class="text-gray-400 uppercase tracking-wider text-xs border-blood">
                                    <th>Room</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>People</th>
                                    <th>Verdict</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservations as $reservation)
                                    <tr class="border-blood hover:bg-base-100 transition-colors">
                                        <td class="text-white font-bold uppercase">
                                            {{ $reservation->room->name }}
                                            <br>
                                            <span class="text-gray-400 text-xs font-normal normal-case">
                                                ₱{{ number_format($reservation->room->price, 2) }}/night
                                            </span>
                                        </td>
                                        <td class="text-gray-300">{{ \Carbon\Carbon::parse($reservation->check_in)->format('M d, Y') }}</td>
                                        <td class="text-gray-300">{{ \Carbon\Carbon::parse($reservation->check_out)->format('M d, Y') }}</td>
                                        <td class="text-gray-300">{{ $reservation->guests }}</td>
                                        <td>
                                            @if($reservation->status === 'approved')
                                                <span class="badge badge-success uppercase tracking-wider">✅ Approved</span>
                                            @elseif($reservation->status === 'rejected')
                                                <span class="badge badge-error uppercase tracking-wider">❌ Rejected</span>
                                            @else
                                                <span class="badge badge-warning uppercase tracking-wider">⏳ Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection