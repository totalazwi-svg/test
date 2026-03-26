<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TenantSuite - SaaS Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .hidden-view { display: none !important; }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .xml-node { transition: all 0.2s; }
        .xml-node:hover { transform: scale(1.02); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .pipeline-card { cursor: grab; }
        .pipeline-card:active { cursor: grabbing; }
        .sidebar-transition { transition: transform 0.3s ease-in-out; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        secondary: '#1E40AF',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Landing Page -->
    <div id="landing-page" class="min-h-screen bg-white">
        <!-- Navbar -->
        <nav class="border-b border-gray-100 sticky top-0 bg-white/80 backdrop-blur-md z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center gap-2">
                        <div class="bg-primary text-white p-1.5 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900">TenantSuite</span>
                    </div>
                    <div class="hidden md:flex space-x-8">
                        <a href="#features" class="text-gray-600 hover:text-primary transition">Features</a>
                        <a href="#pricing" class="text-gray-600 hover:text-primary transition">Pricing</a>
                        <a href="#docs" class="text-gray-600 hover:text-primary transition">Documentation</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button onclick="navigateTo('login-customer')" class="text-gray-600 hover:text-primary font-medium">Sign In</button>
                        <button onclick="navigateTo('signup-customer')" class="bg-primary hover:bg-secondary text-white px-5 py-2.5 rounded-lg font-medium transition shadow-lg shadow-blue-500/30">
                            Start Free Trial
                        </button>
                        <button onclick="navigateTo('login-admin')" class="text-xs text-gray-400 hover:text-gray-600 border border-gray-200 px-3 py-1 rounded">Admin</button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <section class="pt-20 pb-32 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-4 py-1.5 rounded-full text-sm font-medium mb-8">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    Now with LHDN E-Invoice Integration
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6">
                    All-in-one Business OS <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">for Modern Enterprises</span>
                </h1>
                <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-10">
                    Manage CRM, HR, Accounting, and E-Invoices in one secure platform. 
                    Fully compliant with LHDN XML standards. 30-day free trial.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button onclick="navigateTo('signup-customer')" class="bg-primary hover:bg-secondary text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-xl shadow-blue-500/20 flex items-center justify-center gap-2">
                        Get Started Free
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <button class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 px-8 py-4 rounded-xl font-bold text-lg transition flex items-center justify-center gap-2">
                        View Demo
                    </button>
                </div>
                
                <!-- Dashboard Preview -->
                <div class="mt-20 relative mx-auto max-w-5xl">
                    <div class="bg-gray-900 rounded-xl shadow-2xl p-2 ring-1 ring-gray-900/10">
                        <div class="bg-gray-800 rounded-lg overflow-hidden aspect-[16/9] flex items-center justify-center text-gray-500">
                            <div class="text-center">
                                <svg class="w-12 h-12 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                <p>Interactive Dashboard Preview</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section id="features" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900">Everything you need to run your business</h2>
                    <p class="mt-4 text-gray-500">Modular architecture designed for scalability and compliance.</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- CRM -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">CRM</h3>
                        <p class="text-gray-500 text-sm mb-4">Manage contacts, companies, and deals. Visual pipeline and activity tracking.</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Lead Capture Forms
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Email Templates
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                CSV Import/Export
                            </li>
                        </ul>
                    </div>

                    <!-- HR -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">HR Management</h3>
                        <p class="text-gray-500 text-sm mb-4">Employee directory, leave management, and payroll data export.</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Leave Requests
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Department Roles
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Payroll CSV Export
                            </li>
                        </ul>
                    </div>

                    <!-- Accounting -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Accounting</h3>
                        <p class="text-gray-500 text-sm mb-4">Full double-entry bookkeeping, invoicing, and financial reports.</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Journal Entries
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                P&L and Balance Sheet
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                PDF Invoice Gen
                            </li>
                        </ul>
                    </div>

                    <!-- E-Invoice -->
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition ring-2 ring-blue-500 ring-opacity-20">
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">LHDN E-Invoice</h3>
                        <p class="text-gray-500 text-sm mb-4">Automated XML generation and submission to LHDN MyInvois portal.</p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                XML Mapping Engine
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Schema Validation
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Submission Queue
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="text-xl font-bold">TenantSuite</span>
                    </div>
                    <p class="text-gray-400 text-sm">Empowering businesses with integrated management tools and compliant e-invoicing.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>CRM</li>
                        <li>HR</li>
                        <li>Accounting</li>
                        <li>E-Invoice</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li>About Us</li>
                        <li>Careers</li>
                        <li>Legal</li>
                        <li>Contact</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Connect</h4>
                    <div class="flex space-x-4">
                        <div class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Auth Page -->
    <div id="auth-page" class="min-h-screen bg-gray-50 flex items-center justify-center p-4 hidden-view">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden fade-in">
            <div class="p-8">
                <div class="text-center mb-8">
                    <div class="inline-flex bg-blue-100 text-blue-600 p-3 rounded-xl mb-4" id="auth-icon">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900" id="auth-title">Welcome Back</h2>
                    <p class="text-gray-500 mt-2" id="auth-subtitle">Start your 30-day free trial</p>
                </div>

                <form id="auth-form" class="space-y-4">
                    <div id="company-field" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Acme Corp" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="you@example.com" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="••••••••" />
                    </div>
                    
                    <div id="terms-field" class="flex items-center">
                        <input id="terms" type="checkbox" required class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" />
                        <label for="terms" class="ml-2 block text-sm text-gray-500">
                            I agree to the <a href="#" class="text-blue-600 hover:underline">Terms</a> and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold py-3 rounded-lg transition shadow-lg shadow-blue-500/30 flex justify-center items-center" id="auth-submit">
                        Sign In
                    </button>
                </form>

                <div id="google-auth" class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-300"></div></div>
                        <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-500">Or continue with</span></div>
                    </div>
                    <button class="mt-4 w-full flex items-center justify-center gap-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2.5 rounded-lg transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Google
                    </button>
                </div>

                <div class="mt-6 text-center text-sm">
                    <span id="auth-switch-text">Don't have an account?</span>
                    <button onclick="toggleAuthMode()" class="ml-1 text-blue-600 font-medium hover:underline" id="auth-switch-btn">Sign up</button>
                </div>
                <div class="mt-4 text-center">
                    <button onclick="navigateTo('landing')" class="text-gray-500 hover:text-gray-700 text-sm">← Back to Home</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard -->
    <div id="dashboard-page" class="flex h-screen bg-gray-100 overflow-hidden hidden-view">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 transform -translate-x-full lg:translate-x-0 sidebar-transition">
            <div class="h-full flex flex-col">
                <div class="h-16 flex items-center px-6 border-b border-gray-200">
                    <svg class="text-primary mr-2 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="text-lg font-bold text-gray-900">TenantSuite</span>
                </div>
                
                <div class="flex-1 overflow-y-auto py-4">
                    <nav class="px-3 space-y-1" id="nav-menu">
                        <!-- Nav items will be injected here -->
                    </nav>
                </div>

                <div class="p-4 border-t border-gray-200">
                    <div class="flex items-center mb-4">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-primary font-bold text-xs" id="user-avatar">US</div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-700" id="user-name">John Doe</p>
                            <p class="text-xs text-gray-500 capitalize" id="user-role">Customer Account</p>
                        </div>
                    </div>
                    <button onclick="handleLogout()" class="w-full flex items-center px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign Out
                    </button>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 lg:px-8">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="flex-1 flex justify-end items-center space-x-4">
                    <div class="hidden md:flex items-center bg-yellow-50 text-yellow-800 px-3 py-1.5 rounded-full text-xs font-medium border border-yellow-200" id="trial-badge">
                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Trial Ends in 29 Days
                    </div>
                    <button class="p-2 text-gray-400 hover:text-gray-600 relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></div>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-8" id="dashboard-content">
                <!-- Content will be injected here -->
            </main>
        </div>
    </div>

    <script>
        // State Management
        let currentView = 'landing';
        let currentAuthMode = 'login';
        let currentUserRole = 'customer';
        let currentDashboardTab = 'overview';

        // Navigation
        function navigateTo(view) {
            // Hide all views
            document.getElementById('landing-page').classList.add('hidden-view');
            document.getElementById('auth-page').classList.add('hidden-view');
            document.getElementById('dashboard-page').classList.add('hidden-view');
            
            // Show target view
            if (view === 'landing') {
                document.getElementById('landing-page').classList.remove('hidden-view');
                currentView = 'landing';
            } else if (view.includes('login') || view.includes('signup')) {
                document.getElementById('auth-page').classList.remove('hidden-view');
                currentAuthMode = view.includes('login') ? 'login' : 'signup';
                currentUserRole = view.includes('admin') ? 'admin' : 'customer';
                updateAuthPage();
                currentView = 'auth';
            } else if (view === 'dashboard') {
                document.getElementById('dashboard-page').classList.remove('hidden-view');
                currentView = 'dashboard';
                renderDashboard();
            }
        }

        // Auth Page Updates
        function updateAuthPage() {
            const isAdmin = currentUserRole === 'admin';
            const isLogin = currentAuthMode === 'login';
            
            document.getElementById('auth-icon').innerHTML = isAdmin 
                ? '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>'
                : '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
            
            document.getElementById('auth-title').textContent = isLogin ? 'Welcome Back' : 'Create Account';
            document.getElementById('auth-subtitle').textContent = isAdmin ? 'System Administrator Access' : 'Start your 30-day free trial';
            document.getElementById('auth-submit').textContent = isLogin ? 'Sign In' : 'Create Account';
            document.getElementById('company-field').classList.toggle('hidden', isLogin || isAdmin);
            document.getElementById('terms-field').classList.toggle('hidden', isAdmin);
            document.getElementById('google-auth').classList.toggle('hidden', isAdmin);
            document.getElementById('auth-switch-text').textContent = isLogin ? "Don't have an account?" : "Already have an account?";
            document.getElementById('auth-switch-btn').textContent = isLogin ? 'Sign up' : 'Sign in';
        }

        function toggleAuthMode() {
            currentAuthMode = currentAuthMode === 'login' ? 'signup' : 'login';
            updateAuthPage();
        }

        // Auth Form Submit
        document.getElementById('auth-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('auth-submit');
            const originalText = btn.textContent;
            btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            
            setTimeout(() => {
                btn.textContent = originalText;
                navigateTo('dashboard');
            }, 1500);
        });

        // Dashboard
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function handleLogout() {
            navigateTo('landing');
        }

        function renderDashboard() {
            const isAdmin = currentUserRole === 'admin';
            
            // Update user info
            document.getElementById('user-avatar').textContent = isAdmin ? 'AD' : 'US';
            document.getElementById('user-name').textContent = isAdmin ? 'System Admin' : 'John Doe';
            document.getElementById('user-role').textContent = isAdmin ? 'Admin Account' : 'Customer Account';
            document.getElementById('trial-badge').classList.toggle('hidden', isAdmin);
            
            // Render nav menu
            const navItems = isAdmin ? [
                { id: 'overview', label: 'System Overview', icon: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z' },
                { id: 'tenants', label: 'Tenant Management', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' },
                { id: 'users', label: 'User Management', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
                { id: 'logs', label: 'System Logs', icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' },
            ] : [
                { id: 'overview', label: 'Dashboard', icon: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z' },
                { id: 'crm', label: 'CRM', icon: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z' },
                { id: 'hr', label: 'HR', icon: 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z' },
                { id: 'accounting', label: 'Accounting', icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z' },
                { id: 'einvoicing', label: 'E-Invoice', icon: 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z' },
                { id: 'xml-mapping', label: 'LHDN XML Mapper', icon: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z' },
            ];

            let navHTML = '';
            navItems.forEach(item => {
                const active = item.id === currentDashboardTab ? 'bg-blue-50 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900';
                const iconColor = item.id === currentDashboardTab ? 'text-primary' : 'text-gray-400';
                navHTML += `
                    <button onclick="switchDashboardTab('${item.id}')" class="w-full flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors ${active}">
                        <svg class="mr-3 flex-shrink-0 w-5 h-5 ${iconColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${item.icon}"/>
                        </svg>
                        ${item.label}
                    </button>
                `;
            });
            document.getElementById('nav-menu').innerHTML = navHTML;

            // Render content
            renderDashboardContent();
        }

        function switchDashboardTab(tabId) {
            currentDashboardTab = tabId;
            renderDashboard();
        }

        function renderDashboardContent() {
            const content = document.getElementById('dashboard-content');
            const isAdmin = currentUserRole === 'admin';

            switch(currentDashboardTab) {
                case 'overview':
                    content.innerHTML = renderOverview(isAdmin);
                    break;
                case 'crm':
                    content.innerHTML = renderCRM();
                    break;
                case 'hr':
                    content.innerHTML = renderHR();
                    break;
                case 'accounting':
                    content.innerHTML = renderAccounting();
                    break;
                case 'einvoicing':
                    content.innerHTML = renderEInvoicing();
                    break;
                case 'xml-mapping':
                    content.innerHTML = renderXMLMapping();
                    break;
                default:
                    content.innerHTML = renderOverview(isAdmin);
            }
        }

        function renderOverview(isAdmin) {
            if (isAdmin) {
                return `
                    <div class="space-y-6 fade-in">
                        <h1 class="text-2xl font-bold text-gray-900">System Overview</h1>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <p class="text-sm text-gray-500">Active Tenants</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">1,248</p>
                                <p class="text-green-600 text-sm mt-1">+12% this month</p>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <p class="text-sm text-gray-500">Total Revenue (MRR)</p>
                                <p class="text-3xl font-bold text-gray-900 mt-2">$482,900</p>
                                <p class="text-green-600 text-sm mt-1">+5.4% this month</p>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <p class="text-sm text-gray-500">System Health</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">99.9%</p>
                                <p class="text-gray-400 text-sm mt-1">All systems operational</p>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="space-y-4">
                                <div class="flex items-start pb-4 border-b border-gray-100">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-blue-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">New tenant registered: Acme Corp</p>
                                        <p class="text-xs text-gray-500 mt-1">2 hours ago</p>
                                    </div>
                                </div>
                                <div class="flex items-start pb-4 border-b border-gray-100">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-green-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">E-Invoice batch submitted successfully</p>
                                        <p class="text-xs text-gray-500 mt-1">4 hours ago</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-yellow-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">System backup completed</p>
                                        <p class="text-xs text-gray-500 mt-1">6 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                return `
                    <div class="space-y-6 fade-in">
                        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Total Revenue</p>
                                        <p class="text-2xl font-bold text-gray-900 mt-1">$24,500</p>
                                    </div>
                                    <div class="p-3 bg-green-100 rounded-lg text-green-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Active Deals</p>
                                        <p class="text-2xl font-bold text-gray-900 mt-1">18</p>
                                    </div>
                                    <div class="p-3 bg-blue-100 rounded-lg text-blue-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Pending Invoices</p>
                                        <p class="text-2xl font-bold text-gray-900 mt-1">5</p>
                                    </div>
                                    <div class="p-3 bg-orange-100 rounded-lg text-orange-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-500">Employees</p>
                                        <p class="text-2xl font-bold text-gray-900 mt-1">42</p>
                                    </div>
                                    <div class="p-3 bg-purple-100 rounded-lg text-purple-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Activity</h3>
                            <div class="space-y-4">
                                <div class="flex items-start pb-4 border-b border-gray-100">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-blue-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">New invoice generated #INV-2024-001</p>
                                        <p class="text-xs text-gray-500 mt-1">2 hours ago • Accounting Module</p>
                                    </div>
                                </div>
                                <div class="flex items-start pb-4 border-b border-gray-100">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-green-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">New lead captured from website</p>
                                        <p class="text-xs text-gray-500 mt-1">4 hours ago • CRM Module</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="w-2 h-2 mt-2 rounded-full bg-purple-500 mr-4"></div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Employee leave request approved</p>
                                        <p class="text-xs text-gray-500 mt-1">6 hours ago • HR Module</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        function renderCRM() {
            return `
                <div class="space-y-6 fade-in">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <h1 class="text-2xl font-bold text-gray-900">CRM Pipeline</h1>
                        <div class="flex gap-2">
                            <button class="flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                Import CSV
                            </button>
                            <button class="flex items-center px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-secondary shadow-lg shadow-blue-500/30">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                New Deal
                            </button>
                        </div>
                    </div>
                    <div class="flex overflow-x-auto pb-4 gap-4" style="min-height: 400px;">
                        ${['Lead', 'Qualified', 'Proposal', 'Negotiation', 'Closed Won'].map((stage, idx) => `
                            <div class="min-w-[280px] bg-gray-100 rounded-xl p-4 flex flex-col">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-gray-700">${stage}</h3>
                                    <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded-full font-medium">${idx * 2 + 1}</span>
                                </div>
                                <div class="space-y-3 overflow-y-auto flex-1 pr-1">
                                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 pipeline-card hover:shadow-md transition">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">Enterprise</span>
                                            <span class="text-xs text-gray-400">2d ago</span>
                                        </div>
                                        <h4 class="font-bold text-gray-900 mb-1">Acme Corp Expansion</h4>
                                        <p class="text-sm text-gray-500 mb-3">Potential upsell for Q3</p>
                                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                                            <div class="flex -space-x-2">
                                                <div class="w-6 h-6 rounded-full bg-gray-300 border-2 border-white"></div>
                                                <div class="w-6 h-6 rounded-full bg-gray-400 border-2 border-white"></div>
                                            </div>
                                            <span class="text-sm font-bold text-gray-900">$12,500</span>
                                        </div>
                                    </div>
                                </div>
                                <button class="mt-3 w-full py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-200 rounded-lg transition flex items-center justify-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add Deal
                                </button>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function renderHR() {
            return `
                <div class="space-y-6 fade-in">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Employee Directory</h1>
                        <button class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-secondary">Add Employee</button>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave Balance</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-bold">J</div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Jane Cooper</div>
                                                    <div class="text-sm text-gray-500">jane@company.com</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Engineering</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Senior Dev</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">14 Days</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <a href="#" class="text-gray-400 hover:text-gray-600">Export</a>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center text-white font-bold">W</div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">Wade Warren</div>
                                                    <div class="text-sm text-gray-500">wade@company.com</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Marketing</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Manager</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">On Leave</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2 Days</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="#" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                            <a href="#" class="text-gray-400 hover:text-gray-600">Export</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderAccounting() {
            return `
                <div class="space-y-6 fade-in">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
                        <div class="flex gap-2">
                            <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Export CSV</button>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-secondary">Create Invoice</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Total Billed (MTD)</p>
                            <p class="text-2xl font-bold text-gray-900">$45,231.89</p>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Total Paid (MTD)</p>
                            <p class="text-2xl font-bold text-green-600">$32,100.00</p>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                            <p class="text-sm text-gray-500">Outstanding</p>
                            <p class="text-2xl font-bold text-orange-600">$13,131.89</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice #</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-medium text-blue-600">INV-2024-001</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Acme Corp</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">Oct 24, 2023</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">$5,000.00</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <button class="text-gray-400 hover:text-gray-600 mr-2 inline-block">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                            </button>
                                            <button class="text-gray-400 hover:text-gray-600 inline-block">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-medium text-blue-600">INV-2024-002</td>
                                        <td class="px-6 py-4 text-sm text-gray-900">Globex Inc</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">Oct 22, 2023</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">$2,300.00</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <button class="text-gray-400 hover:text-gray-600 mr-2 inline-block">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                            </button>
                                            <button class="text-gray-400 hover:text-gray-600 inline-block">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderEInvoicing() {
            return `
                <div class="space-y-6 fade-in">
                    <div class="flex justify-between items-center">
                        <h1 class="text-2xl font-bold text-gray-900">E-Invoice Submission</h1>
                        <button class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-secondary">Submit Batch to LHDN</button>
                    </div>
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
                        <svg class="text-blue-600 flex-shrink-0 mt-0.5 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <h4 class="font-bold text-blue-900 text-sm">LHDN MyInvois Portal Connection</h4>
                            <p class="text-blue-700 text-sm mt-1">System is connected. Last sync: 10 minutes ago. 3 invoices pending submission.</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">UUID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice Ref</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submission Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">LHDN Status</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-mono text-gray-500">550e8400-e29b...</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">INV-2024-001</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">2023-10-24 10:00</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 flex items-center w-fit gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Validated
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900">View XML</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm font-mono text-gray-500">660f9511-f30c...</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900">INV-2024-002</td>
                                        <td class="px-6 py-4 text-sm text-gray-500">2023-10-24 10:05</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 text-right text-sm font-medium">
                                            <button class="text-blue-600 hover:text-blue-900">View XML</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        }

        function renderXMLMapping() {
            const lhdnFields = [
                { id: 'uuid', label: 'Invoice UUID' },
                { id: 'invoiceNo', label: 'Invoice Number' },
                { id: 'issueDate', label: 'Issue Date' },
                { id: 'payableAmt', label: 'Payable Amount' },
                { id: 'taxAmt', label: 'Tax Amount' },
            ];
            const sourceFields = [
                { id: 'db_id', label: 'Database ID' },
                { id: 'inv_number', label: 'Invoice Number' },
                { id: 'created_at', label: 'Created Date' },
                { id: 'total', label: 'Total Amount' },
                { id: 'tax', label: 'Tax Value' },
            ];

            return `
                <div class="space-y-6 fade-in">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">LHDN XML Mapping Engine</h1>
                            <p class="text-gray-500 text-sm">Map internal database fields to LHDN UBL 2.1 XML schema.</p>
                        </div>
                        <div class="flex gap-2">
                            <button class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Load Template</button>
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-secondary">Validate Schema</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-4 border-b border-gray-200 bg-gray-50">
                                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                                    Internal Data Source
                                </h3>
                            </div>
                            <div class="p-4 space-y-2">
                                ${sourceFields.map(field => `
                                    <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg text-sm font-mono text-gray-700 flex justify-between items-center xml-node">
                                        <span>${field.id}</span>
                                        <span class="text-xs text-gray-400 bg-white px-2 py-0.5 rounded border">${field.label}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-4 border-b border-gray-200 bg-gray-50">
                                <h3 class="font-bold text-gray-700 flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                    LHDN XML Target
                                </h3>
                            </div>
                            <div class="p-4 space-y-3">
                                ${lhdnFields.map(field => `
                                    <div class="p-3 bg-blue-50 border border-blue-100 rounded-lg xml-node">
                                        <label class="block text-xs font-bold text-blue-800 mb-1 uppercase tracking-wide">${field.label}</label>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-blue-400 font-mono">&lt;cbc:${field.label.replace(/\s/g, '')}&gt;</span>
                                            <select class="flex-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 py-1">
                                                <option value="">-- Select Source Field --</option>
                                                ${sourceFields.map(src => `<option value="${src.id}">${src.id} (${src.label})</option>`).join('')}
                                            </select>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-700 overflow-hidden">
                        <div class="bg-gray-800 px-4 py-2 flex justify-between items-center border-b border-gray-700">
                            <span class="text-xs font-mono text-gray-400">preview.xml</span>
                            <button class="text-xs text-blue-400 hover:text-blue-300 font-medium">Copy to Clipboard</button>
                        </div>
                        <pre class="p-4 text-xs md:text-sm font-mono text-green-400 overflow-auto" style="max-height: 200px;">
&lt;?xml version="1.0" encoding="UTF-8"?&gt;
&lt;Invoice xmlns="urn:oasis:names:specification:ubl:schema:xsd:Invoice-2"&gt;
    &lt;cbc:InvoiceUUID&gt;{db_id}&lt;/cbc:InvoiceUUID&gt;
    &lt;cbc:InvoiceNumber&gt;{inv_number}&lt;/cbc:InvoiceNumber&gt;
    &lt;cbc:IssueDate&gt;{created_at}&lt;/cbc:IssueDate&gt;
    &lt;cbc:PayableAmount currencyID="MYR"&gt;{total}&lt;/cbc:PayableAmount&gt;
    &lt;cbc:TaxAmount currencyID="MYR"&gt;{tax}&lt;/cbc:TaxAmount&gt;
&lt;/Invoice&gt;
                        </pre>
                    </div>
                </div>
            `;
        }

        // Initialize
        navigateTo('landing');
    </script>
</body>
</html>

