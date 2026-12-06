@extends('layouts.frontend')

@section('title', 'System Demonstration')

@section('content')
<div class="py-32 bg-[#070b19] min-h-screen flex items-center justify-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-block p-1 mb-8 rounded-full bg-gradient-to-r from-[#d4af37] to-transparent">
            <div class="px-6 py-2 rounded-full bg-[#070b19] text-[#d4af37] text-xs font-bold uppercase tracking-widest">
                Live Demonstration
            </div>
        </div>
        
        <h1 class="text-5xl md:text-7xl font-serif font-light text-white mb-8 leading-tight">
            Experience the <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#d4af37] via-[#f3e5ab] to-[#d4af37]">LuxeHomes</span> Ecosystem
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-16 text-left">
            <div class="bg-[#0a1024] p-10 rounded-[2.5rem] border border-[#d4af37]/20 shadow-xl">
                <h3 class="text-2xl font-serif text-white mb-6">Demo Credentials</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-[#070b19] rounded-2xl border border-white/5">
                        <p class="text-gray-500 text-xs uppercase tracking-widest mb-1">Email Address</p>
                        <p class="text-white font-medium">demo@luxehomes.com</p>
                    </div>
                    <div class="p-4 bg-[#070b19] rounded-2xl border border-white/5">
                        <p class="text-gray-500 text-xs uppercase tracking-widest mb-1">Password</p>
                        <p class="text-white font-medium">password123</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#0a1024] p-10 rounded-[2.5rem] border border-[#d4af37]/20 shadow-xl flex flex-col justify-between">
                <div>
                    <h3 class="text-2xl font-serif text-white mb-6">Universal Access</h3>
                    <p class="text-gray-400 font-light leading-relaxed mb-8">
                        This demo account bypasses all security restrictions, including mandatory photo verification and link-specific locking, allowing you to explore the dashboard immediately.
                    </p>
                </div>
                <form action="{{ route('demo.login') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-white text-black text-center py-5 font-bold uppercase tracking-widest hover:bg-[#d4af37] hover:text-white transition-all duration-500 shadow-2xl cursor-pointer">
                        Launch Tenant Demo &rarr;
                    </button>
                </form>
            </div>
        </div>

        <p class="mt-12 text-gray-500 text-sm font-light italic">
            * Note: Data in the demo environment is reset periodically.
        </p>
    </div>
</div>
@endsection
