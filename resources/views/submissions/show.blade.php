@extends('layouts.app')

@section('content')

@php
    $result = [];

    if ($submission->result) {
        $result = json_decode(
            $submission->result,
            true
        ) ?? [];
    }
@endphp


<div class="module-content">

    <!-- HEADER -->

    <div class="header">

        <div>

            <h1 class="page-title">
                Submission Details
            </h1>

            <p class="page-subtitle">
                Review your submitted solution
            </p>

        </div>


        <a
            href="{{ route('submissions.history') }}"
            class="btn-sm"
            style="text-decoration:none;"
        >

            <i class="fas fa-arrow-left"></i>

            Back to History

        </a>

    </div>


    <!-- SUBMISSION CARD -->

    <div class="management-card">


        <!-- EXERCISE -->

        <div style="margin-bottom:25px;">

            <h2>

                {{ $submission->exercise->title ?? 'Exercise' }}

            </h2>


            <p style="margin-top:8px;">

                {{ $submission->exercise->description ?? 'No description available.' }}

            </p>

        </div>



        <!-- INFORMATION -->

        <div
            style="
                display:grid;
                grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
                gap:15px;
                margin-bottom:25px;
            "
        >


            <!-- STATUS -->

            <div class="stat-card">

                <div class="stat-label">

                    <i class="fas fa-circle-check"></i>

                    Status

                </div>


                <div
                    style="
                        margin-top:8px;
                        font-weight:600;
                    "
                >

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

            </div>



            <!-- DATE -->

            <div class="stat-card">

                <div class="stat-label">

                    <i class="fas fa-calendar"></i>

                    Submitted

                </div>


                <div
                    style="
                        margin-top:8px;
                        font-weight:600;
                    "
                >

                    {{ $submission->created_at->format('M d, Y') }}

                </div>

            </div>



            <!-- TIME -->

            <div class="stat-card">

                <div class="stat-label">

                    <i class="fas fa-clock"></i>

                    Time

                </div>


                <div
                    style="
                        margin-top:8px;
                        font-weight:600;
                    "
                >

                    {{ $submission->created_at->format('h:i A') }}

                </div>

            </div>

        </div>



        <!-- STUDENT CODE -->

        <div style="margin-top:25px;">

            <h3>

                <i class="fas fa-code"></i>

                Submitted Code

            </h3>


            <pre
                style="
                    margin-top:15px;
                    padding:20px;
                    border-radius:10px;
                    overflow:auto;
                    background:#111827;
                    color:#f3f4f6;
                    line-height:1.6;
                    font-family:monospace;
                    white-space:pre-wrap;
                "
            ><code>{{ $submission->code }}</code></pre>

        </div>



        <!-- GEMINI FEEDBACK -->

        <div style="margin-top:30px;">

            <h3>

                <i class="fas fa-robot"></i>

                AI Evaluation

            </h3>


            <!-- FEEDBACK -->

            <div
                style="
    margin-top:15px;
    padding:20px;
    border-radius:10px;
    background:#111827;
    color:#f9fafb;
"
            >

                <strong>
                    Feedback
                </strong>

                <p style="margin-top:10px;">

                    {{ $result['feedback'] ?? 'No feedback available.' }}

                </p>

            </div>



            <!-- ERROR -->

            @if(!empty($result['error']) && $result['error'] !== 'None')

                <div
                    style="
    margin-top:15px;
    padding:20px;
    border-radius:10px;
    background:#111827;
    color:#f9fafb;
"
                >

                    <strong>
                        <i class="fas fa-triangle-exclamation"></i>
                        Problem Found
                    </strong>

                    <p style="margin-top:10px;">

                        {{ $result['error'] }}

                    </p>

                </div>

            @endif



            <!-- SUGGESTION -->

            @if(!empty($result['suggestion']))

                <div
                   style="
    margin-top:15px;
    padding:20px;
    border-radius:10px;
    background:#111827;
    color:#f9fafb;
"
                >

                    <strong>
                        <i class="fas fa-lightbulb"></i>
                        Suggestion
                    </strong>

                    <p style="margin-top:10px;">

                        {{ $result['suggestion'] }}

                    </p>

                </div>

            @endif

        </div>



        <!-- ACTION -->

        <div style="margin-top:25px;">

            @if($submission->exercise)

                <a
                    href="{{ route('exercises.show', $submission->exercise_id) }}"
                    class="btn-add"
                    style="
                        text-decoration:none;
                        display:inline-block;
                    "
                >

                    <i class="fas fa-code"></i>

                    Try Exercise Again

                </a>

            @endif

        </div>


    </div>

</div>

@endsection