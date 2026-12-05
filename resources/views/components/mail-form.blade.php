@props(['prefix' => 'k'])

@php
  $strings = __('site.layout.form_strings');
@endphp

<form data-mailform method="POST" action="{{ route('contact.send') }}" novalidate class="grid gap-5 sm:grid-cols-2" aria-label="{{ $strings['aria_label'] }}">
  @csrf
  <div aria-hidden="true" inert style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
    <label for="{{ $prefix }}-hp-note">Leave this field blank</label>
    <input id="{{ $prefix }}-hp-note" name="hp_contact_note" type="text" value="" tabindex="-1" autocomplete="new-password" data-lpignore="true" data-1p-ignore="true">
  </div>
  <div>
    <label class="mb-1.5 block font-semibold text-ink" for="{{ $prefix }}-name">{{ $strings['name'] }} *</label>
    <input class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink focus:border-navy focus:outline-2 focus:outline-navy" id="{{ $prefix }}-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" minlength="2" maxlength="120" required>
  </div>
  <div>
    <label class="mb-1.5 block font-semibold text-ink" for="{{ $prefix }}-firma">{{ $strings['company'] }}</label>
    <input class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink focus:border-navy focus:outline-2 focus:outline-navy" id="{{ $prefix }}-firma" name="firma" type="text" value="{{ old('firma') }}" autocomplete="organization" maxlength="120">
  </div>
  <div>
    <label class="mb-1.5 block font-semibold text-ink" for="{{ $prefix }}-mail">{{ $strings['email'] }} *</label>
    <input class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink focus:border-navy focus:outline-2 focus:outline-navy" id="{{ $prefix }}-mail" name="mail" type="email" value="{{ old('mail') }}" autocomplete="email" maxlength="254" required>
  </div>
  <div>
    <label class="mb-1.5 block font-semibold text-ink" for="{{ $prefix }}-tel">{{ $strings['phone'] }} *</label>
    <input class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink focus:border-navy focus:outline-2 focus:outline-navy" id="{{ $prefix }}-tel" name="tel" type="tel" value="{{ old('tel') }}" autocomplete="tel" minlength="5" maxlength="40" required>
  </div>
  <div class="sm:col-span-2">
    <label class="mb-1.5 block font-semibold text-ink" for="{{ $prefix }}-msg">{{ $strings['message'] }} *</label>
    <textarea class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink focus:border-navy focus:outline-2 focus:outline-navy" id="{{ $prefix }}-msg" name="msg" rows="5" minlength="10" maxlength="5000" required>{{ old('msg') }}</textarea>
  </div>
  <div class="sm:col-span-2 flex flex-wrap items-center gap-4">
    <button type="submit" class="inline-flex items-center justify-center rounded-full px-6 py-3 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 bg-navy text-white hover:bg-navy-deep focus-visible:outline-navy disabled:cursor-not-allowed disabled:opacity-60">{{ $strings['submit'] }}</button>
    @if (session('contact_success'))
      <p class="form-status text-base font-medium text-navy" role="status" aria-live="polite">{{ session('contact_success') }}</p>
    @elseif (session('contact_error'))
      <p class="form-status text-base font-medium text-raspberry" role="status" aria-live="polite">{{ session('contact_error') }}</p>
    @elseif ($errors->any())
      <p class="form-status text-base font-medium text-raspberry" role="status" aria-live="polite">{{ $errors->first() }}</p>
    @else
      <p class="form-status text-base font-medium" role="status" aria-live="polite"></p>
    @endif
  </div>
</form>
