<div class="card shadow-sm">
    <div class="card-body p-2">
        <p class="text-sm m-0 p-0 fw-bold">{{ __($metric->title) }}:</p>
        <p class="text-sm m-0 p-0">
            @if ($metric->previousValue !== null)
                <b
                    class="text-sm  {{ $metric->hasChanged() ? ($metric->hasIncreased() ? 'text-success' : 'text-red') : 'text-gray' }}">
                    @if ($metric->hasChanged())
                        @if ($metric->hasIncreased())
                            @lang('Up from')
                        @else
                            @lang('Down from')
                        @endif
                    @else
                        @lang('No change from')
                    @endif
                    {{ $metric->format($metric->previousValue) }} {{ __('to') }}
                </b>
            @endif
            {{ $metric->format($metric->value) }}
        </p>
    </div>
</div>
