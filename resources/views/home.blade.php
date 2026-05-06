@extends('layouts.app')

@section('content')

    <!-- hero section-->
    <div class="hero min-h-screen" style="background-image: url('https://i.imgur.com/placeholder.jpg');">
        <div class="hero-overlay bg-black bg-opacity-80"></div>
        <div class="hero-content text-center flex-col gap-6">
            <div class="flex flex-col items-center gap-4">
                <p class="text-primary uppercase tracking-[0.5rem] text-sm animate-pulse">
                     gabriel said buy his plushies so here we are.
                </p>
                <h1 class="text-6xl md:text-8xl font-bold text-white uppercase tracking-widest leading-tight">
                    MINOS PRIME
                    <span class="text-primary block">HOTEL</span>
                </h1>
                <p class="text-gray-300 text-xl max-w-2xl leading-relaxed">
                    Once the great <span class="text-primary font-bold">Judge of Hell</span>, 
                    defeated by the apostate of 67 <span class="text-secondary font-bold">Gabriel</span>... 
                    <br>
                    Minos Prime now runs a <span class="text-primary font-bold">9 layer star hotel</span>. 
                    cause he got P-ranked by me(Standard mode only cause am noob).
                </p>
                <div class="flex gap-4 mt-4 flex-wrap justify-center">
                    <a href="/reservation" class="btn btn-primary btn-lg uppercase tracking-widest">
                         Reserve Thy Room
                    </a>
                    <a href="/about" class="btn btn-outline btn-lg uppercase tracking-widest text-white">
                        About us
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- quote thingy -->
    <div class="bg-primary py-6 text-center">
        <p class="text-white text-2xl font-bold uppercase tracking-widest animate-pulse">
            "THY END IS NOW... BUT YOUR STAY IS ETERNAL."
        </p>
    </div>

    <!-- rooms-->
    <div class="py-20 px-8 max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-primary uppercase tracking-widest text-sm">Choose Your Room</p>
            <h2 class="text-5xl font-bold text-white uppercase mt-2">Our Rooms</h2>
            <p class="text-gray-400 mt-4">Each room named after a verdict. Choose wisely.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Room 1 -->
            <div class="card bg-neutral border border-blood hover:border-primary transition-all duration-300 hover:scale-105">
                <div class="card-body text-center gap-4">
                    <h3 class="text-2xl font-bold text-white uppercase">CRUSH</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-wider">Regular Room</p>
                    <p class="text-gray-300">Basic but brutal. A room fit for the common sinner. You get a bed. Also a cancerous rodent lives here. That's it. Be grateful.</p>
                    <p class="text-primary text-3xl font-bold">₱67<span class="text-sm text-gray-400">/night</span></p>
                    <a href="/reservation" class="btn btn-primary uppercase tracking-widest">
                        Claim This Room
                    </a>
                </div>
            </div>

            <!-- Room 2 -->
            <div class="card bg-neutral border border-secondary hover:border-secondary transition-all duration-300 hover:scale-105">
                <div class="card-body text-center gap-4">
                    <h3 class="text-2xl font-bold text-secondary uppercase">DIE</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-wider">Deluxe Room</p>
                    <p class="text-gray-300">Slightly less miserable. Has a window. You can aura farm in the window.</p>
                    <p class="text-secondary text-3xl font-bold">₱420<span class="text-sm text-gray-400">/night</span></p>
                    <a href="/reservation" class="btn btn-secondary uppercase tracking-widest">
                        Claim This Room
                    </a>
                </div>
            </div>

            <!-- Room 3 -->
            <div class="card bg-neutral border border-red-500 hover:border-red-400 transition-all duration-300 hover:scale-105">
                <div class="card-body text-center gap-4">
                    <h3 class="text-2xl font-bold text-red-400 uppercase">JUDGEMENT</h3>
                    <p class="text-gray-400 text-sm uppercase tracking-wider">Suite</p>
                    <p class="text-gray-300">The finest chamber in all of Hell's hospitality. You get 2 windows.</p>
                    <p class="text-red-400 text-3xl font-bold">₱1337<span class="text-sm text-gray-400">/night</span></p>
                    <a href="/reservation" class="btn bg-red-700 hover:bg-red-600 text-white uppercase tracking-widest">
                        Claim This Room
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- WHY CHOOSE US -->
    <div class="bg-neutral py-20 px-8 border-y border-blood">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-primary uppercase tracking-widest text-sm">Why Stay Here</p>
            <h2 class="text-5xl font-bold text-white uppercase mt-2 mb-12">Prepare Thyself</h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="flex flex-col items-center gap-3">
                    <h4 class="text-white font-bold uppercase">Eternal Comfort</h4>
                    <p class="text-gray-400 text-sm">You will never want to leave. Literally. We don't allow checkouts before 11am.</p>
                </div>
                <div class="flex flex-col items-center gap-3">
                    <h4 class="text-white font-bold uppercase">Free Judgement</h4>
                    <p class="text-gray-400 text-sm">Minos personally judges every guest upon arrival. Complimentary service.</p>
                </div>
                <div class="flex flex-col items-center gap-3">
                    <h4 class="text-white font-bold uppercase">Battle Concierge</h4>
                    <p class="text-gray-400 text-sm">Our staff are trained warriors. They will carry your bags. Aggressively.</p>
                </div>
                <div class="flex flex-col items-center gap-3">
                    <h4 class="text-white font-bold uppercase">Royal Suffering</h4>
                    <p class="text-gray-400 text-sm">5-star amenities. 0-star attitude from management. Perfect balance.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="py-20 text-center px-8">
        <h2 class="text-5xl font-bold text-white uppercase tracking-widest">
            Ready To <span class="text-primary">Enter?</span>
        </h2>
        <p class="text-gray-400 mt-4 text-lg">"JUDGEMENT!" — Minos Prime, probably about your life choices.</p>
        <a href="/reservation" class="btn btn-primary btn-lg uppercase tracking-widest mt-8">
            Make A Reservation
        </a>
    </div>

@endsection