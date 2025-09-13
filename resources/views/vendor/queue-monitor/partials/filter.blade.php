<form action="" method="get">
    <div class="row g-3">
        <div class="col-md-4">
            <label for="filter_status" class="form-label">@lang('Status')</label>
            <select name="status" id="filter_status" class="form-control">

                <option @if ($filters['status'] === null) selected @endif value="">
                    @lang('All')
                </option>

                @foreach ($statuses as $status => $statusName)
                    <option @if ($filters['status'] === $status) selected @endif value="{{ $status }}">
                        {{ $statusName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label for="filter_queues" class="form-label">@lang('Queues')</label>
            <select name="queue" id="filter_queues" class="form-control">
                <option value="all"> All </option>
                @foreach ($queues as $queue)
                    <option @if ($filters['queue'] === $queue) selected @endif value="{{ $queue }}">
                        {{ e($queue) }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <label for="filterName" class="form-label">@lang('Job name')</label>
            <input type="search" class="form-control" id="filter_name" name="name"
                value="{{ $filters['name'] ?? null }}" placeholder="ExampleJob">
        </div>

        @if (env('QUEUE_CONNECTION_MONITOR_SHOW_CUSTOM_DATA'))
            <div class="col-md-4">
                <label for="filter_custom_data" class="form-label">@lang('Custom Data')</label>
                <input type="text" id="filter_custom_data" name="custom_data"
                    value="{{ $filters['custom_data'] ?? null }}" placeholder="Example Custom Data"
                    class="form-control">
            </div>
        @endif

        <div class="col-md-12">
            <div class="d-flex justify-content-center">
                <button type="submit" class="btn btn-primary m-2">
                    @lang('Apply Filter')
                </button>

                <a href="{{ route('queue-monitor::index') }}" class="btn btn-secondary m-2">
                    @lang('Reset Filter')
                </a>
            </div>
        </div>
    </div>
</form>
