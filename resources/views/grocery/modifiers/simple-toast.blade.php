@if (isset($message))
    <div x-init="setTimeout(() => $el.innerHTML = '', 5000)">
        <div
            class="alert text-bg-success position-absolute mt-2"
            style="transform: rotate(45deg); width: 16px; height: 16px; z-index: 100;"
        ></div>
        <div class="alert text-bg-success position-absolute end-0 mt-4" style="width: 250px; z-index: 100;">
            {{ $message }}
            @if ($type === 'add')
                <img src="{{ asset('assets/imgs/work/thank-you.gif') }}" alt="thank you" class="mt-4 d-block" />
            @elseif ($type === 'remove')
                <img src="{{ asset('assets/imgs/work/cry.gif') }}" alt="thank you" class="mt-4 d-block" />
            @elseif ($type === 'order')
                <img src="{{ asset('assets/imgs/work/celebration.gif') }}" alt="thank you" class="mt-4 d-block" />
            @endif
        </div>
    </div>
@endif
