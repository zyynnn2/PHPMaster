@extends('layouts.app')

@section('content')

<div class="module-content">

    <!-- HEADER -->

    <div class="header">

        <div>
            <h1 class="page-title">
                Submission History
            </h1>

            <p class="page-subtitle">
                View your previous exercise submissions
            </p>
        </div>

        <a
            href="{{ route('exercises') }}"
            class="btn-sm"
        >
            <i class="fas fa-code"></i>
            Exercises
        </a>

    </div>


    <!-- SUBMISSION HISTORY -->

    <div class="management-card">

        <h3>
            <i class="fas fa-history"></i>
            Your Submissions
        </h3>


        @if($submissions->count() === 0)

            <div class="empty-state">

                <i class="fas fa-history"></i>

                <p>
                    You haven't submitted any exercises yet.
                </p>

                <a
                    href="{{ route('exercises') }}"
                    class="btn-add"
                    style="display:inline-block;margin-top:15px;text-decoration:none;"
                >
                    <i class="fas fa-code"></i>
                    Start Practicing
                </a>

            </div>

        @else

            <div class="submission-list">

                @foreach($submissions as $submission)

                    @php
                        $result = [];

                        if ($submission->result) {
                            $result = json_decode(
                                $submission->result,
                                true
                            ) ?? [];
                        }
                    @endphp


                    <div class="list-item">

                        <!-- TOP -->

                        <div class="item-header">

                            <span class="item-title">

                                <i class="fas fa-code"></i>

                                {{ $submission->exercise->title ?? 'Deleted Exercise' }}

                            </span>


                            @if($submission->status === 'passed')

                                <span class="badge badge-success">
                                    Passed
                                </span>

                            @elseif($submission->status === 'failed')

                                <span class="badge badge-hard">
                                    Needs Improvement
                                </span>

                            @else

                                <span class="badge badge-medium">
                                    Submitted
                                </span>

                            @endif

                        </div>


                        <!-- FEEDBACK -->

                        <div class="item-desc">

                            {{ $result['feedback'] ?? 'No feedback available yet.' }}

                        </div>


                        <!-- META -->

                        <div class="item-meta">

                            <span>

                                <i class="far fa-calendar"></i>

                                {{ $submission->created_at->format('M d, Y') }}

                            </span>


                            <span>

                                <i class="far fa-clock"></i>

                                {{ $submission->created_at->format('h:i A') }}

                            </span>


                            @if($submission->exercise)

                                <span>

                                    <i class="fas fa-layer-group"></i>

                                    {{ ucfirst($submission->exercise->difficulty) }}

                                </span>

                            @endif

                        </div>


                        <!-- ACTION -->

                        <div class="action-buttons">

    @if($submission->exercise)
        <a
            href="{{ route('submissions.show', $submission->id) }}"
            class="btn-sm btn-edit"
            style="text-decoration:none;"
        >
            <i class="fas fa-eye"></i>
            View Submission
        </a>
    @endif

    {{-- DELETE ONLY IF PASSED --}}
    @if($submission->status === 'passed')
        <form
            action="{{ route('submissions.destroy', $submission->id) }}"
            method="POST"
            style="display:inline;"
            onsubmit="return confirm('Are you sure you want to delete this passed submission?');"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="btn-sm"
                style="
                    background:#ef4444;
                    color:#fff;
                    border:none;
                    cursor:pointer;
                    text-decoration:none;
                "
            >
                <i class="fas fa-trash"></i>
                Delete
            </button>
        </form>
    @endif

</div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

</div>

@endsection