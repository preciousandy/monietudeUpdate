<div class="p-4 lg:p-8 max-w-4xl mx-auto space-y-6" x-data="{ showUploadModal: false, showDeleteModal: false }">
    <x-loading-spinner wire:target="deleteAccount, photo, handleUpload" />

    <!-- Profile Hero Banner Card -->
    <div class="relative overflow-hidden rounded-3xl p-6 sm:p-8 text-white shadow-xl border border-emerald-500/30"
         style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #059669 100%);">
        <div class="absolute -right-10 -bottom-10 w-44 h-44 bg-emerald-400/15 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row items-center gap-5">
            <div class="relative shrink-0">
                <img
                    src="{{ asset($user->profile_photo) }}"
                    alt="{{ $user->name }}"
                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name ?: 'User') }}&background=059669&color=ffffff&rounded=true&bold=true';"
                    class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover ring-4 ring-white/20 shadow-xl"
                >
                <button
                    type="button"
                    @click="showUploadModal = true"
                    class="bg-white text-emerald-800 hover:bg-emerald-50 absolute -right-2 -bottom-2 h-10 w-10 flex justify-center items-center rounded-2xl shadow-lg border border-slate-200 transition cursor-pointer"
                    title="Change Profile Photo"
                >
                    <span class="fa fa-camera text-sm"></span>
                </button>
            </div>

            <div class="text-center sm:text-left flex-1 min-w-0">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white truncate">{{ $user->name }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-white/15 text-emerald-200 border border-white/20">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        {{ ucfirst($user->kyc_status ?? 'Merchant') }}
                    </span>
                </div>
                <p class="text-sm text-emerald-100/90 mt-1">{{ $user->email }}</p>
                <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs">
                    <span class="px-3 py-1 rounded-xl bg-black/20 border border-white/10 font-mono text-emerald-200">
                        Merchant ID: <strong class="text-white">{{ $user->merchant_id ?? 'N/A' }}</strong>
                    </span>
                    @if($user->company_name)
                        <span class="px-3 py-1 rounded-xl bg-black/20 border border-white/10 font-bold text-white">
                            {{ $user->company_name }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Details Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <span class="fa fa-user"></span>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Personal & Account Details</h3>
                    <p class="text-xs text-slate-500">Registered merchant profile information</p>
                </div>
            </div>

            <a href="{{ route('contact-support') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-extrabold transition">
                <span class="fa fa-pen-to-square"></span>
                <span>Request Edit</span>
            </a>
        </div>

        <div class="p-6 divide-y divide-slate-100 text-sm">
            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">First Name</span>
                <span class="font-bold text-slate-900">{{ $user->first_name ?: '—' }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Last Name</span>
                <span class="font-bold text-slate-900">{{ $user->last_name ?: '—' }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Other Names</span>
                <span class="font-bold text-slate-900">{{ $user?->kyc?->other_names ?? '—' }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Email Address</span>
                <span class="font-bold text-slate-900">{{ $user->email ?? '—' }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Phone Number</span>
                <span class="font-bold text-slate-900 font-mono">{{ $user->phone ?: '—' }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Residential Address</span>
                <span class="font-bold text-slate-900 text-right max-w-sm">{{ $user->kyc?->address ?? ($user->merchantKyb?->address ?? '—') }}</span>
            </div>

            <div class="py-3.5 flex justify-between items-center gap-4">
                <span class="text-slate-500 font-medium">Date of Birth</span>
                <span class="font-bold text-slate-900">{{ $user->kyc?->date_of_birth?->format('d M Y') ?? '—' }}</span>
            </div>
        </div>
    </div>

    <!-- Security & Danger Zone -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="{{ route('profile.change-password') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 flex items-center justify-between hover:border-emerald-300 shadow-sm transition group">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <span class="fa fa-key"></span>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-slate-900 group-hover:text-emerald-700">Change Password</div>
                    <div class="text-xs text-slate-500">Update your login credentials</div>
                </div>
            </div>
            <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600"></span>
        </a>

        <a href="{{ route('profile.change-transfer-pin') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 flex items-center justify-between hover:border-emerald-300 shadow-sm transition group">
            <div class="flex items-center gap-3.5">
                <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <span class="fa fa-lock"></span>
                </div>
                <div>
                    <div class="font-extrabold text-sm text-slate-900 group-hover:text-emerald-700">Change Transaction PIN</div>
                    <div class="text-xs text-slate-500">Update 4-digit payout security PIN</div>
                </div>
            </div>
            <span class="fa fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600"></span>
        </a>
    </div>

    <div class="pt-4 text-center">
        <button
            type="button"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs transition cursor-pointer"
            @click="showDeleteModal = true"
        >
            <span class="fa fa-trash-can"></span>
            <span>Delete Merchant Account</span>
        </button>
    </div>

    {{-- Upload Profile Image Modal --}}
    <div x-show="showUploadModal" x-transition x-cloak class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex justify-center items-center p-4">
        <div class="bg-white relative p-6 w-full max-w-md rounded-3xl shadow-2xl border border-slate-200" @click.outside="showUploadModal = false">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                <h2 class="text-base font-extrabold text-slate-900">Update Profile Photo</h2>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center" @click="showUploadModal = false">
                    <span class="fa fa-xmark"></span>
                </button>
            </div>

            <form wire:submit.prevent="handleUpload" class="space-y-5">
                <p class="text-xs text-slate-500 text-center">Upload a clear profile or brand image (maximum 5MB).</p>

                @if ($photo && $temporaryUrl)
                    <div>
                        <img src="{{ $temporaryUrl }}" alt="Preview" class="rounded-3xl h-40 w-40 object-cover mx-auto ring-4 ring-emerald-500/20">
                    </div>
                @else
                    <label for="payroll-upload" class="flex items-center justify-center cursor-pointer mx-auto bg-emerald-50 hover:bg-emerald-100/80 transition rounded-3xl h-36 w-36 border-2 border-dashed border-emerald-300">
                        <span class="fa fa-camera text-emerald-600 text-3xl"></span>
                    </label>
                @endif

                <x-text-input id="payroll-upload" type="file" class="block w-full text-xs text-slate-600" wire:model="photo" required />
                <x-input-error class="mt-2" :messages="$errors->get('photo')" />

                <x-primary-button class="w-full justify-center !py-3.5 !rounded-2xl font-extrabold text-sm">
                    Upload Image
                </x-primary-button>
            </form>
        </div>
    </div>

    {{-- Delete Account Modal --}}
    <div x-show="showDeleteModal" x-transition x-cloak class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex justify-center items-center p-4">
        <div class="bg-white relative p-6 w-full max-w-md rounded-3xl shadow-2xl border border-slate-200" @click.outside="showDeleteModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-5">
                <h2 class="text-base font-extrabold text-slate-900">Delete Account</h2>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center" @click="showDeleteModal = false">
                    <span class="fa fa-xmark"></span>
                </button>
            </div>

            <img src="{{ asset('delete-account.png') }}" alt="" class="h-28 mx-auto">

            <div class="mt-5 text-center">
                <h3 class="text-slate-800 font-bold text-base">Are you sure you want to delete your account?</h3>
                <p class="text-xs text-slate-500 mt-1">This action will permanently deactivate your merchant access.</p>
            </div>

            <div class="mt-6 space-y-2.5">
                <button type="button" class="w-full py-3.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-sm transition cursor-pointer" wire:click="deleteAccount">
                    Yes, Delete Account
                </button>

                <button type="button" class="font-bold text-slate-600 hover:bg-slate-100 text-center block py-3 rounded-2xl w-full text-sm transition cursor-pointer" @click="showDeleteModal = false">
                    No, Keep My Account
                </button>
            </div>
        </div>
    </div>

    <x-slot:headerTitle>
        Profile Settings
    </x-slot:headerTitle>
</div>
