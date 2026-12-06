@php
    $currency = \App\Models\Setting::first()?->currency ?? 'USh';
@endphp
@extends('layouts.frontend')

@section('title', 'Location Financial Report')

@section('content')
<div class="py-24 bg-[#070b19]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-[#d4af37] text-xs uppercase tracking-[0.3em] font-bold mb-4">Financial Transparency</h2>
            <h1 class="font-serif text-5xl text-white mb-6">Location Financial Insights</h1>
            <p class="text-gray-400 max-w-2xl mx-auto font-light leading-relaxed">
                Detailed analysis of expected versus actual revenue across our premium locations for the current billing cycle.
            </p>
        </div>

        <!-- Filter Form -->
        <div class="mb-12 bg-[#0a1024] border border-[#d4af37]/20 p-8 rounded-[2rem] shadow-2xl">
            <form action="{{ route('location.financial.report') }}" method="GET" class="flex flex-wrap items-end gap-6">
                <div class="flex-grow">
                    <label class="block text-[#d4af37] text-[10px] uppercase tracking-widest font-bold mb-3 px-1">Select Month</label>
                    <select name="month" class="w-full bg-[#070b19] border border-[#d4af37]/30 text-white px-5 py-4 text-sm rounded-xl focus:outline-none focus:border-[#d4af37] transition-colors appearance-none cursor-pointer">
                        @foreach(['01'=>'January', '02'=>'February', '03'=>'March', '04'=>'April', '05'=>'May', '06'=>'June', '07'=>'July', '08'=>'August', '09'=>'September', '10'=>'October', '11'=>'November', '12'=>'December'] as $val => $label)
                            <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-grow">
                    <label class="block text-[#d4af37] text-[10px] uppercase tracking-widest font-bold mb-3 px-1">Select Year</label>
                    <select name="year" class="w-full bg-[#070b19] border border-[#d4af37]/30 text-white px-5 py-4 text-sm rounded-xl focus:outline-none focus:border-[#d4af37] transition-colors appearance-none cursor-pointer">
                        @for($i = date('Y'); $i >= 2024; $i--)
                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="bg-[#d4af37] text-[#070b19] px-8 py-4 text-xs uppercase tracking-widest font-bold hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all duration-300 rounded-xl whitespace-nowrap">Update Insights</button>
            </form>
        </div>

        <!-- Report Table -->
        <div class="overflow-hidden rounded-[2rem] border border-[#d4af37]/20 shadow-2xl bg-[#0a1024]">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-[#d4af37]/5">
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Location</th>
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Units</th>
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Expected ({{ $currency }})</th>
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Collected ({{ $currency }})</th>
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Excess/Deficit</th>
                        <th class="px-8 py-6 text-[#d4af37] text-[10px] uppercase tracking-widest font-bold border-b border-[#d4af37]/20">Explanations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#d4af37]/10">
                    @forelse($locations as $location)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-8 py-6 font-semibold text-white tracking-wide text-sm">{{ $location->name }}</td>
                            <td class="px-8 py-6 text-gray-400 text-sm">{{ $location->houses->count() }}</td>
                            <td class="px-8 py-6 text-gray-300 font-mono text-sm italic">{{ number_format($location->expected_revenue, 2) }}</td>
                            <td class="px-8 py-6 text-white font-bold text-sm tracking-wide">{{ number_format($location->actual_revenue, 2) }}</td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-tighter font-black {{ $location->excess >= 0 ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/10 text-rose-400 border border-rose-500/30' }}">
                                    {{ $location->excess >= 0 ? '+' : '' }}{{ number_format($location->excess, 2) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-gray-500 text-[11px] font-light leading-relaxed max-w-xs italic">
                                {{ $location->explanations ?: 'Record remains within expected variance.' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-gray-500 font-light italic tracking-widest">
                                No financial data retrieved for the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-12 flex items-center justify-center gap-4 text-gray-500 text-[10px] uppercase tracking-[0.2em] font-medium opacity-50">
            <x-heroicon-o-lock-closed class="w-4 h-4" />
            <span>Confidential Financial Record - Internal Transparency Only</span>
        </div>
    </div>
</div>
@endsection
