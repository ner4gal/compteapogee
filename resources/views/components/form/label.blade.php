@props(['for' => null, 'required' => true, 'tag' => 'label'])

<{{ $tag }} class="form-label" @if ($for) for="{{ $for }}" @endif>{{ $slot }}@if ($required) <span class="uit-req" aria-hidden="true">*</span>@endif</{{ $tag }}>
