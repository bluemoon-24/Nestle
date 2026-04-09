<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ config('app.name', 'Nestlé NDRC - Premium Distribution Platform') }}</title>
    <meta name="description" content="Nestlé Direct Retail Channel - Digital information layer targeting visibility and granular analytics within the supply chain." />
    
    <!-- PWA & Mobile Optimization -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0085C3">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nestle-brown': '#63513D',
                        'nestle-blue': '#0085C3',
                        'nestle-bg': '#F8F7F5',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; scroll-behavior: smooth; }
        
        .hero-pattern {
            background-image: radial-gradient(circle at 2px 2px, rgba(0, 133, 195, 0.05) 1px, transparent 0);
            background-size: 32px 32px;
        }

        .blob-1 {
            background: linear-gradient(135deg, rgba(0,133,195,0.4), rgba(99,81,61,0.2));
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            animation: blob-bounce 10s infinite alternate ease-in-out;
        }

        
        
        .blob-2 {
            background: linear-gradient(135deg, rgba(248,247,245,0.4), rgba(0,133,195,0.3));
            border-radius: 60% 40% 30% 70% / 50% 60% 40% 50%;
            animation: blob-bounce 12s infinite alternate-reverse ease-in-out;
        }

        @keyframes blob-bounce {
            0% { transform: scale(1) translate(0, 0) rotate(0deg); }
            50% { transform: scale(1.1) translate(20px, -20px) rotate(10deg); }
            100% { transform: scale(0.9) translate(-20px, 20px) rotate(-10deg); }
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        }

        .chart-bar {
            transform-origin: bottom;
            animation: grow-bar 1.5s ease-out forwards;
        }

        @keyframes grow-bar {
            0% { transform: scaleY(0); }
            100% { transform: scaleY(1); }
        }
    </style>
