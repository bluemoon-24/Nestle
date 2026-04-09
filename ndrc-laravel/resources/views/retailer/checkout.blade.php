@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F0F2F5] py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Secure Header -->
        <div class="flex items-center justify-center gap-3 mb-10 opacity-60">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span class="text-[10px] font-black uppercase tracking-[0.3em]">Secure Checkout — Stripe Encrypted</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
            <!-- Left: Order Details -->
            <div class="md:col-span-3 space-y-6">
                <!-- Shipping Details -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-xl shadow-gray-200/50">
                    <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <span class="h-10 w-10 bg-nestle-blue/10 rounded-xl flex items-center justify-center text-nestle-blue text-sm">📍</span>
                        Shipping Destination
                    </h3>
                    <div class="space-y-4">
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Retailer Details</p>
                            <p class="font-bold text-gray-900 text-lg">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-600 font-medium mt-1">{{ auth()->user()->address }}</p>
                        </div>
                        <div class="flex items-center gap-3 p-4 bg-nestle-brown/5 rounded-2xl">
                            <span class="text-xl">🚛</span>
                            <div>
                                <p class="text-[10px] font-black uppercase text-nestle-brown tracking-widest leading-none">Logistics Provider</p>
                                <p class="text-sm font-bold mt-1">{{ $order->distributor->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Table -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-xl shadow-gray-200/50">
                    <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-3">
                        <span class="h-10 w-10 bg-nestle-brown/10 rounded-xl flex items-center justify-center text-nestle-brown text-sm">📋</span>
                        Inventory Summary
                    </h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <div>
                                <p class="text-sm font-black text-gray-900">{{ $item->product->name }}</p>
                                <p class="text-[10px] text-gray-400 font-bold uppercase">{{ $item->quantity }} {{ $item->product->unit }}</p>
                            </div>
                            <p class="text-sm font-black text-gray-900">Rs {{ number_format($item->subtotal, 2) }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Payment & Action -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-2xl sticky top-8">
                    <h3 class="text-xl font-black text-gray-900 mb-8">Payment Details</h3>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400 font-bold uppercase tracking-widest">Subtotal</span>
                            <span class="font-black text-gray-900">Rs {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400 font-bold uppercase tracking-widest">Platform Fee</span>
                            <span class="font-black text-green-600">FREE</span>
                        </div>
                        <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                            <span class="text-nestle-blue font-black uppercase tracking-[0.1em]">Total Due</span>
                            <span class="text-3xl font-black text-gray-900">Rs {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <form action="{{ route('stripe.process', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full h-20 bg-nestle-blue text-white rounded-[1.5rem] font-black text-lg shadow-xl shadow-nestle-blue/30 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 group">
                            <span>Proceed to Payment</span>
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </form>

                    <div class="mt-8 pt-8 border-t border-gray-50 space-y-4">
                        <p class="text-[10px] font-black text-gray-400 text-center uppercase tracking-widest italic">Certified Payment Processing</p>
                        <div class="flex justify-center items-center gap-6 opacity-40 grayscale hover:opacity-100 hover:grayscale-0 transition-all">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" class="h-3" alt="Visa">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" class="h-5" alt="Mastercard">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" class="h-5" alt="Stripe">
                        </div>
                    </div>
                </div>

                <a href="{{ route('retailer.dashboard') }}" class="mt-6 flex items-center justify-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-red-500 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Return to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
