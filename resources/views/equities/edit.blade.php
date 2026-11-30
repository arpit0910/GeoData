@extends('layouts.app')

@section('content')
<div class="mb-8">
    <a href="{{ route('equities.index') }}" class="text-sm font-bold text-gray-500 hover:text-indigo-600 transition-colors mb-2 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Back to Equities
    </a>
    <h1 class="text-3xl font-black text-gray-900 dark:text-white tracking-tight">Edit Equity</h1>
    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium">Update company details, exchange symbols, classification, and trading parameters for {{ $equity->isin }}.</p>
</div>

<div class="max-w-4xl">
    <div class="bg-white dark:bg-[#0f172a]/80 backdrop-blur-xl border border-gray-200 dark:border-white/5 rounded-2xl shadow-sm overflow-hidden p-8">
        <form action="{{ route('equities.update', $equity->id) }}" method="POST">
            @csrf
            @method('PUT')

            @php
                $inputClass = 'w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all';
                $labelClass = 'block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2';
                $indexMembershipValue = old(
                    'index_membership',
                    is_array($equity->index_membership) ? implode(', ', $equity->index_membership) : ''
                );
            @endphp

            <h2 class="text-sm font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-4">Company &amp; Identification</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="{{ $labelClass }}">ISIN (Read Only)</label>
                    <input type="text" value="{{ $equity->isin }}" disabled
                        class="w-full bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-xl px-4 py-3 text-sm text-gray-400 cursor-not-allowed">
                </div>

                <div>
                    <label class="{{ $labelClass }}">CIN</label>
                    <input type="text" name="cin" value="{{ old('cin', $equity->cin) }}" class="{{ $inputClass }}">
                    @error('cin') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $equity->company_name) }}" required class="{{ $inputClass }}">
                    @error('company_name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Short Name</label>
                    <input type="text" name="short_name" value="{{ old('short_name', $equity->short_name) }}" class="{{ $inputClass }}">
                    @error('short_name') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Company Website</label>
                    <input type="url" name="company_website" value="{{ old('company_website', $equity->company_website) }}" placeholder="https://example.com" class="{{ $inputClass }}">
                    @error('company_website') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Logo / Icon URL</label>
                    <input type="url" name="logo_url" value="{{ old('logo_url', $equity->logo_url) }}" placeholder="https://example.com/icon.svg" class="{{ $inputClass }}">
                    @error('logo_url') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}">Company Profile (About)</label>
                    <textarea name="company_profile" rows="4" class="{{ $inputClass }}">{{ old('company_profile', $equity->company_profile) }}</textarea>
                    @error('company_profile') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-sm font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-4 pt-6 border-t border-gray-100 dark:border-white/5">Exchange &amp; Classification</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="{{ $labelClass }}">NSE Symbol</label>
                    <input type="text" name="nse_symbol" value="{{ old('nse_symbol', $equity->nse_symbol) }}" class="{{ $inputClass }}">
                    @error('nse_symbol') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">BSE Symbol</label>
                    <input type="text" name="bse_symbol" value="{{ old('bse_symbol', $equity->bse_symbol) }}" class="{{ $inputClass }}">
                    @error('bse_symbol') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Series</label>
                    <input type="text" name="series" value="{{ old('series', $equity->series) }}" placeholder="e.g. EQ, BE, B" class="{{ $inputClass }}">
                    @error('series') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Security Type</label>
                    <input type="text" name="security_type" value="{{ old('security_type', $equity->security_type) }}" class="{{ $inputClass }}">
                    @error('security_type') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Exchange Status</label>
                    <input type="text" name="status" value="{{ old('status', $equity->status) }}" placeholder="e.g. Active, Suspended" class="{{ $inputClass }}">
                    @error('status') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Sector</label>
                    <input type="text" name="sector" value="{{ old('sector', $equity->sector) }}" class="{{ $inputClass }}">
                    @error('sector') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Industry</label>
                    <input type="text" name="industry" value="{{ old('industry', $equity->industry) }}" class="{{ $inputClass }}">
                    @error('industry') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Basic Industry</label>
                    <input type="text" name="basic_industry" value="{{ old('basic_industry', $equity->basic_industry) }}" class="{{ $inputClass }}">
                    @error('basic_industry') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}">Index Membership (Comma-separated)</label>
                    <input type="text" name="index_membership" value="{{ $indexMembershipValue }}" placeholder="e.g. NIFTY_50, NIFTY_100" class="{{ $inputClass }}">
                    @error('index_membership') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-sm font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-4 pt-6 border-t border-gray-100 dark:border-white/5">Valuation &amp; Listing</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="{{ $labelClass }}">Market Cap Value</label>
                    <input type="text" name="market_cap" value="{{ old('market_cap', $equity->market_cap) }}" placeholder="e.g. ₹ 1,23,456 Cr" class="{{ $inputClass }}">
                    @error('market_cap') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Market Cap Category</label>
                    <input type="text" name="market_cap_category" value="{{ old('market_cap_category', $equity->market_cap_category) }}" placeholder="e.g. Large Cap" class="{{ $inputClass }}">
                    @error('market_cap_category') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Face Value</label>
                    <input type="number" step="0.01" name="face_value" value="{{ old('face_value', $equity->face_value) }}" class="{{ $inputClass }}">
                    @error('face_value') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Listing Date</label>
                    <input type="date" name="listing_date" value="{{ old('listing_date', $equity->listing_date ? $equity->listing_date->format('Y-m-d') : '') }}" class="{{ $inputClass }}">
                    @error('listing_date') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-4">Active Status</label>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative">
                                <input type="radio" name="is_active" value="1" class="sr-only" {{ old('is_active', $equity->is_active) == 1 ? 'checked' : '' }}>
                                <div class="w-5 h-5 border-2 border-gray-300 dark:border-white/10 rounded-full group-hover:border-indigo-500 transition-all"></div>
                                <div class="absolute inset-1 bg-indigo-600 rounded-full scale-0 transition-transform peer-checked:scale-100 hidden"></div>
                            </div>
                            <span class="ml-2 text-sm font-bold {{ old('is_active', $equity->is_active) == 1 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500' }}">Active</span>
                        </label>
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative">
                                <input type="radio" name="is_active" value="0" class="sr-only" {{ old('is_active', $equity->is_active) == 0 ? 'checked' : '' }}>
                                <div class="w-5 h-5 border-2 border-gray-300 dark:border-white/10 rounded-full group-hover:border-indigo-500 transition-all"></div>
                            </div>
                            <span class="ml-2 text-sm font-bold {{ old('is_active', $equity->is_active) == 0 ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-500' }}">Inactive</span>
                        </label>
                    </div>
                </div>
            </div>

            <h2 class="text-sm font-black uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-4 pt-6 border-t border-gray-100 dark:border-white/5">Trading &amp; Margin Parameters</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="{{ $labelClass }}">Market Lot</label>
                    <input type="number" min="0" name="market_lot" value="{{ old('market_lot', $equity->market_lot) }}" class="{{ $inputClass }}">
                    @error('market_lot') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Qty Multiplier</label>
                    <input type="number" step="0.0001" min="0" name="qty_multiplier" value="{{ old('qty_multiplier', $equity->qty_multiplier) }}" class="{{ $inputClass }}">
                    @error('qty_multiplier') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">NSE Tick Size</label>
                    <input type="number" step="0.0001" min="0" name="nse_tick_size" value="{{ old('nse_tick_size', $equity->nse_tick_size) }}" class="{{ $inputClass }}">
                    @error('nse_tick_size') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">BSE Tick Size</label>
                    <input type="number" step="0.0001" min="0" name="bse_tick_size" value="{{ old('bse_tick_size', $equity->bse_tick_size) }}" class="{{ $inputClass }}">
                    @error('bse_tick_size') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">NSE Freeze Quantity</label>
                    <input type="number" step="0.01" min="0" name="nse_freeze_quantity" value="{{ old('nse_freeze_quantity', $equity->nse_freeze_quantity) }}" class="{{ $inputClass }}">
                    @error('nse_freeze_quantity') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">BSE Freeze Quantity</label>
                    <input type="number" step="0.01" min="0" name="bse_freeze_quantity" value="{{ old('bse_freeze_quantity', $equity->bse_freeze_quantity) }}" class="{{ $inputClass }}">
                    @error('bse_freeze_quantity') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">MTF Enabled</label>
                    @php $mtfOld = old('mtf_enabled', $equity->mtf_enabled === null ? '' : ($equity->mtf_enabled ? '1' : '0')); @endphp
                    <select name="mtf_enabled" class="{{ $inputClass }}">
                        <option value="" @selected($mtfOld === '')>Not set</option>
                        <option value="1" @selected($mtfOld === '1')>Yes</option>
                        <option value="0" @selected($mtfOld === '0')>No</option>
                    </select>
                    @error('mtf_enabled') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">MTF Bracket</label>
                    <input type="number" step="0.01" min="0" name="mtf_bracket" value="{{ old('mtf_bracket', $equity->mtf_bracket) }}" class="{{ $inputClass }}">
                    @error('mtf_bracket') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">CAS Eligible</label>
                    @php $casOld = old('cas_eligible', $equity->cas_eligible === null ? '' : ($equity->cas_eligible ? '1' : '0')); @endphp
                    <select name="cas_eligible" class="{{ $inputClass }}">
                        <option value="" @selected($casOld === '')>Not set</option>
                        <option value="1" @selected($casOld === '1')>Yes</option>
                        <option value="0" @selected($casOld === '0')>No</option>
                    </select>
                    @error('cas_eligible') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Intraday Margin</label>
                    <input type="number" step="0.01" min="0" name="intraday_margin" value="{{ old('intraday_margin', $equity->intraday_margin) }}" class="{{ $inputClass }}">
                    @error('intraday_margin') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Intraday Leverage</label>
                    <input type="number" step="0.01" min="0" name="intraday_leverage" value="{{ old('intraday_leverage', $equity->intraday_leverage) }}" class="{{ $inputClass }}">
                    @error('intraday_leverage') <p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100 dark:border-white/5">
                <button type="submit"
                    class="px-8 py-3 text-sm font-black rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-all shadow-lg hover:scale-[1.02] active:scale-[0.98]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    input[type="radio"]:checked + div { border-color: #4f46e5; }
    input[type="radio"]:checked + div::after { content: ''; position: absolute; width: 0.5rem; height: 0.5rem; background: #4f46e5; border-radius: 50%; top: 50%; left: 50%; transform: translate(-50%, -50%); }
</style>

@endsection
