@extends('layouts.panel')

@section('heading', 'Site Branding, Company & Social Settings')

@section('content')
    <form action="{{ route('panel.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Branding, Logo & Favicon -->
            <div class="lg:col-span-6 bg-white border hairline-border p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b hairline-border">
                    <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Brand Identity, Logo &amp; Favicon</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Brand Name (Red Part) *</label>
                        <input type="text" name="brand_name_primary" value="{{ old('brand_name_primary', $settings['brand_name_primary']) }}" required
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Brand Name (Second Part)</label>
                        <input type="text" name="brand_name_accent" value="{{ old('brand_name_accent', $settings['brand_name_accent']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Brand Tagline</label>
                        <input type="text" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Title Tag Suffix</label>
                        <input type="text" name="site_title_suffix" value="{{ old('site_title_suffix', $settings['site_title_suffix']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t hairline-border">
                    <div class="space-y-2">
                        <label for="site-logo-input" class="block text-xs font-bold text-[#666666]">Upload Site Logo (optional)</label>
                        @php $hasSiteLogo = ! empty($settings['site_logo']); @endphp
                        <div id="site-logo-box" class="{{ $hasSiteLogo ? '' : 'hidden' }} p-2 bg-[#f7f7f7] border hairline-border space-y-1.5">
                            <div class="flex items-center gap-3">
                                <img id="site-logo-preview" src="{{ $hasSiteLogo ? \App\Services\MediaStorageService::url($settings['site_logo']) : '' }}" alt="Logo" class="h-10 border hairline-border bg-white p-1 object-contain">
                                @if($hasSiteLogo)
                                    <label class="text-xs text-[#ce0f2e] font-semibold flex items-center gap-1">
                                        <input type="checkbox" name="remove_logo" value="1"> Remove logo
                                    </label>
                                @endif
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <p id="site-logo-status" role="status" aria-live="polite" class="hidden text-[11px] font-semibold px-2 py-0.5 border"></p>
                                <button type="button" id="site-logo-clear" class="hidden px-2 py-0.5 border hairline-border bg-white text-[11px] font-bold text-[#ce0f2e] cursor-pointer">✕ Reset</button>
                            </div>
                        </div>
                        <input type="file" id="site-logo-input" name="site_logo" accept="image/*"
                               data-media-preview
                               data-preview-box="#site-logo-box"
                               data-preview-img="#site-logo-preview"
                               data-preview-status="#site-logo-status"
                               data-preview-clear="#site-logo-clear"
                               data-max-mb="2"
                               class="text-xs w-full file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:text-[#121212] hover:file:border-[#ce0f2e] file:cursor-pointer">
                        @error('site_logo') <p class="text-xs text-[#ce0f2e] font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="site-favicon-input" class="block text-xs font-bold text-[#666666]">Upload Favicon (.png / .ico / .svg)</label>
                        @php $hasSiteFavicon = ! empty($settings['site_favicon']); @endphp
                        <div id="site-favicon-box" class="{{ $hasSiteFavicon ? '' : 'hidden' }} p-2 bg-[#f7f7f7] border hairline-border space-y-1.5">
                            <img id="site-favicon-preview" src="{{ $hasSiteFavicon ? \App\Services\MediaStorageService::url($settings['site_favicon']) : '' }}" alt="Favicon" class="h-9 w-9 border hairline-border bg-white p-1 object-contain">
                            <div class="flex items-center justify-between gap-2">
                                <p id="site-favicon-status" role="status" aria-live="polite" class="hidden text-[11px] font-semibold px-2 py-0.5 border"></p>
                                <button type="button" id="site-favicon-clear" class="hidden px-2 py-0.5 border hairline-border bg-white text-[11px] font-bold text-[#ce0f2e] cursor-pointer">✕ Reset</button>
                            </div>
                        </div>
                        <input type="file" id="site-favicon-input" name="site_favicon" accept=".ico,.png,.svg,.webp"
                               data-media-preview
                               data-preview-box="#site-favicon-box"
                               data-preview-img="#site-favicon-preview"
                               data-preview-status="#site-favicon-status"
                               data-preview-clear="#site-favicon-clear"
                               data-max-mb="1"
                               class="text-xs w-full file:mr-2.5 file:px-3 file:py-1.5 file:border file:border-slate-300 file:bg-[#f7f7f7] file:text-xs file:font-bold file:text-[#121212] hover:file:border-[#ce0f2e] file:cursor-pointer">
                        @error('site_favicon') <p class="text-xs text-[#ce0f2e] font-semibold">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Company Details + Live TV & Weather City -->
            <div class="lg:col-span-6 bg-white border hairline-border p-6 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b hairline-border">
                    <span class="w-2 h-2 bg-[#121212]"></span>
                    <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Company Info, Weather &amp; Live TV</h2>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Company / Organization Name *</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" required
                           class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Footer About Text</label>
                    <textarea name="footer_about" rows="2" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">{{ old('footer_about', $settings['footer_about']) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Contact Email</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Contact Phone</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Office Address</label>
                    <input type="text" name="office_address" value="{{ old('office_address', $settings['office_address']) }}"
                           class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t hairline-border">
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Real-Time Weather City</label>
                        <select name="weather_city" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                            @foreach($cities as $cityKey => $cityInfo)
                                <option value="{{ $cityKey }}" @selected(($settings['weather_city'] ?? 'Patna') === $cityKey)>
                                    {{ $cityInfo['label'] }} ({{ $cityKey }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#666666] mb-1">Live TV Embed URL</label>
                        <input type="url" name="live_tv_url" value="{{ old('live_tv_url', $settings['live_tv_url']) }}"
                               class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Links -->
        <div class="bg-white border hairline-border p-6 shadow-xs">
            <div class="flex items-center gap-2 pb-3 mb-4 border-b hairline-border">
                <span class="w-2 h-2 bg-[#ce0f2e]"></span>
                <h2 class="text-xs font-bold uppercase tracking-widest text-[#121212]">Social Media Links (Shown in Website Footer)</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Facebook URL</label>
                    <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">X / Twitter URL</label>
                    <input type="url" name="social_twitter" value="{{ old('social_twitter', $settings['social_twitter']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Instagram URL</label>
                    <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">YouTube URL</label>
                    <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">WhatsApp Channel URL</label>
                    <input type="url" name="social_whatsapp" value="{{ old('social_whatsapp', $settings['social_whatsapp']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#666666] mb-1">Telegram Channel URL</label>
                    <input type="url" name="social_telegram" value="{{ old('social_telegram', $settings['social_telegram']) }}" class="w-full border hairline-border bg-[#f7f7f7] px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-[#ce0f2e] hover:bg-[#a50c25] text-white text-xs font-bold uppercase tracking-widest cursor-pointer transition">
                Save All Site Settings
            </button>
        </div>
    </form>
@endsection
