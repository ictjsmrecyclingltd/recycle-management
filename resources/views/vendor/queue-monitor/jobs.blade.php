<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @if (env('QUEUE_CONNECTION_MONITOR_REFRESH_INTERVAL'))
            <meta http-equiv="refresh" content="{{ env('QUEUE_CONNECTION_MONITOR_REFRESH_INTERVAL') }}">
        @endif
        <link href="{{ env('APP_FAVICON') }}" rel="icon" loading="lazy">

        <title>@lang('Queue Monitor')</title>

        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset("assets/css/back-office/layout.css") }}">
        {{-- <link href="{{ asset('vendor/queue-monitor/app.css') }}" rel="stylesheet"> --}}
    </head>

    <body>
        <nav class="bg-body-tertiary p-3 fixed-top">
            <div class="container">
                <div class="row row-cols-1 row-cols-sm-2 align-items-center">
                    <div class="col order-sm-1 text-sm-start">
                        @lang('Queue Monitor')
                    </div>
                    <div class="col order-sm-2 text-sm-end">
                        <a href="{{ route('auth-user.dashboard.index') }}" class="text-dark text-decoration-none">
                            {{ env('APP_NAME') }}
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="container main-container mobile">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <h6>{{ __('Last :days days', ['days' => env('QUEUE_CONNECTION_MONITOR_METRICS_TIMEFRAM') ?? 14]) }}
                            </h6>
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                                @foreach ($metrics->all() as $metric)
                                    <div class="col">
                                        @include('queue-monitor::partials.metrics-card', [
                                            'metric' => $metric,
                                        ])
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-12">
                            <h3 class="text-gray mb-2">
                                @lang('Filter')
                            </h3>
                            @include('queue-monitor::partials.filter', [
                                'filters' => $filters,
                            ])
                        </div>

                        <div class="col-md-12">
                            <h2 class="text-gray mb-2">
                                @lang('Jobs')
                            </h2>

                            @include('queue-monitor::partials.table', [
                                'jobs' => $jobs,
                            ])

                            @if (env('QUEUE_CONNECTION_MONITOR_ALLOW_PURGE'))
                                <div class="mt-2">
                                    <form action="{{ route('queue-monitor::purge') }}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-danger">
                                            @lang('Delete all entries')
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </main>

        <footer id="footer" class="footer p-2">
            <div class="container">
                <div class="row g-3">
                    <div class="col-md-6 order-sm-1 text-sm-start">
                        <div class="copyright">
                            &copy; {{ __('Copyright') }} <strong><span>{{ env('APP_NAME') }}</span></strong>.
                        </div>
                    </div>

                    <div class="col-md-6 order-sm-1 text-sm-end">
                        <div class="credits">
                            {{ __('Develop by') }} <a
                                href="https://www.facebook.com/tahmid.farzan007/">{{ __('Seikh Md Tahmid Farzan') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    </body>

</html>
