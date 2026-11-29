<div x-data="{ showSampleModal: false, sampleUrl: null }" class="bg-white min-h-screen px-4 py-6">
    @php
        $hasCompanyDocs = ($business_type !== 'Unregistered');
        if ($hasCompanyDocs) {
            $steps = [
                1 => 'Personal Info',
                2 => 'Business Info',
                3 => 'Settlement Account',
                4 => 'Company Docs',
                5 => 'Face Capture',
                6 => 'Finish',
            ];
        } else {
            $steps = [
                1 => 'Personal Info',
                2 => 'Business Info',
                3 => 'Settlement Account',
                4 => 'Face Capture',
                5 => 'Finish',
            ];
        }
        $totalSteps = count($steps);
        
        $displayCurrentStep = $currentStep;
        if (!$hasCompanyDocs) {
            if ($currentStep === 5) {
                $displayCurrentStep = 4;
            } elseif ($currentStep === 6) {
                $displayCurrentStep = 5;
            }
        }
    @endphp
    <x-loading-spinner wire:target="submitStep1,submitStep2,verifySettlementAccount,submitStep3,submitStep4,nextPinStage,completeOnboarding,identity_document_upload,proof_of_address_upload,business_logo_upload,business_resolution_upload,company_profile_upload,status_report_upload,business_address_verification_upload" />

    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Merchant Onboarding</h2>
            <p class="text-sm text-gray-500">Step {{ $displayCurrentStep }} of {{ $totalSteps }}</p>
        </div>

        @if ($kybTableMissing)
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4">
                <div class="font-semibold">Onboarding setup incomplete</div>
                <div class="text-sm mt-1">Database migrations have not been applied yet. Run: php artisan migrate</div>
            </div>
        @else

        @if(!empty($admin_comment) || in_array(strtolower((string)$kyc_status), ['incomplete', 'rejected'], true))
            <div class="mb-6 p-4 sm:p-5 rounded-2xl border-2 border-amber-400 bg-amber-50 text-amber-950 shadow-sm space-y-2">
                <div class="flex items-center justify-between gap-2 flex-wrap">
                    <div class="flex items-center gap-2 font-extrabold text-sm sm:text-base text-amber-900">
                        <i class="fa fa-clipboard-question text-amber-600"></i>
                        <span>{{ strtolower((string)$kyc_status) === 'rejected' ? 'KYB Verification Rejected — Please Update Details' : 'KYB Review Not Complete — Issues to Fix' }}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-amber-200 text-amber-900">
                        Click any step below to jump & edit
                    </span>
                </div>
                @if(!empty($admin_comment))
                    <div class="p-3 rounded-xl bg-white border border-amber-300 text-xs sm:text-sm text-gray-800 font-semibold whitespace-pre-line">{{ $admin_comment }}</div>
                @endif
            </div>
        @endif

        <div class="flex justify-center space-x-2 mb-8 mt-4">
            @foreach($steps as $stepNum => $label)
                @php
                    $stepVal = $stepNum;
                    if (!$hasCompanyDocs) {
                        if ($stepNum === 4) {
                            $stepVal = 5;
                        } elseif ($stepNum === 5) {
                            $stepVal = 6;
                        }
                    }
                    $isActive = ($currentStep >= $stepVal);
                    $isCompleted = ($currentStep > $stepVal);
                @endphp
                <div class="flex items-center">
                    <button type="button" wire:click="goToStep({{ $stepVal }})" class="@if($isActive) bg-[#059669] @else bg-gray-300 hover:bg-gray-400 @endif w-9 h-9 rounded-full flex items-center justify-center text-white font-semibold shadow-md transition duration-300 cursor-pointer" title="Go to {{ $label }}">
                        {{ $stepNum }}
                    </button>
                    <span wire:click="goToStep({{ $stepVal }})" class="absolute mt-14 text-xs font-medium cursor-pointer @if($isActive) text-[#059669] @else text-gray-500 @endif hidden sm:block">{{ $label }}</span>
                    @if($stepNum < $totalSteps)
                        <div class="@if($isCompleted) bg-[#059669] @else bg-gray-300 @endif w-16 h-1 transition duration-300"></div>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($currentStep === 1)
            <form wire:submit.prevent="submitStep1" class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Surname" />
                        <x-text-input wire:model.defer="surname" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('surname')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="First Name" />
                        <x-text-input wire:model.defer="first_name" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Middle Name" />
                        <x-text-input wire:model.defer="last_name" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Email" />
                        <x-text-input wire:model.defer="email" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Phone Number" />
                        <x-text-input wire:model.defer="phone" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Country" />
                        <x-text-input wire:model.defer="country" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('country')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="State" />
                        <select wire:model.live="state" class="w-full mt-1 border-gray-300 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 p-2.5 text-sm bg-white">
                            <option value="">-- Select State --</option>
                            @foreach($statesList as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('state')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="LGA" />
                        @if(!empty($lgasList))
                            <select wire:model="lga" class="w-full mt-1 border-gray-300 rounded-xl focus:border-emerald-500 focus:ring-emerald-500 p-2.5 text-sm bg-white">
                                <option value="">-- Select LGA --</option>
                                @foreach($lgasList as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        @else
                            <x-text-input wire:model.defer="lga" class="w-full mt-1" placeholder="Select State first" />
                        @endif
                        <x-input-error :messages="$errors->get('lga')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label value="Address" />
                    <textarea wire:model.defer="address" class="w-full mt-1 rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-white"></textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model.defer="pep_declaration" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary" />
                    <span class="text-sm text-gray-700">PEP declaration</span>
                </div>
                <x-input-error :messages="$errors->get('pep_declaration')" class="mt-2" />

                <div>
                    <x-input-label value="Social Media Handle Any" />
                    <x-text-input wire:model.defer="social_media_handle"  class="w-full mt-1" />
                    <x-input-error :messages="$errors->get('social_media_handle')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="NIN / NATIONAL ID / VOTERS CARD (upload)" />
                        <input type="file" wire:model="identity_document_upload" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('identity_document_upload')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Proof of Address (Upload Utility Bills within the last 2 to 5 months. Or Bank Statements: A recent official statement from your bank showing your current residential address)" />
                        <input type="file" wire:model="proof_of_address_upload" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('proof_of_address_upload')" class="mt-2" />
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <x-primary-button class="rounded-xl px-6 py-3">
                        Next: Business Info
                    </x-primary-button>
                </div>
            </form>
        @endif

        @if ($currentStep === 2)
            <form wire:submit.prevent="submitStep2" class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Business Name" />
                        <x-text-input wire:model.defer="business_name" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Business Type" />
                        <select wire:model.live="business_type" class="w-full mt-1 border-gray-300 focus:border-[#059669] focus:ring-[#059669] rounded-xl bg-white shadow-sm text-sm">
                            <option value="">Select Business Type</option>
                            <option value="Unregistered">Unregistered</option>
                            <option value="Registered">Registered</option>
                        </select>
                        <x-input-error :messages="$errors->get('business_type')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label value="Business Description" />
                    <textarea wire:model.defer="business_description" class="w-full mt-1 rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-white"></textarea>
                    <x-input-error :messages="$errors->get('business_description')" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Business Email" />
                        <x-text-input wire:model.defer="business_email" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('business_email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Business Phone" />
                        <x-text-input wire:model.defer="business_phone" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('business_phone')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Business Website" />
                        <x-text-input wire:model.defer="business_website" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('business_website')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="BVN" />
                        <x-text-input wire:model.defer="bvn" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('bvn')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Business Social Handles" />
                        <x-text-input wire:model.defer="business_social_media_handles" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('business_social_media_handles')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label value="Business Address" />
                    <textarea wire:model.defer="business_address" class="w-full mt-1 rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-white"></textarea>
                    <x-input-error :messages="$errors->get('business_address')" class="mt-2" />
                </div>

                <div>
                    <x-input-label value="Business Logo (upload)" />
                    <input type="file" wire:model="business_logo_upload" class="w-full mt-1" />
                    <x-input-error :messages="$errors->get('business_logo_upload')" class="mt-2" />
                </div>

                <div class="flex justify-end pt-2">
                    <x-primary-button class="rounded-xl px-6 py-3">
                        Next: Settlement Account
                    </x-primary-button>
                </div>
            </form>
        @endif

        @if ($currentStep === 3)
            <div class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <x-input-label value="Bank" />
                        <x-text-input type="text" wire:model.live="search_bank" placeholder="🔍 Search bank..." class="w-full mt-1 mb-2 text-sm" />
                        <select wire:model.defer="settlement_bank_id" class="w-full rounded-xl border-gray-300 focus:border-primary focus:ring-primary bg-white">
                            <option value="">Select bank</option>
                            @foreach($filteredBanks as $bank)
                                <option value="{{ $bank['code'] ?? $bank['bankCode'] }}">{{ $bank['name'] ?? $bank['bankName'] }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('settlement_bank_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label value="Account Number" />
                        <x-text-input wire:model.defer="settlement_account_number" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('settlement_account_number')" class="mt-2" />
                    </div>
                </div>

                <div class="flex gap-3 items-center">
                    <x-primary-button type="button" wire:click="verifySettlementAccount" class="rounded-xl px-6 py-3">
                        Verify Account
                    </x-primary-button>
                    @if($settlement_account_name)
                        <span class="text-sm text-gray-700">Account Name: <span class="font-semibold">{{ $settlement_account_name }}</span></span>
                    @endif
                </div>

                @if ($settlement_verification_unavailable || !$settlement_account_name)
                    <div>
                        <x-input-label value="Account Name" />
                        <x-text-input wire:model.defer="settlement_account_name" class="w-full mt-1" />
                        <x-input-error :messages="$errors->get('settlement_account_name')" class="mt-2" />
                    </div>
                @endif

                <div class="flex justify-end pt-2">
                    <x-primary-button type="button" wire:click="submitStep3" class="rounded-xl px-6 py-3">
                        {{ $business_type === 'Unregistered' ? 'Next: Finish' : 'Next: Company Docs' }}
                    </x-primary-button>
                </div>
            </div>
        @endif

        @if ($currentStep === 4)
            <form wire:submit.prevent="submitStep4" class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4">
                <div>
                    <x-input-label value="CAC Registration Number" />
                    <x-text-input wire:model.defer="cac_registration_number" class="w-full mt-1" />
                    <x-input-error :messages="$errors->get('cac_registration_number')" class="mt-2" />
                </div>



                <div class="flex justify-end pt-2">
                    <x-primary-button class="rounded-xl px-6 py-3">
                        Next: Finish
                    </x-primary-button>
                </div>
            </form>
        @endif
        @if ($currentStep === 5)
            <div x-data="faceVideoHandler()" x-init="initCamera()" class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4 text-center">
                <h3 class="text-xl font-semibold">Face Video Verification</h3>
                <p class="text-sm text-gray-600">Please record a short 3-second video of your face looking straight into the camera.</p>

                <!-- Hidden file input for mobile upload fallback -->
                <input type="file" x-ref="fileInput" accept="video/*,image/*" capture="user" @change="handleFileUpload($event)" class="hidden">

                <!-- Camera Preview / Recorded Video Display -->
                <div class="relative w-64 h-64 mx-auto border-4 border-gray-300 rounded-full overflow-hidden bg-black flex items-center justify-center shadow-inner">
                    <!-- Live Video -->
                    <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover" x-show="!recordedVideoUrl"></video>
                    
                    <!-- Recorded Media Preview (Video or Image) -->
                    <template x-if="recordedVideoUrl && isImage">
                        <img :src="recordedVideoUrl" class="w-full h-full object-cover" />
                    </template>
                    <template x-if="recordedVideoUrl && !isImage">
                        <video x-ref="preview" autoplay loop playsinline class="w-full h-full object-cover" :src="recordedVideoUrl"></video>
                    </template>
                    
                    <!-- Recording Overlay Indicator -->
                    <div x-show="recording" class="absolute top-4 right-4 flex items-center gap-1.5 bg-red-600 text-white text-xs px-2.5 py-1 rounded-full animate-pulse shadow">
                        <span class="w-2.5 h-2.5 bg-white rounded-full"></span>
                        <span>REC <span x-text="countdown">3</span>s</span>
                    </div>

                    <!-- Placeholder icon when camera is off and no preview -->
                    <div x-show="!streamActive && !recordedVideoUrl && !initializing" class="text-gray-400 flex flex-col items-center gap-2 p-4 text-xs">
                        <i class="fa fa-camera-retro text-3xl text-gray-500"></i>
                        <span>Camera Offline</span>
                    </div>

                    <!-- Loading Spinner during Camera Init -->
                    <div x-show="initializing" class="text-white flex flex-col items-center gap-2 text-xs">
                        <i class="fa fa-spinner fa-spin text-2xl"></i>
                        <span>Starting camera...</span>
                    </div>
                </div>

                <!-- Error & Diagnostic Message -->
                <div x-show="cameraError && !recordedVideoUrl" class="max-w-md mx-auto bg-amber-50 border border-amber-200 text-amber-800 text-xs p-3 rounded-xl space-y-1">
                    <div class="flex items-center justify-center gap-1.5 font-semibold text-amber-900">
                        <i class="fa fa-exclamation-triangle"></i>
                        <span>Camera Access Notice</span>
                    </div>
                    <p x-text="cameraError"></p>
                </div>

                <!-- Controls -->
                <div class="flex flex-wrap justify-center items-center gap-3 pt-2">
                    <!-- Request / Enable Camera Button (Shown when stream is inactive and no recording yet) -->
                    <button type="button" @click="initCamera()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-5 py-2.5 rounded-xl shadow transition flex items-center gap-2 text-sm" x-show="!streamActive && !recordedVideoUrl && !recording && !initializing">
                        <i class="fa fa-video-camera"></i> Enable Camera
                    </button>

                    <!-- Start Recording Button -->
                    <button type="button" @click="startRecording()" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow transition flex items-center gap-2 text-sm" x-show="!recordedVideoUrl && !recording && streamActive">
                        <span class="w-3 h-3 bg-white rounded-full animate-ping"></span> Verify Face 
                    </button>
                    
                    <!-- Retake Button -->
                    <button type="button" @click="retakeVideo()" class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-5 py-2.5 rounded-xl shadow transition text-sm flex items-center gap-2" x-show="recordedVideoUrl">
                        <i class="fa fa-refresh"></i> Retake
                    </button>
                    
                    <!-- Submit Button -->
                    <x-primary-button type="button" @click="submitVideo()" class="rounded-xl px-6 py-2.5 !w-auto text-sm" x-show="recordedVideoUrl" ::disabled="submitting">
                        <span x-show="!submitting">Next: Finish</span>
                        <span x-show="submitting"><i class="fa fa-spinner fa-spin mr-2"></i> Processing...</span>
                    </x-primary-button>

                    <!-- Mobile Fallback Upload File Button -->
                    <button type="button" @click="$refs.fileInput.click()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2.5 rounded-xl border border-gray-300 transition flex items-center gap-2 text-xs" x-show="!recordedVideoUrl && !recording">
                        <i class="fa fa-upload text-gray-500"></i> Record / Upload File
                    </button>
                </div>
            </div>
        @endif

        @if ($currentStep === 6)
            <div class="bg-gray-50 rounded-xl p-4 lg:p-6 space-y-4">
                <div class="text-center">
                    <h3 class="text-xl font-semibold">
                        @if($pinStage === 1)
                            Create Transaction PIN
                        @else
                            Confirm Transaction PIN
                        @endif
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">
                        @if($pinStage === 1)
                            Enter a 4-digit PIN
                        @else
                            Re-enter your 4-digit PIN
                        @endif
                    </p>
                </div>

                <div class="flex justify-center space-x-4">
                    @for($i = 1; $i <= 4; $i++)
                        <div class="w-6 h-6 lg:w-8 lg:h-8 @if(isset($pin[$i-1])) bg-[#059669] @else bg-gray-300 @endif rounded-full"></div>
                    @endfor
                </div>

                <div class="grid grid-cols-3 gap-x-4 gap-y-6 w-4/5 mx-auto">
                    @for($i = 1; $i <= 9; $i++)
                        <button type="button" wire:click="addDigit({{ $i }})" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto cursor-pointer border-2 border-gray-500 focus:bg-[#059669] focus:border-[#059669] focus:text-white">
                            <span class="text-2xl font-semibold">{{ $i }}</span>
                        </button>
                    @endfor
                    <button type="button" wire:click="clearDigit" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-red-600 text-red-600 cursor-pointer">
                        <span class="text-2xl fa fa-delete-left"></span>
                    </button>
                    <button type="button" wire:click="addDigit(0)" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-gray-500 focus:bg-[#059669] focus:border-[#059669] cursor-pointer">
                        <span class="text-2xl font-semibold">0</span>
                    </button>
                    @if ($pinStage === 1)
                        @if (count($pin) === 4)
                            <button type="button" wire:click="nextPinStage" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-primary text-white bg-primary cursor-pointer shadow-lg transition duration-200 hover:bg-[#047857]">
                                <span class="text-2xl fa fa-chevron-right"></span>
                            </button>
                        @else
                            <button type="button" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-gray-200 text-gray-300 bg-gray-100 cursor-not-allowed" disabled>
                                <span class="text-2xl fa fa-chevron-right"></span>
                            </button>
                        @endif
                    @else
                        @if (count($pin) === 4)
                            <button type="button" wire:click="completeOnboarding" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-primary text-white bg-primary cursor-pointer shadow-lg transition duration-200 hover:bg-[#047857]">
                                <span class="text-2xl fa fa-check"></span>
                            </button>
                        @else
                            <button type="button" class="flex items-center justify-center h-16 w-16 lg:w-20 lg:h-20 rounded-full mx-auto border-2 border-gray-200 text-gray-300 bg-gray-100 cursor-not-allowed" disabled>
                                <span class="text-2xl fa fa-check"></span>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @endif
        @endif
    </div>

    <div x-show="showSampleModal" x-transition x-cloak class="fixed bg-black/70 z-50 left-0 top-0 w-full h-full flex justify-center items-center p-4 overflow-y-auto">
        <div class="bg-white p-4 lg:p-6 rounded-lg w-full max-w-3xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Sample Document</h3>
                <button type="button" @click="showSampleModal = false; sampleUrl = null;">
                    <span class="fa fa-close fa-lg"></span>
                </button>
            </div>

            <template x-if="sampleUrl">
                <iframe :src="sampleUrl" class="w-full h-[70vh] rounded-xl border"></iframe>
            </template>
            <template x-if="!sampleUrl">
                <div class="text-sm text-gray-600">Sample not available yet.</div>
            </template>
        </div>
    </div>
</div>

@push('scripts')
<script>
function faceVideoHandler() {
    return {
        stream: null,
        mediaRecorder: null,
        recordedChunks: [],
        recordedVideoUrl: null,
        recording: false,
        countdown: 3,
        countdownInterval: null,
        streamActive: false,
        initializing: false,
        submitting: false,
        base64Video: null,
        cameraError: null,
        isImage: false,

        init() {
            this.$nextTick(() => {
                this.initCamera();
            });
        },

        async initCamera() {
            this.cameraError = null;
            this.initializing = true;

            if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                this.cameraError = "Camera access requires HTTPS. Please ensure your website URL uses https://";
                this.streamActive = false;
                this.initializing = false;
                return;
            }

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                this.cameraError = "Your browser does not support live camera streaming. Please use the 'Record / Upload File' option below.";
                this.streamActive = false;
                this.initializing = false;
                return;
            }

            try {
                if (this.stream) {
                    this.stopStream();
                }

                this.stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: { ideal: 640 },
                        height: { ideal: 480 }
                    },
                    audio: false
                });

                this.$nextTick(async () => {
                    if (this.$refs.video) {
                        this.$refs.video.srcObject = this.stream;
                        try {
                            await this.$refs.video.play();
                        } catch (e) {
                            console.warn("Video play prevented:", e);
                        }
                    }
                });
                this.streamActive = true;
            } catch (err) {
                console.error("Camera access error:", err);
                this.streamActive = false;
                if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                    this.cameraError = "Camera permission denied. Please allow camera access in your browser settings or tap 'Enable Camera'.";
                } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                    this.cameraError = "No camera found on your device. Please use 'Record / Upload File'.";
                } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                    this.cameraError = "Camera is currently being used by another application.";
                } else {
                    this.cameraError = "Could not access camera: " + (err.message || err.name || "Unknown error");
                }
            } finally {
                this.initializing = false;
            }
        },

        startRecording() {
            if (!this.stream) return;
            this.recordedChunks = [];
            this.recordedVideoUrl = null;
            this.isImage = false;
            this.recording = true;
            this.countdown = 3;
            
            let options = {};
            const supportedMimeTypes = [
                'video/mp4;codecs=avc1',
                'video/mp4',
                'video/webm;codecs=vp9',
                'video/webm;codecs=vp8',
                'video/webm'
            ];

            for (const mimeType of supportedMimeTypes) {
                if (typeof MediaRecorder !== 'undefined' && MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(mimeType)) {
                    options = { mimeType };
                    break;
                }
            }

            try {
                this.mediaRecorder = Object.keys(options).length > 0
                    ? new MediaRecorder(this.stream, options)
                    : new MediaRecorder(this.stream);
            } catch (e) {
                console.warn("MediaRecorder creation with options failed, falling back to default:", e);
                this.mediaRecorder = new MediaRecorder(this.stream);
            }

            const usedMime = this.mediaRecorder.mimeType || options.mimeType || 'video/webm';

            this.mediaRecorder.ondataavailable = (event) => {
                if (event.data && event.data.size > 0) {
                    this.recordedChunks.push(event.data);
                }
            };

            this.mediaRecorder.onstop = () => {
                const cleanType = (usedMime.split(';')[0] || 'video/mp4').trim();
                const blob = new Blob(this.recordedChunks, { type: cleanType });
                this.recordedVideoUrl = URL.createObjectURL(blob);
                
                const reader = new FileReader();
                reader.readAsDataURL(blob);
                reader.onloadend = () => {
                    this.base64Video = reader.result;
                };
            };

            this.mediaRecorder.start();

            this.countdownInterval = setInterval(() => {
                this.countdown--;
                if (this.countdown <= 0) {
                    this.stopRecording();
                }
            }, 1000);
        },

        stopRecording() {
            clearInterval(this.countdownInterval);
            this.recording = false;
            if (this.mediaRecorder && this.mediaRecorder.state !== 'inactive') {
                this.mediaRecorder.stop();
            }
        },

        retakeVideo() {
            this.recordedChunks = [];
            this.recordedVideoUrl = null;
            this.base64Video = null;
            this.isImage = false;
            this.initCamera();
        },

        handleFileUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.stopStream();
            this.isImage = file.type.startsWith('image/');
            this.recordedVideoUrl = URL.createObjectURL(file);

            const reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onloadend = () => {
                this.base64Video = reader.result;
            };
        },

        stopStream() {
            if (this.stream) {
                this.stream.getTracks().forEach(track => track.stop());
                this.stream = null;
                this.streamActive = false;
            }
        },

        async submitVideo() {
            if (!this.base64Video) return;
            this.submitting = true;
            try {
                await @this.saveFaceCapture(this.base64Video);
            } catch (err) {
                console.error("Upload error: ", err);
                this.submitting = false;
            }
        },

        destroy() {
            clearInterval(this.countdownInterval);
            this.stopStream();
        }
    };
}
window.faceVideoHandler = faceVideoHandler;
</script>
@endpush
