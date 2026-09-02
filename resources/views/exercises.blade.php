@extends('layouts.app')

@section('content')

<div id="exercisesModule" class="module-content">

    <!-- HEADER -->
    <div class="header">

        <div>
            <h1 class="page-title">
                Exercises
            </h1>

            <p class="page-subtitle">
                Practice your PHP programming skills
            </p>
        </div>

        <button
            class="mobile-toggle"
            type="button"
        >
            <i class="fas fa-bars"></i>
        </button>

    </div>


    <!-- EXERCISES -->
    <div
        class="exercises-grid"
        id="exercisesContainer"
    >

        @forelse($exercises as $exercise)

            <div
                class="exercise-card {{ !$exercise->is_unlocked ? 'locked' : '' }}"
            >

                <!-- CARD HEADER -->
                <div class="exercise-card-header">

                    <div class="exercise-icon">

                        @if($exercise->is_unlocked)

                            <i class="fas fa-code"></i>

                        @else

                            <i class="fas fa-lock"></i>

                        @endif

                    </div>

                    <span class="badge badge-{{ $exercise->difficulty }}">
                        {{ ucfirst($exercise->difficulty) }}
                    </span>

                </div>


                <!-- TITLE -->
                <h3 class="exercise-title">
                    {{ $exercise->title }}
                </h3>


                <!-- DESCRIPTION -->
                <p class="exercise-description">
                    {{ $exercise->description }}
                </p>


                <!-- STATUS -->
                @if($exercise->is_completed)

                    <div class="exercise-status completed">
                        <i class="fas fa-check-circle"></i>
                        Completed
                    </div>

                @elseif($exercise->is_unlocked)

                    <div class="exercise-status unlocked">
                        <i class="fas fa-unlock"></i>
                        Unlocked
                    </div>

                @else

                    <div class="exercise-status locked-status">
                        <i class="fas fa-lock"></i>
                        Locked
                    </div>

                @endif


                <!-- BUTTON -->
                @if($exercise->is_unlocked)

                    <a
                        href="{{ route('exercises.show', $exercise->id) }}"
                        class="exercise-button"
                    >
                        @if($exercise->is_completed)
                            Review Exercise
                        @else
                            Start Exercise
                        @endif

                        <i class="fas fa-arrow-right"></i>
                    </a>

                @else

                    <button
                        type="button"
                        class="exercise-button locked-button"
                        disabled
                    >
                        <i class="fas fa-lock"></i>
                        Locked
                    </button>

                @endif

            </div>

        @empty

            <div class="empty-state">

                <i class="fas fa-code"></i>

                <h3>
                    No exercises available
                </h3>

                <p>
                    Exercises will appear here once your instructor publishes them.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection