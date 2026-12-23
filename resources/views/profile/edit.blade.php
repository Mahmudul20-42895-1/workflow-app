<x-layouts.app>
    <x-slot:title>User Profile & Settings</x-slot:title>
    <x-slot:header>Profile</x-slot:header>

    <div class="w-full space-y-8">
        <div class="mb-2">
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight font-['Plus_Jakarta_Sans']">Profile & Settings</h1>
        </div>
        
        <!-- Profile & Employee Information Card -->
        <div class="card-glass p-6 lg:p-8 rounded-3xl border border-slate-800 shadow-xl">
            <div class="flex items-center space-x-3 pb-6 mb-6 border-b border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-teal-500/20 text-teal-400 flex items-center justify-center border border-teal-500/30">
                    <i data-lucide="badge-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Employee Profile Information</h3>
                    <p class="text-xs text-slate-400">Used for headers, schedule records, and export documents</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Account Login Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="employee_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Official Employee Name *</label>
                        <input type="text" id="employee_name" name="employee_name" value="{{ old('employee_name', $profile->employee_name ?? $user->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="job_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Job Title</label>
                        <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $profile->job_title) }}"
                               placeholder="e.g. Senior Shift Supervisor"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="department" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Department</label>
                        <input type="text" id="department" name="department" value="{{ old('department', $profile->department) }}"
                               placeholder="e.g. Operations & Logistics"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="company_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Company Name</label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $profile->company_name) }}"
                               placeholder="e.g. Apex Global Operations"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address</label>
                        <input type="text" disabled value="{{ $user->email }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-950/60 border border-slate-800 text-slate-400 text-sm cursor-not-allowed">
                        <span class="text-[11px] text-slate-400">Email is unique and serves as your tenant ID.</span>
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 hover:from-teal-400 hover:to-cyan-500 text-white font-semibold text-sm shadow-lg shadow-teal-500/20 transition-all">
                        Save Profile Details
                    </button>
                </div>
            </form>
        </div>

        <!-- Security & Password Card -->
        <div class="card-glass p-6 lg:p-8 rounded-3xl border border-slate-800 shadow-xl">
            <div class="flex items-center space-x-3 pb-6 mb-6 border-b border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center border border-cyan-500/30">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white">Security & Password</h3>
                    <p class="text-xs text-slate-400">Ensure your account uses a strong and unique password</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Current Password *</label>
                        <input type="password" id="current_password" name="current_password" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">New Password *</label>
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Confirm New Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="w-full px-4 py-2.5 rounded-xl bg-navy-900 border border-slate-700 text-white text-sm focus:ring-2 focus:ring-teal-500/50 focus:border-teal-500">
                    </div>
                </div>

                <div class="flex justify-end pt-3">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-sm transition-all border border-slate-700">
                        Update Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.app>
