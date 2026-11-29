<div class="bg-white min-h-screen px-4 py-6">

    <x-blank-page-header title="KYC Verification" />
    
    {{-- Spinner for heavy operations --}}
    <x-loading-spinner wire:target='document_front_upload, document_back_upload, submitStep3' />

    {{-- Progress Steps --}}
    <div class="flex justify-center space-x-4 mb-6 mt-4">
        @php
            $steps = [1 => 'Personal Info', 2 => 'Document Upload', 3 => 'Face Capture'];
        @endphp
        @foreach($steps as $stepNum => $label)
            <div class="flex items-center">
                {{-- Circle --}}
                <div class="@if($currentStep >= $stepNum) bg-[#059669] @else bg-gray-300 @endif w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold shadow-md transition duration-300">
                    {{ $stepNum }}
                </div>
                {{-- Label --}}
                <span class="absolute mt-14 text-xs font-medium @if($currentStep >= $stepNum) text-[#059669] @else text-gray-500 @endif hidden sm:block">{{ $label }}</span>
                {{-- Divider Line --}}
                @if($stepNum < 3)
                <div class="@if($currentStep > $stepNum) bg-[#059669] @else bg-gray-300 @endif w-24 h-1 transition duration-300"></div>
                @endif
            </div>
        @endforeach
    </div>
    
    <div class="max-w-xl mx-auto">
        {{-- KYC Status Alert Banner --}}
        @if (auth()->user()->kyc_status == 'Verified')
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                    <span class="fa fa-check text-lg"></span>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-emerald-900">KYC Status: Verified</h4>
                    <p class="text-xs text-emerald-700 mt-0.5">Your identity documents are verified. Your details are prefilled below if you need to review or update them.</p>
                </div>
            </div>
        @elseif (auth()->user()->kyc_status == 'Pending')
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0">
                    <span class="fa fa-clock text-lg"></span>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-amber-900">KYC Status: Under Review</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Your submitted KYC details are currently under admin review.</p>
                </div>
            </div>
        @elseif (auth()->user()->kyc_status == 'Rejected')
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0">
                    <span class="fa fa-triangle-exclamation text-lg"></span>
                </div>
                <div>
                    <h4 class="font-extrabold text-sm text-rose-900">KYC Status: Action Required</h4>
                    <p class="text-xs text-rose-700 mt-0.5">Your previous KYC submission was rejected. Please review and update your information below.</p>
                </div>
            </div>
        @endif

        @if ($currentStep === 1)
        <x-kyc.verify-step1 />

        @elseif ($currentStep === 2)
        <form class="mt-6 space-y-6" wire:submit.prevent='submitStep2'>
            <h2 class="text-xl font-bold text-gray-800 border-b pb-2">Step 2: Document Information</h2>
            
            {{-- Document Type Select --}}
            <div>
                <x-input-label for="document_type" :value="__('Document Type')" />
                <select wire:model="document_type" id="document_type" class="p-3 w-full rounded-lg border-gray-300 focus:border-[#059669] focus:ring-[#059669] mt-2" required>
                    <option value="">Select type</option>
                    @foreach ($documentTypes as $key => $name)
                    <option value="{{ $key }}">{{ $name }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('document_type')" />
            </div>

            {{-- Document Number Input --}}
            <div>
                <x-input-label for="document_number" :value="__('Document Number')" />
                <x-text-input id="document_number" class="block mt-2 w-full placeholder:text-gray-400" type="text" wire:model='document_number' placeholder="Enter the document ID number" required />
                <x-input-error class="mt-2" :messages="$errors->get('document_number')" />
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 pt-4">
                
                {{-- Document Front Upload --}}
                <div>
                    <p class="mb-2 font-medium text-gray-700">Upload Document <strong>Front</strong></p>
                    <div class="relative group">
                        
                        {{-- Preview Image --}}
                        @if ($document_front_upload)
                        <div class="w-full rounded-2xl h-48 md:h-60 overflow-hidden border-2 border-[#059669] shadow-lg">
                            <img src="{{ $document_front_upload_temp_url }}" alt="Front Document Preview" class="w-full h-full object-cover transition duration-300">
                        </div>
                        @elseif ($document_front_image)
                        <div class="w-full rounded-2xl h-48 md:h-60 overflow-hidden border-2 border-[#059669] shadow-lg">
                            <img src="{{ asset('storage/' . $document_front_image) }}" alt="Front Document" class="w-full h-full object-cover transition duration-300">
                        </div>
                        @else
                        <div class="w-full rounded-2xl h-48 md:h-60 bg-gray-100 flex items-center justify-center border-2 border-dashed border-gray-300 text-gray-500">
                            <span class="fa fa-id-card fa-2x"></span>
                        </div>
                        @endif
                        
                        {{-- Upload Button --}}
                        <label for="card-front-upload" class="bg-[#059669] h-12 w-12 rounded-full flex items-center justify-center text-white absolute right-4 -bottom-6 cursor-pointer shadow-xl hover:bg-[#047857] transition duration-150" title="Upload Front Image">
                            <span class="fa fa-camera text-xl"></span>
                        </label>
                    </div>
                    <input id="card-front-upload" type="file" class="hidden" wire:model='document_front_upload' />
                    <x-input-error :messages="$errors->get('document_front_upload')" class="mt-8" />
                </div>

                {{-- Document Back Upload --}}
                <div>
                    <p class="mb-2 font-medium text-gray-700">Upload Document <strong>Back</strong></p>
                    <div class="relative group">
                        
                        {{-- Preview Image --}}
                        @if ($document_back_upload)
                        <div class="w-full rounded-2xl h-48 md:h-60 overflow-hidden border-2 border-[#059669] shadow-lg">
                            <img src="{{ $document_back_upload_temp_url }}" alt="Back Document Preview" class="w-full h-full object-cover transition duration-300">
                        </div>
                        @elseif ($document_back_image)
                        <div class="w-full rounded-2xl h-48 md:h-60 overflow-hidden border-2 border-[#059669] shadow-lg">
                            <img src="{{ asset('storage/' . $document_back_image) }}" alt="Back Document" class="w-full h-full object-cover transition duration-300">
                        </div>
                        @else
                        <div class="w-full rounded-2xl h-48 md:h-60 bg-gray-100 flex items-center justify-center border-2 border-dashed border-gray-300 text-gray-500">
                            <span class="fa fa-undo fa-2x"></span>
                        </div>
                        @endif
                        
                        {{-- Upload Button --}}
                        <label for="card-back-upload" class="bg-[#059669] h-12 w-12 rounded-full flex items-center justify-center text-white absolute right-4 -bottom-6 cursor-pointer shadow-xl hover:bg-[#047857] transition duration-150" title="Upload Back Image">
                            <span class="fa fa-camera text-xl"></span>
                        </label>
                    </div>
                    <input id="card-back-upload" type="file" class="hidden" wire:model='document_back_upload' />
                    <x-input-error :messages="$errors->get('document_back_upload')" class="mt-8" />
                </div>

            </div>

            {{-- Navigation Buttons --}}
            <div class="flex justify-between items-center pt-8 border-t mt-10">
                <x-secondary-button class="rounded-xl px-8 w-fit shadow-md hover:border-[#059669]" type="button" wire:click.prevent="$set('currentStep', 1)">
                    <span class="fa fa-chevron-left mr-2"></span> <strong>Previous</strong>
                </x-secondary-button>
                <x-primary-button class="rounded-xl px-8 w-fit bg-[#059669] hover:bg-[#047857] shadow-md" type="submit">
                    <strong>Next</strong> <span class="fa fa-chevron-right ml-2"></span>
                </x-primary-button>
            </div>

        </form>

        @elseif ($currentStep === 3)
        <x-kyc.verify-step3 />
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>

<script language="JavaScript">
    function openWebcam() {

        document.getElementById("webcam").style.display = 'block';
        document.getElementById("captured_image").style.display = 'none';
        
        Webcam.set({
            height: 350,
            border_radius: 10,
            image_format: 'jpeg',
            jpeg_quality: 90,
        });
        
        Webcam.attach('#my_camera');
    }
    
    function take_snapshot() {
        Webcam.snap( function(data_uri) {
            $(".image-tag").val(data_uri);
            document.getElementById('results').innerHTML = '<img src="'+data_uri+'"/>';
            @this.set('faceCamPhoto', data_uri, true);
            document.getElementById("captured_image").style.display = 'block';
            document.getElementById("webcam").style.display = 'none';
        });
    }
</script>
@endpush