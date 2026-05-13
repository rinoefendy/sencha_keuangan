@props(['items' => []])

@if (count($items))
    <nav {{ $attributes->merge(['class' => 'sencha-breadcrumb-trail', 'aria-label' => 'Breadcrumb']) }}>
        @foreach ($items as $index => $item)
            @if ($index > 0)
                <span class="sencha-breadcrumb-sep" aria-hidden="true">/</span>
            @endif
            @if (! empty($item['url']))
                <a href="{{ $item['url'] }}" class="sencha-breadcrumb-link">{{ $item['label'] }}</a>
            @else
                <span @class(['sencha-breadcrumb-current' => $loop->last])>{{ $item['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
