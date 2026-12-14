{{-- Numbered card grouping related fields. Extra attributes go on the body (e.g. data-student-table). --}}
@props(['step' => null, 'title', 'description' => null])

@php $headingId = 'section-' . \Illuminate\Support\Str::slug($title); @endphp

<section class="uit-section" aria-labelledby="{{ $headingId }}">
    <div class="uit-section-header">
        @if ($step)
            <span class="uit-section-step" aria-hidden="true">{{ $step }}</span>
        @endif
        <div>
            <h2 id="{{ $headingId }}">{{ $title }}</h2>
            @if ($description)
                <p>{{ $description }}</p>
            @endif
        </div>
    </div>
    <div {{ $attributes->merge(['class' => 'uit-section-body']) }}>
        {{ $slot }}
    </div>
</section>
