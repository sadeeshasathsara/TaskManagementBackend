<x-guest-layout>
    <div x-data="{
        companies: {{ Js::from($companies ?? []) }},
        selectedCompany: '{{ old('company_id', '') }}',
        selectedBranch: '{{ old('branch_id', '') }}',
        branches: [],
        showPassword: false,
        isSubmitting: false,
        updateBranches() {
            const comp = this.companies.find(c => c.id == this.selectedCompany);
            this.branches = comp && comp.branches ? comp.branches : [];
            if (!this.branches.find(b => b.id == this.selectedBranch)) {
                this.selectedBranch = '';
            }
        }
    }" x-init="if (selectedCompany) updateBranches()" class="min-h-screen w-full flex flex-col lg:flex-row bg-[#16bcc9] overflow-x-hidden font-sans selection:bg-[#12a5b3] selection:text-white">

        <!-- left hero -->

        <div class="w-full lg:w-[42%] xl:w-[40%] flex flex-col justify-between p-8 sm:p-12 lg:p-16 xl:p-20 text-white shrink-0">
            

            <!-- Hero Headline & Description -->
            <div class="my-10 lg:my-auto max-w-lg">
                <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-black text-white tracking-tight leading-[1.12]">
                    Streamline Your<br>
                    <span class="text-[#ffc727] drop-shadow-sm">Service Operations</span>
                </h1>
                <p class="mt-6 text-white/90 text-sm sm:text-base leading-relaxed font-normal max-w-md">
                    Empowering modern service teams with intelligent job tracking, inventory control, and complete repair lifecycle management.
                </p>
            </div>

          
            <div class="hidden lg:block text-xs text-white/70 font-medium">
                &copy; {{ date('Y') }} {{ config('app.name', 'ServicePro') }}. All rights reserved.
            </div>
        </div>

        <!-- RIGHT LOGIN PANEL -->
        <div class="w-full lg:w-[58%] xl:w-[60%] bg-white min-h-[620px] lg:min-h-screen rounded-t-[38px] sm:rounded-t-[48px] lg:rounded-t-none lg:rounded-l-[54px] xl:rounded-l-[64px] shadow-2xl flex flex-col justify-between p-6 sm:p-10 lg:p-14 xl:p-16 transition-all duration-300">
            
            <div class="w-full max-w-[420px] mx-auto my-auto py-4 sm:py-6">
                <!-- Header -->
                <div class="text-center mb-8 sm:mb-9">
                    <h2 class="text-2xl sm:text-[28px] lg:text-[32px] font-black text-gray-900 tracking-tight leading-snug">
                        Welcome to SM<br>
                        <span>ServicePro!</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-400 mt-2 font-medium">
                        Please Login to your Account
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Form Errors Banner -->
                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-xl bg-red-50/90 border border-red-200 text-xs text-red-700 animate-fadeIn">
                        <div class="flex items-center gap-1.5 font-semibold text-red-800 mb-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>Authentication failed</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-[11px] text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" @submit="isSubmitting = true" class="space-y-5">
                    @csrf

                    <!-- Multi-Company Select  -->
                    @if(isset($companies) && count($companies) > 0)
                        <div>
                            <label for="company_id" class="block text-xs font-semibold text-gray-500 mb-1">
                                {{ __('Company') }}
                            </label>
                            <div class="relative">
                                <select id="company_id" 
                                        name="company_id" 
                                        x-model="selectedCompany" 
                                        @change="updateBranches()"
                                        class="block w-full border-0 border-b border-gray-300 bg-transparent px-0 py-2 text-xs sm:text-sm text-gray-800 focus:outline-none focus:border-[#16bcc9] focus:ring-0 transition duration-150 cursor-pointer">
                                    <option value="">-- Select Company (or Super Admin) --</option>
                                    <template x-for="company in companies" :key="company.id">
                                        <option :value="company.id" 
                                                x-text="company.name + ' (' + company.code + ')'" 
                                                :selected="company.id == selectedCompany"></option>
                                    </template>
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('company_id')" class="mt-1" />
                        </div>

                        <!-- Dynamic Branch Select -->
                        <div x-show="branches.length > 0" 
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-cloak>
                            <label for="branch_id" class="block text-xs font-semibold text-gray-500 mb-1">
                                {{ __('Assigned Branch') }}
                            </label>
                            <div class="relative">
                                <select id="branch_id" 
                                        name="branch_id" 
                                        x-model="selectedBranch"
                                        class="block w-full border-0 border-b border-gray-300 bg-transparent px-0 py-2 text-xs sm:text-sm text-gray-800 focus:outline-none focus:border-[#16bcc9] focus:ring-0 transition duration-150 cursor-pointer">
                                    <option value="">-- Select Branch --</option>
                                    <template x-for="branch in branches" :key="branch.id">
                                        <option :value="branch.id" 
                                                x-text="branch.name" 
                                                :selected="branch.id == selectedBranch"></option>
                                    </template>
                                </select>
                            </div>
                            <x-input-error :messages="$errors->get('branch_id')" class="mt-1" />
                        </div>
                    @endif

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-500 mb-1">
                            {{ __('Email') }}
                        </label>
                        <div class="relative">
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username" 
                                   placeholder="@gmail.com"
                                   class="block w-full border-0 border-b border-gray-300 bg-transparent px-0 py-2.5 text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#16bcc9] focus:ring-0 transition duration-150 @error('email') border-red-400 @enderror">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-500 mb-1">
                            {{ __('Password') }}
                        </label>
                        <div class="relative">
                            <input id="password" 
                                   :type="showPassword ? 'text' : 'password'" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password" 
                                   placeholder="password123"
                                   class="block w-full border-0 border-b border-gray-300 bg-transparent px-0 pr-8 py-2.5 text-xs sm:text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#16bcc9] focus:ring-0 transition duration-150 @error('password') border-red-400 @enderror">
                            
                            <!-- Eye Toggle Button -->
                            <button type="button" 
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-1 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none cursor-pointer"
                                    title="Toggle password visibility"
                                    tabindex="-1">
                                <i class="fa-regular text-sm" :class="showPassword ? 'fa-eye-slash text-[#16bcc9]' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Remember Password & Forgot Password Row -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                            <input id="remember_me" 
                                   type="checkbox" 
                                   name="remember" 
                                   class="w-4 h-4 rounded border-gray-300 text-[#16bcc9] focus:ring-[#16bcc9] transition duration-150">
                            <span class="ms-2 text-xs text-gray-500">{{ __('Remember password') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" 
                               class="text-xs font-semibold text-[#16bcc9] hover:text-[#129fa9] transition">
                                {{ __('Forgot Password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <div class="pt-3">
                        <button type="submit" 
                                :disabled="isSubmitting"
                                class="w-full flex items-center justify-center py-3 px-6 text-sm sm:text-base font-semibold text-white rounded-full bg-[#16bcc9] hover:bg-[#13a8b6] active:scale-[0.99] shadow-lg shadow-[#16bcc9]/30 hover:shadow-[#16bcc9]/40 focus:outline-none focus:ring-2 focus:ring-[#16bcc9] focus:ring-offset-2 disabled:opacity-75 disabled:cursor-not-allowed transition duration-200 cursor-pointer">
                            <template x-if="!isSubmitting">
                                <span>{{ __('Login') }}</span>
                            </template>
                            <template x-if="isSubmitting">
                                <span class="flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-circle-notch fa-spin text-sm"></i>
                                    <span>{{ __('Signing in...') }}</span>
                                </span>
                            </template>
                        </button>
                    </div>
                </form>

                <!--Powered By Section -->
                <div class="mt-8 text-center">
                    <p class="text-[10px] font-bold tracking-widest text-gray-400 uppercase">
                        POWERED BY ERAV TECHNOLOGIES
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
