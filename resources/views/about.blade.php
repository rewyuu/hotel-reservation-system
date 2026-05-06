@extends('layouts.app')

@section('content')

    <!-- HERO -->
    <div class="py-20 text-center px-8 border-b border-blood">
        <p class="text-primary uppercase tracking-widest text-sm animate-pulse">SmileOS Lore</p>
        <h1 class="text-6xl font-bold text-white uppercase tracking-widest mt-2">
            Company <span class="text-primary">Profile</span>
        </h1>
        <p class="text-gray-400 mt-4 text-lg max-w-2xl mx-auto">
            Story about minos prime
        </p>
    </div>

    <!-- STORY -->
    <div class="max-w-5xl mx-auto py-20 px-8">

        <div class="flex flex-col gap-16">

            <!-- Chapter 1 -->
            <div class="card bg-neutral border border-blood p-8">
                <h2 class="text-3xl font-bold text-primary uppercase tracking-widest mb-4">
                    Chapter I — The Fall
                </h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    Once the most feared Judge of Hell, <span class="text-primary font-bold">Minos Prime</span> 
                    ruled the second layer.
                </p>
                <p class="text-gray-300 leading-relaxed text-lg mt-4">
                    Then <span class="text-secondary font-bold">Gabriel</span> showed up. 
                    The guy with the sword. 
                    What followed was his attacks all got parried.
                </p>
                <p class="text-primary font-bold text-xl mt-4 uppercase tracking-wider">
                    "JUDGEMENT!" — Last words before getting absolutely bodied.
                </p>
            </div>

            <!-- Chapter 2 -->
            <div class="card bg-neutral border border-secondary p-8">
                <h2 class="text-3xl font-bold text-secondary uppercase tracking-widest mb-4">
                    Chapter II — The Pivot
                </h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    After extensive therapy (3,000 years of screaming into the void), 
                    Minos Prime decided to <span class="text-secondary font-bold">rebrand</span>. 
                    Judging souls was clearly not working out. 
                    The performance reviews were terrible. Gabriel kept showing up uninvited.
                </p>
                <p class="text-gray-300 leading-relaxed text-lg mt-4">
                    In a moment of divine inspiration (or complete mental breakdown), 
                    Minos Prime invested his remaining dignity into what would become 
                    <span class="text-primary font-bold">Hell's hotel.</span>
                </p>
            </div>

            <!-- Chapter 3 -->
            <div class="card bg-neutral border border-red-500 p-8">
                <h2 class="text-3xl font-bold text-red-400 uppercase tracking-widest mb-4">
                    Chapter III — The Hotel
                </h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    Founded in the ruins of his own throne room, 
                    <span class="text-primary font-bold">Minos Prime Hotel</span> 
                    opened its doors to sinners, wanderers, and the generally lost. 
                    The rooms are named after his most iconic verdicts. 
                    The staff are former demons on probation. 
                    The breakfast buffet are all kinds of blood type. 
                    A+, A-, B+, B-, O+, O-, AB+, and AB-
                </p>
                <p class="text-gray-300 leading-relaxed text-lg mt-4">
                    Minos still judges every guest personally upon arrival. 
                    <span class="text-secondary font-bold">He's still very much here and very much upset about it.</span>
                </p>
                <p class="text-primary font-bold text-xl mt-4 uppercase tracking-wider">
                    "JUDGEMENT!" — Now means you get a room key.
                </p>
            </div>

        </div>

        <!-- STATS -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-20">
            <div class="stat bg-neutral border border-blood rounded-box text-center">
                <div class="stat-value text-primary">∞</div>
                <div class="stat-desc text-gray-400 uppercase tracking-wider">Years of Suffering</div>
            </div>
            <div class="stat bg-neutral border border-blood rounded-box text-center">
                <div class="stat-value text-secondary">3</div>
                <div class="stat-desc text-gray-400 uppercase tracking-wider">Room Types</div>
            </div>
            <div class="stat bg-neutral border border-blood rounded-box text-center">
                <div class="stat-value text-red-400">1</div>
                <div class="stat-desc text-gray-400 uppercase tracking-wider">Humiliating Defeat</div>
            </div>
            <div class="stat bg-neutral border border-blood rounded-box text-center">
                <div class="stat-value text-white">9</div>
                <div class="stat-desc text-gray-400 uppercase tracking-wider">Star Rating</div>
            </div>
        </div>

    </div>

    <!-- CTA -->
    <div class="text-center py-16 border-t border-blood">
        <h2 class="text-4xl font-bold text-white uppercase tracking-widest">
            Convinced? <span class="text-primary">Good.</span>
        </h2>
        <p class="text-gray-400 mt-4">"THY END IS NOW... but your vacation is just beginning."</p>
        <a href="/reservation" class="btn btn-primary btn-lg uppercase tracking-widest mt-8">
            Reserve Now
        </a>
    </div>

@endsection