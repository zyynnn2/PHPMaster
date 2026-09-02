@extends('layouts.app')

@section('content')

<div id="templatesModule" class="module-content">

    <!-- ================================================= -->
    <!-- HEADER -->
    <!-- ================================================= -->

    <div class="header">

        <div>

            <h1 class="page-title">
                Templates
            </h1>

            <p class="page-subtitle">
                Ready-to-use PHP project templates
            </p>

        </div>

        <button
            class="mobile-toggle"
            type="button"
        >
            <i class="fas fa-bars"></i>
        </button>

    </div>


    <!-- ================================================= -->
    <!-- TEMPLATES GRID -->
    <!-- ================================================= -->

    <div
        class="templates-grid"
        id="templatesContainer"
    >

        @forelse($templates as $template)

            <div class="template-card">

                <h3>
                    {{ $template->title }}
                </h3>

                @if($template->description)

                    <p>
                        {{ $template->description }}
                    </p>

                @endif

                <button
                    type="button"
                    class="btn-primary load-template-btn"
                    data-template-id="{{ $template->id }}"
                >
                    <i class="fas fa-folder-open"></i>
                    Load Template
                </button>

            </div>

        @empty

            <div class="template-card">

                <h3>
                    No templates available
                </h3>

                <p>
                    Templates will appear here once they are added.
                </p>

            </div>

        @endforelse

    </div>

</div>

<script src="{{ asset('js/templates.js') }}"></script>

@endsection