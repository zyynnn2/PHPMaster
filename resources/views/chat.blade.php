@extends('layouts.app')

@section('content')

<div id="chatModule" class="module-content">


    <!-- ================================================= -->
    <!-- HEADER -->
    <!-- ================================================= -->

    <div class="header">

        <div>

            <h1 class="page-title">
                AI Chat Tutor
            </h1>

            <p class="page-subtitle">
                Ask questions and learn PHP interactively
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
    <!-- CHAT LAYOUT -->
    <!-- ================================================= -->

    <div class="chat-layout">


        <!-- ================================================= -->
        <!-- MAIN CHAT -->
        <!-- ================================================= -->

        <div class="chat-container">


            <!-- MESSAGES -->

            <div
                class="chat-messages"
                id="chatMessages"
            >

                <!-- AI MESSAGE -->

                <div class="chat-message">

                    <div class="message-avatar">
                        AI
                    </div>


                    <div class="message-content ai">

                        Hello! I'm your AI PHP Tutor.
                        Ask anything!

                    </div>

                </div>

            </div>


            <!-- ================================================= -->
            <!-- INPUT -->
            <!-- ================================================= -->

            <div class="chat-input-container">

                <div class="chat-input">


                    <textarea
                        id="chatInput"
                        placeholder="Ask me..."
                    ></textarea>


                    <button
                        type="button"
                        class="send-btn"
                        id="sendMessage"
                    >

                        Send

                    </button>


                </div>

            </div>


        </div>


        <!-- ================================================= -->
        <!-- QUICK CHAT SIDEBAR -->
        <!-- ================================================= -->

        <div class="quick-chat-sidebar">


            <h3>
                Quick Q&A
            </h3>


            <div
                class="quick-chat-item"
                data-question="What are PHP variables?"
            >

                📌 What are PHP variables?

            </div>


            <div
                class="quick-chat-item"
                data-question="How to connect to MySQL?"
            >

                🗄️ MySQL connection

            </div>


            <div
                class="quick-chat-item"
                data-question="Explain PHP arrays"
            >

                📚 Explain arrays

            </div>


        </div>


    </div>


</div>
<script src="{{ asset('js/chat.js') }}"></script>
@endsection