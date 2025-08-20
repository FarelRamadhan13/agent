@props(['messages'])

@if (!empty($messages) && is_array($messages))
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ($messages as $message)
            @if (is_string($message))
                <li>{{ $message }}</li>
            @elseif (is_array($message))
                {{-- kalau ada array dalam array --}}
                @foreach ($message as $subMessage)
                    <li>{{ $subMessage }}</li>
                @endforeach
            @endif
        @endforeach
    </ul>
@endif