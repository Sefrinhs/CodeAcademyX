<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 flex items-center justify-center px-4">
        <div class="max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 bg-slate-900/80 rounded-3xl shadow-2xl overflow-hidden border border-slate-800">

            {{-- LEFT: FORM REGISTER --}}
            <div class="px-8 py-10 md:px-10 md:py-12 flex flex-col justify-center">

                <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2">
                    Create Account
                </h1>
                <p class="text-sm text-slate-300 mb-8">
                    Join us and start your learning journey today.
                </p>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-slate-200" />
                        <x-text-input id="name"
                                      class="block mt-2 w-full bg-slate-900/80 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl"
                                      type="text"
                                      name="name"
                                      :value="old('name')"
                                      required
                                      autofocus
                                      autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Email --}}
                    <div>
                        <x-input-label for="email" :value="__('Email address')" class="text-slate-200" />
                        <x-text-input id="email"
                                      class="block mt-2 w-full bg-slate-900/80 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl"
                                      type="email"
                                      name="email"
                                      :value="old('email')"
                                      required
                                      autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-slate-200" />
                        <x-text-input id="password"
                                      class="block mt-2 w-full bg-slate-900/80 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl"
                                      type="password"
                                      name="password"
                                      required
                                      autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-200" />
                        <x-text-input id="password_confirmation"
                                      class="block mt-2 w-full bg-slate-900/80 border-slate-700 text-slate-100 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl"
                                      type="password"
                                      name="password_confirmation"
                                      required
                                      autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    {{-- Register Button --}}
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-500 hover:bg-indigo-600 text-sm font-semibold text-white rounded-xl shadow-lg shadow-indigo-500/30 transition">
                            Create Account
                        </button>
                    </div>

                    {{-- Divider --}}
                    <div class="flex items-center gap-3">
                        <span class="h-px flex-1 bg-slate-700"></span>
                        <span class="text-xs uppercase tracking-wide text-slate-400">or continue with</span>
                        <span class="h-px flex-1 bg-slate-700"></span>
                    </div>

                    {{-- GOOGLE LOGIN BUTTON --}}
                    <div class="flex flex-col gap-3">
                        <a href="{{ route('auth.google.redirect') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-slate-900/80 border border-slate-600 rounded-xl shadow-sm hover:bg-slate-800 transition">

                           {{-- Perbaiki path image jika di login page juga broken, tapi kita ikutin login page dulu --}}
                            <img src="{{ asset('CodeLogin.jpg') }}"
                                 alt="Google Logo" class="w-5 h-5 me-2 rounded-full">

                            <span class="text-slate-100 text-sm font-medium">
                                Daftar dengan Google
                            </span>
                        </a>
                    </div>

                    {{-- Login Link --}}
                    <div class="pt-2 text-center text-xs text-slate-300">
                        <span>Already have an account?</span>
                        <a href="{{ route('login') }}"
                           class="ml-1 font-medium text-indigo-300 hover:text-indigo-200">
                            Log in
                        </a>
                    </div>

                    {{-- Instructor Link --}}
                    <div class="text-center border-t border-slate-800 pt-3 mt-4">
                        <a href="{{ route('instructor.apply') }}"
                           class="text-xs text-slate-400 hover:text-slate-200 transition flex items-center justify-center gap-2">
                           <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-mortarboard-fill" viewBox="0 0 16 16">
                             <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1-1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/>
                             <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466 4.176 9.032Z"/>
                           </svg>
                           <span>Want to teach? Register as Instructor</span>
                        </a>
                    </div>
                </form>
            </div>

            {{-- RIGHT: ILLUSTRATION AREA --}}
            <div class="hidden md:block relative">
                <img src="{{ asset('images/CodeLogin - Copy.jpg') }}"
                     alt="Hero Illustration"
                     class="w-full h-full object-cover">

                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-slate-900/10"></div>

                <div class="absolute bottom-6 left-8 text-slate-100 text-xs">
                    <div class="font-semibold mb-1">CodeAkademyX</div>
                    <div class="text-slate-200/80">Shape your future with code.</div>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>
