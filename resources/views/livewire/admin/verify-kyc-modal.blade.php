<div x-data="{showFailedModal: false}">
    <x-loading-spinner wire:target='approve,reject,markIncomplete' />

    <button @click="showFailedModal = true" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold border border-emerald-200 text-xs rounded-xl transition flex items-center gap-1.5 shadow-2xs">
        <i class="fa fa-eye"></i> Review KYB
    </button>

    <div x-show="showFailedModal" x-transition x-cloak class="fixed bg-black/70 z-50 left-0 top-0 w-full h-full flex justify-center items-center p-4 overflow-y-auto">
        <div class="bg-white p-6 lg:p-8 rounded-3xl w-full max-w-5xl overflow-y-auto max-h-[90vh] shadow-2xl border border-slate-200 space-y-6">
            <div class="flex justify-between items-center border-b pb-4 border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <i class="fa fa-building-user text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Merchant Onboarding & KYB Review</h2>
                        <p class="text-xs text-slate-500">Inspect merchant credentials, uploaded documents, face video, and settlement account.</p>
                    </div>
                </div>
                <button @click="showFailedModal = false" class="text-slate-400 hover:text-slate-700 p-2 rounded-xl">
                    <span class="fa fa-times fa-lg"></span>
                </button>
            </div>

            @php
                $user = $kyc->user ?? null;
                $kyb = $kyc;
                $kycStatus = $user?->kyc_status ?? 'pending';
            @endphp

            <!-- Face Verification Preview Banner -->
            <div class="bg-slate-900 text-white p-6 rounded-2xl flex flex-col md:flex-row items-center gap-6 shadow-md" style="background-color: #0f172a; color: #ffffff;">
                <div class="w-36 h-36 rounded-2xl overflow-hidden border-4 border-emerald-500/40 bg-black shrink-0 flex items-center justify-center relative shadow-lg">
                    @if(!empty($kyb->face_image_path))
                        @if(str_contains($kyb->face_image_path, '.mp4') || str_contains($kyb->face_image_path, '.webm') || str_contains($kyb->face_image_path, '.3gp'))
                            <video src="{{ asset('storage/' . ltrim($kyb->face_image_path, '/')) }}" controls autoplay loop muted class="w-full h-full object-cover"></video>
                        @else
                            <img src="{{ asset('storage/' . ltrim($kyb->face_image_path, '/')) }}" class="w-full h-full object-cover">
                        @endif
                    @else
                        <div class="text-slate-500 text-xs flex flex-col items-center gap-1">
                            <i class="fa fa-video-slash text-2xl"></i>
                            <span>No Face Media</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-2 text-center md:text-left flex-1">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <h3 class="text-2xl font-black text-white">{{ $user?->name ?? ($kyb->first_name . ' ' . $kyb->last_name) }}</h3>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            {{ ucfirst(str_replace('_', ' ', $kycStatus)) }}
                        </span>
                    </div>
                    <p class="text-slate-300 text-sm font-medium"><i class="fa fa-briefcase mr-1.5 text-emerald-400"></i> Business: <span class="font-bold text-white">{{ $kyb->business_name ?? 'N/A' }}</span> ({{ $kyb->business_type ?? 'Unregistered' }})</p>
                    <p class="text-slate-400 text-xs"><i class="fa fa-envelope mr-1.5"></i> {{ $kyb->business_email ?? $user?->email }} • <i class="fa fa-phone mr-1.5"></i> {{ $kyb->business_phone ?? $user?->phone }}</p>
                </div>
            </div>

            <!-- Grid Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
                <!-- Personal Info Card -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-slate-500 flex items-center gap-1.5 border-b pb-2 border-slate-200">
                        <i class="fa fa-user text-emerald-600"></i> Personal Info
                    </h4>
                    <p class="text-xs text-slate-600"><strong>Full Name:</strong> {{ $kyb->surname }} {{ $kyb->first_name }} {{ $kyb->last_name }}</p>
                    <p class="text-xs text-slate-600"><strong>Address:</strong> {{ $kyb->address ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>State / LGA:</strong> {{ $kyb->state ?? 'N/A' }}, {{ $kyb->lga ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>PEP Declaration:</strong> {{ $kyb->pep_declaration ? 'Yes' : 'No' }}</p>
                    <p class="text-xs text-slate-600"><strong>Social Media:</strong> {{ $kyb->social_media_handle ?? 'N/A' }}</p>
                </div>

                <!-- Business Details Card -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-slate-500 flex items-center gap-1.5 border-b pb-2 border-slate-200">
                        <i class="fa fa-building text-blue-600"></i> Business Details
                    </h4>
                    <p class="text-xs text-slate-600"><strong>Business Name:</strong> {{ $kyb->business_name ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>BVN:</strong> <span class="font-mono font-bold text-slate-900">{{ $kyb->bvn ?? $user?->bvn ?? 'N/A' }}</span></p>
                    <p class="text-xs text-slate-600"><strong>CAC Reg No:</strong> {{ $kyb->cac_registration_number ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>Business Website:</strong> {{ $kyb->business_website ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>Description:</strong> {{ $kyb->business_description ?? 'N/A' }}</p>
                </div>

                <!-- Settlement Bank Details Card -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2">
                    <h4 class="font-bold text-xs uppercase tracking-wider text-slate-500 flex items-center gap-1.5 border-b pb-2 border-slate-200">
                        <i class="fa fa-university text-purple-600"></i> Settlement Account
                    </h4>
                    <p class="text-xs text-slate-600"><strong>Bank Name:</strong> {{ $kyb->settlement_bank_name ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>Account Number:</strong> <span class="font-mono font-bold text-slate-900">{{ $kyb->settlement_account_number ?? 'N/A' }}</span></p>
                    <p class="text-xs text-slate-600"><strong>Account Name:</strong> {{ $kyb->settlement_account_name ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-600"><strong>Verified At:</strong> {{ $kyb->settlement_verified_at ? $kyb->settlement_verified_at->format('M d, Y') : 'Manual' }}</p>
                </div>
            </div>

            <!-- Uploaded Documents Attachment Section -->
            <div class="space-y-3 pt-2">
                <h4 class="font-bold text-xs uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <i class="fa fa-file-pdf text-rose-600"></i> Uploaded Documents & Verifications
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    <!-- Identity Doc -->
                    @if(!empty($kyb->identity_document_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->identity_document_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-id-card text-emerald-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Identity Document</p>
                                    <p class="text-[10px] text-slate-500">NIN / Voter Card / Passport</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-emerald-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif

                    <!-- Proof of Address -->
                    @if(!empty($kyb->proof_of_address_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->proof_of_address_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-file-invoice text-blue-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Proof of Address</p>
                                    <p class="text-[10px] text-slate-500">Utility Bill / Bank Statement</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif

                    <!-- Business Resolution -->
                    @if(!empty($kyb->business_resolution_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->business_resolution_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-file-contract text-purple-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Business Resolution</p>
                                    <p class="text-[10px] text-slate-500">Board Resolution Document</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-purple-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif

                    <!-- Company Profile -->
                    @if(!empty($kyb->company_profile_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->company_profile_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-folder-open text-amber-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Company Profile</p>
                                    <p class="text-[10px] text-slate-500">Corporate Profile Document</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-amber-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif

                    <!-- Status Report -->
                    @if(!empty($kyb->status_report_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->status_report_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-chart-pie text-teal-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Status Report</p>
                                    <p class="text-[10px] text-slate-500">CAC Status Report Document</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-teal-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif

                    <!-- Address Verification -->
                    @if(!empty($kyb->business_address_verification_path))
                        <a href="{{ asset('storage/' . ltrim($kyb->business_address_verification_path, '/')) }}" target="_blank" class="p-3 bg-white border border-slate-200 rounded-xl hover:border-emerald-500 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="flex items-center gap-2.5">
                                <i class="fa fa-map-location-dot text-rose-600 text-base"></i>
                                <div class="text-left">
                                    <p class="text-xs font-bold text-slate-800">Address Verification</p>
                                    <p class="text-[10px] text-slate-500">Physical Location Doc</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-rose-600 group-hover:underline"><i class="fa fa-arrow-up-right-from-square"></i> View</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Previous Admin Review Comment (if any) -->
            @if(!empty($kyb->admin_comment))
                <div class="p-4 rounded-2xl border" style="background-color: #fffbeb; border-color: #fcd34d; color: #78350f;">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <span class="text-xs font-extrabold uppercase tracking-wider flex items-center gap-1.5" style="color: #b45309;">
                            <i class="fa fa-comment-dots"></i> Last Admin Review Comment Sent to User
                        </span>
                        @if($kyb->reviewed_at)
                            <span class="text-[11px] font-mono" style="color: #92400e;">{{ $kyb->reviewed_at->format('M d, Y • H:i') }}</span>
                        @endif
                    </div>
                    <p class="text-xs whitespace-pre-line font-semibold">{{ $kyb->admin_comment }}</p>
                </div>
            @endif

            <!-- Approval / Review Not Complete / Rejection Action Area -->
            <div x-data="{ activeAction: null }" class="pt-4 border-t border-slate-200 space-y-4">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    @if ($kycStatus !== 'verified')
                        <button
                            type="button"
                            wire:click="approve"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider text-white shadow-md transition cursor-pointer"
                            style="background-color: #059669; color: #ffffff;"
                        >
                            <i class="fa fa-check-circle text-sm"></i>
                            <span>Approve KYC & Activate Merchant</span>
                        </button>
                    @else
                        <div class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <i class="fa fa-check-circle text-sm"></i>
                            <span>Merchant KYC is Approved & Verified</span>
                        </div>
                    @endif

                    <button
                        type="button"
                        @click="activeAction = (activeAction === 'incomplete' ? null : 'incomplete')"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider shadow-xs transition cursor-pointer border"
                        style="background-color: #f59e0b; border-color: #d97706; color: #ffffff;"
                    >
                        <i class="fa fa-clipboard-question text-sm"></i>
                        <span>Review Not Complete (Send Issues)</span>
                    </button>

                    <button
                        type="button"
                        @click="activeAction = (activeAction === 'reject' ? null : 'reject')"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-extrabold text-xs uppercase tracking-wider transition cursor-pointer border"
                        style="background-color: #fff1f2; border-color: #e11d48; color: #be123c;"
                    >
                        <i class="fa fa-times-circle text-sm"></i>
                        <span>Reject KYB</span>
                    </button>
                </div>

                <!-- Review Not Complete Form -->
                <form
                    x-show="activeAction === 'incomplete'"
                    x-transition
                    x-cloak
                    class="space-y-3 p-4 rounded-2xl border"
                    style="background-color: #fffbeb; border-color: #fcd34d;"
                    wire:submit.prevent="markIncomplete"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h4 class="text-sm font-extrabold" style="color: #78350f;">
                                <i class="fa fa-triangle-exclamation mr-1"></i> Mark Review Not Complete & Notify User
                            </h4>
                            <p class="text-xs" style="color: #92400e;">
                                Tell the merchant what is missing or needs correction. They will see this comment on their dashboard & onboarding page and receive an email + notification.
                            </p>
                        </div>
                    </div>

                    <!-- Quick Issue Presets -->
                    <div class="space-y-1.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider" style="color: #92400e;">Quick-add common issues:</span>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" wire:click="addIssuePreset('Face verification video/photo is missing or unclear. Please record a clear face video.')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition cursor-pointer">
                                + Missing Face Media
                            </button>
                            <button type="button" wire:click="addIssuePreset('Uploaded Identity Document (NIN / Voter Card / Passport) is blurry or invalid. Please upload a clear copy.')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition cursor-pointer">
                                + Unclear ID Document
                            </button>
                            <button type="button" wire:click="addIssuePreset('Proof of Address (Utility Bill / Bank Statement) is missing or outdated.')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition cursor-pointer">
                                + Proof of Address Issue
                            </button>
                            <button type="button" wire:click="addIssuePreset('Registered Business CAC documents / registration number are missing or incomplete.')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition cursor-pointer">
                                + Missing CAC Docs
                            </button>
                            <button type="button" wire:click="addIssuePreset('Settlement bank account name does not match your personal or registered business name.')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-white border border-amber-300 text-amber-900 hover:bg-amber-100 transition cursor-pointer">
                                + Settlement Account Mismatch
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="incompleteComment-{{ $kyb->id }}" class="block text-xs font-bold mb-1" style="color: #78350f;">
                            Admin Review Comment / Issues for Merchant to Fix:
                        </label>
                        <textarea
                            id="incompleteComment-{{ $kyb->id }}"
                            rows="3"
                            class="w-full rounded-xl bg-white border border-amber-300 p-3 text-sm focus:ring-amber-500 focus:border-amber-500"
                            wire:model="incompleteComment"
                            required
                            placeholder="Explain clearly what the user needs to complete or re-upload..."
                        ></textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('incompleteComment')" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="activeAction = null" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200">
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2.5 rounded-xl text-xs font-extrabold uppercase tracking-wider text-white shadow-sm cursor-pointer"
                            style="background-color: #d97706; color: #ffffff;"
                        >
                            <i class="fa fa-paper-plane mr-1.5"></i> Send Review Comment & Mark Incomplete
                        </button>
                    </div>
                </form>

                <!-- Reject KYB Form -->
                <form
                    x-show="activeAction === 'reject'"
                    x-transition
                    x-cloak
                    class="space-y-3 p-4 bg-rose-50 rounded-2xl border border-rose-200"
                    wire:submit.prevent="reject()"
                >
                    <div>
                        <x-input-label for="reason-{{ $kyb->id }}" :value="__('Reason for Rejection:')" />
                        <textarea
                            id="reason-{{ $kyb->id }}"
                            rows="3"
                            class="w-full rounded-xl bg-white border border-slate-300 p-3 text-sm mt-1 focus:ring-rose-500 focus:border-rose-500"
                            wire:model="reason"
                            required
                            placeholder="State clear rejection details..."
                        ></textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('reason')" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="activeAction = null" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200">
                            Cancel
                        </button>
                        <x-primary-button class="!bg-rose-600 hover:!bg-rose-700">
                            Confirm Rejection
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>