</head>
<body class="bg-nestle-bg text-gray-900 overflow-x-hidden antialiased" x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
    
    <!-- Background Elements -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-0 left-[-10%] w-[60vw] h-[60vh] blob-1 blur-[80px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vh] blob-2 blur-[80px]"></div>
        <div class="absolute inset-0 hero-pattern"></div>
    </div>

    <!-- Enhanced Navbar -->
    <nav :class="{'glass-nav border-b border-gray-200/50 shadow-sm': scrolled, 'bg-transparent border-transparent': !scrolled}" class="fixed w-full z-50 transition-all duration-300 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center h-20 sm:h-24">
            <!-- Nestlé NDRC Logo -->
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b1/Nestl%C3%A9_Logo.svg" alt="Nestlé Logo" class="h-8 sm:h-10 text-nestle-blue hue-rotate-180 brightness-0 invert-[35%] sepia-[100%] saturate-[1000%] hue-rotate-[180deg]">
                <div class="h-6 w-px bg-gray-300 ml-2 hidden sm:block"></div>
                <span class="text-xl sm:text-2xl font-black tracking-tighter uppercase hidden sm:block text-gray-800">NDRC Platform</span>
            </div>
            
            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-8">
                <a href="#analytics" class="text-sm font-black text-gray-600 hover:text-nestle-blue transition-colors uppercase tracking-widest">Insights & Analytics</a>
                <a href="#capabilities" class="text-sm font-black text-gray-600 hover:text-nestle-blue transition-colors uppercase tracking-widest">Features</a>
                <div class="h-6 w-px bg-gray-200"></div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-nestle-blue border-b-2 border-nestle-blue pb-1">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">Sign In</a>
                    <a href="{{ route('register') }}" class="bg-nestle-blue text-white px-6 py-2.5 rounded-full text-sm font-black shadow-lg shadow-nestle-blue/20 hover:scale-105 hover:bg-blue-600 transition-all uppercase tracking-wider">
                        Join Network
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex md:hidden items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 -mr-2 text-gray-800 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-collapse x-cloak class="md:hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-xl border-b border-gray-100 shadow-2xl px-4 py-6 flex flex-col gap-4">
            <a href="#analytics" @click="mobileMenuOpen = false" class="text-lg font-black text-gray-900 p-4 bg-gray-50 rounded-2xl">High-Level Analytics</a>
            <a href="#capabilities" @click="mobileMenuOpen = false" class="text-lg font-black text-gray-900 p-4 bg-gray-50 rounded-2xl">Network Capabilities</a>
            <div class="h-px w-full bg-gray-100 my-2"></div>
            @auth
                <a href="{{ url('/dashboard') }}" class="w-full text-center bg-nestle-blue text-white px-6 py-4 rounded-full text-lg font-black shadow-lg">Access Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="w-full text-center bg-white border-2 border-gray-100 text-gray-900 px-6 py-4 rounded-full text-lg font-black shadow-sm">Sign In</a>
                <a href="{{ route('register') }}" class="w-full text-center bg-nestle-blue text-white px-6 py-4 rounded-full text-lg font-black shadow-xl uppercase tracking-wider">Join Network</a>
            @endauth
        </div>
    </nav>

    <!-- Visual Hero Section with Insights -->
    <main class="relative z-10 pt-32 lg:pt-48 pb-16 flex flex-col lg:flex-row items-center justify-between max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-[90vh] gap-12">
        <div class="w-full lg:w-1/2 flex flex-col justify-center text-center lg:text-left">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-nestle-blue/10 border border-nestle-blue/20 text-nestle-blue mb-8 mx-auto lg:mx-0 w-max">
                <span class="w-2.5 h-2.5 rounded-full bg-nestle-blue animate-pulse"></span>
                <span class="text-xs font-black uppercase tracking-[0.15em]">Digital Information Layer</span>
            </div>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black tracking-tighter text-gray-900 mb-6 leading-[1.05]">
                Bridging the <br/>
                <span class="text-nestle-blue">Last Mile</span> Gap.
            </h1>
            
            <p class="text-lg sm:text-xl font-medium text-gray-600 mb-10 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                Operating effortlessly alongside your current supply operations. We don't alter physical flow—we alter data flow to secure complete operational transparency and aggressive market analytics.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 sm:py-5 rounded-full bg-nestle-blue text-white font-black text-lg shadow-xl shadow-nestle-blue/30 hover:-translate-y-1 transition-all">
                    Onboard Partner
                </a>
                <a href="#analytics" class="w-full sm:w-auto px-8 py-4 sm:py-5 rounded-full bg-white text-gray-900 font-black text-lg shadow-md border border-gray-100 hover:-translate-y-1 transition-all flex items-center justify-center gap-2 group">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-nestle-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Explore Insights
                </a>
            </div>
        </div>
        
        <!-- Hero Graphic: Dashboard Representation -->
        <div class="w-full lg:w-1/2 relative lg:h-[600px] flex items-center">
            <div class="absolute inset-0 bg-gradient-to-tr from-nestle-blue/20 to-transparent blur-3xl rounded-full"></div>
            <div class="glass-card rounded-[2.5rem] w-full p-8 relative overflow-hidden transform lg:rotate-3 shadow-2xl border-white hover:rotate-0 transition-transform duration-500">
                <!-- Abstract Dashboard UI -->
                <div class="flex items-center justify-between mb-8">
                    <div class="space-y-1">
                        <div class="h-3 w-24 bg-gray-200 rounded-full"></div>
                        <div class="h-6 w-48 bg-gray-800 rounded-full"></div>
                    </div>
                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-black text-xs">+14%</div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-50 rounded-2xl p-4">
                        <div class="h-2 w-16 bg-gray-300 rounded mb-4"></div>
                        <div class="text-3xl font-black text-nestle-blue mb-1">9.4k</div>
                        <div class="text-xs font-bold text-gray-400">SKU Velocity</div>
                    </div>
                    <div class="bg-gray-50 rounded-2xl p-4">
                        <div class="h-2 w-16 bg-gray-300 rounded mb-4"></div>
                        <div class="text-3xl font-black text-nestle-brown mb-1">84%</div>
                        <div class="text-xs font-bold text-gray-400">Demand Coverage</div>
                    </div>
                </div>

                <!-- Abstract Chart -->
                <div class="flex items-end justify-between h-32 gap-2 border-b-2 border-gray-100 pb-2">
                    <div class="w-full bg-gray-100 rounded-t-sm h-[30%] chart-bar" style="animation-delay: 0.1s"></div>
                    <div class="w-full bg-gray-200 rounded-t-sm h-[40%] chart-bar" style="animation-delay: 0.2s"></div>
                    <div class="w-full bg-nestle-blue rounded-t-sm h-[70%] chart-bar" style="animation-delay: 0.3s; position: relative">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] font-black px-2 py-1 rounded shadow-lg">Peak</div>
                    </div>
                    <div class="w-full bg-gray-100 rounded-t-sm h-[50%] chart-bar" style="animation-delay: 0.4s"></div>
                    <div class="w-full bg-nestle-blue/60 rounded-t-sm h-[85%] chart-bar" style="animation-delay: 0.5s"></div>
                    <div class="w-full bg-gray-200 rounded-t-sm h-[60%] chart-bar" style="animation-delay: 0.6s"></div>
                </div>
                <div class="mt-4 flex justify-center gap-2">
                    <span class="px-3 py-1 bg-white border border-gray-100 shadow-sm rounded-full text-xs font-black text-gray-600">Real-Time Data Feed Active</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Deep Analytics Section requested by user -->
    <section id="analytics" class="relative z-10 py-24 bg-white border-y border-gray-100 overflow-hidden">
        <!-- Background Nestle Logo watermark -->
        <div class="absolute -right-1/4 top-1/2 -translate-y-1/2 opacity-[0.02] pointer-events-none">
            <img src="https://upload.wikimedia.org/wikipedia/commons/b/b1/Nestl%C3%A9_Logo.svg" alt="" class="w-[800px]">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-20 max-w-3xl mx-auto">
                <h2 class="text-sm font-black text-nestle-blue tracking-[0.2em] uppercase mb-4">Precision Intelligence</h2>
                <h3 class="text-4xl sm:text-5xl font-black text-gray-900 tracking-tight leading-tight">Advanced Platform Analytics</h3>
                <p class="mt-6 text-xl text-gray-500 font-medium">Transform localized commerce into predictive supply management. The NDRC doesn't just manage orders—it reads the market.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Retail Consumption Proxy Analysis -->
                <div class="bg-nestle-bg rounded-[2rem] p-8 sm:p-10 hover:shadow-2xl transition-all border border-gray-100 group">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-8 shadow-sm group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-nestle-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 mb-4">Retail Consumption Proxy Analysis</h4>
                    <p class="text-gray-600 leading-relaxed font-medium">
                        Infer true consumer demand directly from retailer ordering patterns. Easily identify dominant regional preferences, top-performing pack sizes, and intercept emerging product trends dynamically.
                    </p>
                </div>

                <!-- Market demand visibility -->
                <div class="bg-nestle-bg rounded-[2rem] p-8 sm:p-10 hover:shadow-2xl transition-all border border-gray-100 group shadow-lg ring-1 ring-nestle-blue/10">
                    <div class="w-16 h-16 bg-nestle-blue text-white rounded-2xl flex items-center justify-center mb-8 shadow-md shadow-nestle-blue/20 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 mb-4">Market Demand Visibility</h4>
                    <p class="text-gray-600 leading-relaxed font-medium">
                        Absolute structural visibility into fast-moving Nestlé products. Anticipate seasonal demand spikes instantly and track trending SKUs filtered strictly by rural or urban territories.
                    </p>
                </div>

                <!-- Retailer Analytics -->
                <div class="bg-nestle-bg rounded-[2rem] p-8 sm:p-10 hover:shadow-2xl transition-all border border-gray-100 group">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mb-8 shadow-sm group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-nestle-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 mb-4">Retailer Intelligence</h4>
                    <p class="text-gray-600 leading-relaxed font-medium">
                        Equips ground-level retailers with the tools to track historical personal sales data. Automatically measures product sales velocities and maps out monthly volume trends to encourage business growth alongside Nestlé.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- Structural Features Map -->
    <section id="capabilities" class="relative z-10 py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900 rounded-[3rem] p-8 md:p-16 overflow-hidden relative shadow-2xl">
                <!-- Inner glow -->
                <div class="absolute right-0 top-0 w-[500px] h-[500px] bg-nestle-blue/20 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute left-0 bottom-0 w-[500px] h-[500px] bg-nestle-brown/20 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 relative z-10">
                    <div class="text-white space-y-8">
                        <h2 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight">Comprehensive Infrastructure Hierarchy</h2>
                        <p class="text-gray-400 font-medium text-lg lg:max-w-md">The NDRC establishes a streamlined framework designed explicitly for multi-tiered distribution optimization.</p>
                        
                        <div class="space-y-6 pt-6">
                            <div class="border-l-4 border-nestle-blue pl-6 hover:-translate-x-2 transition-transform">
                                <h4 class="font-black text-xl mb-2 text-white flex items-center gap-3">
                                    <span class="bg-nestle-blue/20 text-nestle-blue text-xs px-2 py-1 rounded w-max tracking-widest uppercase">Smart Feature</span>
                                    Order Recommendations
                                </h4>
                                <p class="text-gray-400">Suggests ideal reorder quantities immediately based on past sales history, unsold stock limits, and upcoming expiry risks avoiding immense product wastage.</p>
                            </div>
                            <div class="border-l-4 border-yellow-500 pl-6 hover:-translate-x-2 transition-transform">
                                <h4 class="font-black text-xl mb-2 text-white flex items-center gap-3">
                                    <span class="bg-yellow-500/20 text-yellow-500 text-xs px-2 py-1 rounded w-max tracking-widest uppercase">Sync Tool</span>
                                    Distribution Priority Setup
                                </h4>
                                <p class="text-gray-400">Evaluates high demand zones autonomously mapping out critical stock-out risks across all wholesalers—assisting heavily in prioritizing manual dispatch routing.</p>
                            </div>
                            <div class="border-l-4 border-green-500 pl-6 hover:-translate-x-2 transition-transform">
                                <h4 class="font-black text-xl mb-2 text-white flex items-center gap-3">
                                    <span class="bg-green-500/20 text-green-500 text-xs px-2 py-1 rounded w-max tracking-widest uppercase">Global View</span>
                                    Central Warehouse Oversight
                                </h4>
                                <p class="text-gray-400">Main hub transparently displays total available centralized stock-in-hand and calculated reserve barriers, securely shared downward with verified regional distributors.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative flex items-center justify-center">
                        <div class="w-full max-w-sm mx-auto aspect-[9/16] bg-black/40 border border-white/10 rounded-[3rem] p-4 shadow-2xl relative">
                            <!-- Mobile mock -->
                            <div class="w-full h-full bg-nestle-bg rounded-[2rem] overflow-hidden flex flex-col pt-8">
                                <div class="px-6 pb-6">
                                    <div class="h-6 w-32 bg-gray-200 rounded-full mb-8"></div>
                                    <div class="w-full bg-white rounded-3xl p-6 shadow-sm border border-gray-100 mb-4 hover:shadow-lg transition-transform hover:-translate-y-1">
                                        <div class="h-10 w-10 bg-nestle-blue/10 rounded-full mb-4 flex items-center justify-center"><svg class="w-5 h-5 text-nestle-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg></div>
                                        <div class="h-4 w-24 bg-gray-800 rounded mb-2"></div>
                                        <div class="h-3 w-40 bg-gray-300 rounded"></div>
                                    </div>
                                    <div class="w-full bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-transform hover:-translate-y-1">
                                        <div class="h-10 w-10 bg-nestle-brown/10 mb-4 rounded-full flex items-center justify-center"><svg class="w-5 h-5 text-nestle-brown" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg></div>
                                        <div class="h-4 w-24 bg-gray-800 rounded mb-2"></div>
                                        <div class="h-3 w-40 bg-gray-300 rounded"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute -left-8 top-1/4 bg-white text-gray-900 rounded-2xl p-4 shadow-xl border border-gray-100 w-48 animate-pulse shadow-nestle-blue/20">
                                <p class="text-xs font-black uppercase text-nestle-blue">PWA Native</p>
                                <p class="text-[10px] font-bold text-gray-400 mt-1">Cross-device Responsive</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 pt-16 pb-8 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center gap-3 mb-6">
                <!-- Central Official Logo in Header -->
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/b1/Nestl%C3%A9_Logo.svg" alt="Nestlé Logo" class="h-8 grayscale opacity-50 text-gray-400">
                <div class="h-6 w-px bg-gray-200"></div>
                <span class="text-lg font-black tracking-tighter uppercase sm:block text-gray-400">NDRC System</span>
            </div>
            <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-4">
                Designed & Developed for Nestlé Lanka PLC | Information & Analytics Layer
            </p>
            <p class="text-gray-400 text-[10px] font-medium max-w-xl mx-auto">
                © {{ date('Y') }} Nestlé. All Rights Reserved. This portal is strictly for authorized distributor and retail access. Do not distribute access links externally. All analytics subject to automated synchronization standards.
            </p>
        </div>
    </footer>

    <!-- Service Worker Registration for PWA -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(registration => {});
            });
        }
    </script>
</body>
</html>
