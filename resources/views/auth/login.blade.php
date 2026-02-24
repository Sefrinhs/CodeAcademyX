<x-guest-layout>
    {{-- Custom Animations Style --}}
    <style>
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translate3d(0, -20px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animation-delay-100 { animation-delay: 0.1s; }
        .animation-delay-200 { animation-delay: 0.2s; }
        .animation-delay-300 { animation-delay: 0.3s; }
    </style>

    <div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 font-sans">
        
        {{-- Main Card --}}
        <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200 animate-fade-in-down">

            {{-- LEFT: FORM LOGIN --}}
            <div class="px-8 py-12 md:px-12 md:py-16 flex flex-col justify-center order-2 md:order-1">

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <div class="animate-fade-in-up animation-delay-100">
                    <h1 class="text-3xl font-bold tracking-tight text-slate-900 mb-2">
                        Welcome Back
                    </h1>
                    <p class="text-slate-500 mb-8 text-sm leading-relaxed">
                        Please enter your details to sign in to your account.
                    </p>

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <x-input-label for="email" :value="__('Email Address')" class="text-slate-700 font-semibold text-xs uppercase tracking-wide mb-1" />
                            <x-text-input id="email"
                                          class="block w-full bg-white border-slate-300 text-slate-900 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg px-4 py-2.5 shadow-sm transition-colors"
                                          type="email"
                                          name="email"
                                          :value="old('email')"
                                          required
                                          autofocus
                                          autocomplete="username"
                                          placeholder="name@company.com" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        {{-- Password --}}
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <x-input-label for="password" :value="__('Password')" class="text-slate-700 font-semibold text-xs uppercase tracking-wide" />
                            </div>

                            <x-text-input id="password"
                                          class="block w-full bg-white border-slate-300 text-slate-900 focus:border-indigo-600 focus:ring-indigo-600 rounded-lg px-4 py-2.5 shadow-sm transition-colors"
                                          type="password"
                                          name="password"
                                          required
                                          autocomplete="current-password"
                                          placeholder="••••••••" />
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        {{-- Remember Me & Forgot Password --}}
                        <div class="flex items-center justify-between">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input id="remember_me" type="checkbox"
                                       class="rounded border-slate-300 text-indigo-700 shadow-sm focus:ring-indigo-600"
                                       name="remember">
                                <span class="ms-2 text-sm text-slate-600 font-medium">{{ __('Remember me') }}</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a class="text-sm text-indigo-700 hover:text-indigo-900 font-semibold transition-colors"
                                   href="{{ route('password.request') }}">
                                    {{ __('Forgot Password?') }}
                                </a>
                            @endif
                        </div>

                        {{-- Login Button --}}
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-slate-900 hover:bg-slate-800 text-sm font-bold text-white uppercase tracking-wide rounded-lg shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900">
                            Log In
                        </button>
                    </form>

                    {{-- Divider --}}
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-3 bg-white text-slate-400 font-medium">OR CONTINUE WITH</span>
                        </div>
                    </div>

                    {{-- GOOGLE LOGIN --}}
                    <div>
                        <a href="{{ route('auth.google.redirect') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-white border border-slate-300 rounded-lg shadow-sm text-slate-700 text-sm font-semibold hover:bg-slate-50 hover:text-slate-900 transition-all duration-200">
                            <svg class="h-5 w-5 mr-3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            Google
                        </a>
                    </div>
                    
                    {{-- Register Link --}}
                    <div class="mt-8 text-center text-sm text-slate-500">
                        New to CodeAkademyX?
                        <a href="{{ route('register') }}"
                           class="font-semibold text-indigo-700 hover:text-indigo-900 transition-colors">
                            Create an account
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIGHT: ILLUSTRATION AREA --}}
            <div class="hidden md:block relative order-1 md:order-2 bg-slate-100">
                <img src="{{ asset('images/CodeLogin - Copy.jpg') }}"
                     alt="Login Illustration"
                     class="w-full h-full object-cover grayscale opacity-90 transition-all duration-700 hover:grayscale-0">
                
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-slate-900/20 to-transparent"></div>
                
                <div class="absolute bottom-10 left-10 right-10 text-white animate-fade-in-up animation-delay-200">
                    <div class="inline-block px-3 py-1 mb-4 border border-white/30 rounded-full bg-white/10 backdrop-blur-md text-xs font-medium tracking-wider uppercase">
                        Enterprise Edition
                    </div>
                    <h3 class="text-3xl font-bold mb-3 leading-tight text-white drop-shadow-sm">
                        Elevate Your Engineering Standards
                    </h3>
                    <p class="text-slate-200 text-sm leading-relaxed max-w-sm">
                        Access premium courses, certifications, and a community of elite developers.
                    </p>
                </div>
            </div>

        </div>
    </div></x-guest-layout>
