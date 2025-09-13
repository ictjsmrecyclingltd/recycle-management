@php
    use romanzipp\QueueMonitor\Enums\MonitorStatus;
@endphp
<div class="table-responsive mb-2">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>@lang('Status')</th>
                <th>@lang('Job')</th>
                <th>@lang('Details')</th>
                @if (env('QUEUE_CONNECTION_MONITOR_SHOW_CUSTOM_DATA'))
                    <th>@lang('Custom Data')</th>
                @endif
                <th>@lang('Progress')</th>
                <th>@lang('Duration')</th>
                <th>@lang('Started')</th>
                <th>@lang('Error')</th>
                @if (env('QUEUE_CONNECTION_MONITOR_ALLOW_DELETE') || env('QUEUE_CONNECTION_MONITOR_ALLOW_RETRY'))
                    <th>
                    </th>
                @endif
            </tr>

        </thead>

        <tbody>
            @forelse($jobs as $job)
                <tr>
                    <td>
                        @include('queue-monitor::partials.job-status', ['status' => $job->status])
                    </td>

                    <td>
                        {{ $job->getBaseName() }}
                        <span>
                            #{{ $job->job_id }}
                        </span>
                    </td>

                    <td>
                        <div class="text-xs">
                            <span class="text-secondary">@lang('Queue'):</span>
                            <span class="font-semibold">{{ $job->queue }}</span>
                        </div>

                        <div class="text-xs">
                            <span class="text-secondary">@lang('Attempt'):</span>
                            <span class="font-semibold">{{ $job->attempt }}</span>
                        </div>

                        @if ($job->retried)
                            <div class="text-xs py-2">
                                <span class="text-secondary">@lang('Retried')</span>
                            </div>
                        @endif
                    </td>

                    @if (env('QUEUE_CONNECTION_MONITOR_SHOW_CUSTOM_DATA'))
                        <td>
                            <textarea rows="4" class="form-control" readonly>{{ json_encode($job->getData(), JSON_PRETTY_PRINT) }}</textarea>
                        </td>
                    @endif

                    <td>
                        @if ($job->progress !== null)
                            <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="0"
                                aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $job->progress }}0%"></div>
                            </div>

                            <div class="flex justify-center mt-1 text-secondary">
                                {{ $job->progress }}%
                            </div>
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $job->getElapsedInterval()->format('%H:%I:%S') }}</td>

                    <td>{{ $job->started_at?->diffForHumans() }}</td>

                    <td>
                        @if ($job->status != MonitorStatus::SUCCEEDED && $job->exception_message !== null)
                            <textarea rows="4" class="form-control" readonly>{{ $job->exception_message }}</textarea>
                        @else
                            -
                        @endif
                    </td>

                    @if (env('QUEUE_CONNECTION_MONITOR_ALLOW_DELETE') || env('QUEUE_CONNECTION_MONITOR_ALLOW_RETRY'))
                        <td>
                            @if (env('QUEUE_CONNECTION_MONITOR_ALLOW_RETRY') && $job->canBeRetried())
                                <form action="{{ route('queue-monitor::retry', [$job]) }}" method="post">
                                    @csrf
                                    @method('patch')
                                    <button class="btn btn-secondary">
                                        @lang('Retry')
                                    </button>
                                </form>
                            @endif

                            @if (env('QUEUE_CONNECTION_MONITOR_ALLOW_DELETE') && $job->isFinished())
                                <form action="{{ route('queue-monitor::destroy', [$job]) }}" method="post">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger">
                                        @lang('Delete')
                                    </button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="100">
                        <div class="text-center">
                            @lang('No Jobs')
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($jobs->hasPages())
    <div class="p-2">
        {{ $jobs->links() }}
    </div>
@endif
