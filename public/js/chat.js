document.addEventListener("DOMContentLoaded", function () {

    const chatMessages = document.getElementById("chatMessages");
    const chatInput = document.getElementById("chatInput");
    const sendButton = document.getElementById("sendMessage");

    const quickQuestions =
        document.querySelectorAll(".quick-chat-item");

    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");


    // ============================================================
    // SEND MESSAGE
    // ============================================================

    async function sendMessage(message) {
    message = message.trim();

    if (!message) {
        return;
    }

    addMessage(message, "user");

    chatInput.value = "";

    sendButton.disabled = true;
    chatInput.disabled = true;

    const aiMessage = addMessage("", "ai");

    const aiContent =
        aiMessage.querySelector(".message-content");

    aiContent.innerHTML = `
        <span class="chat-loading">
            Thinking...
        </span>
    `;

    try {
        const response = await fetch("/chat-tutor", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({
                message: message
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to get AI response."
            );
        }

        aiContent.innerHTML =
            formatAIResponse(data.response);

        scrollToBottom();

    } catch (error) {

        console.error(
            "Chat Tutor Error:",
            error
        );

        aiContent.textContent =
            "Sorry, I couldn't connect to the AI tutor.\n\n" +
            error.message;

    } finally {

        sendButton.disabled = false;
        chatInput.disabled = false;
        chatInput.focus();
    }
}


    // ============================================================
    // ADD MESSAGE
    // ============================================================

    function addMessage(message, type) {

        const messageWrapper =
            document.createElement("div");

        messageWrapper.className =
            "chat-message";


        const avatar =
            document.createElement("div");

        avatar.className =
            "message-avatar";

        avatar.textContent =
            type === "ai"
                ? "AI"
                : "You";


        const content =
            document.createElement("div");

        content.className =
            "message-content " + type;


        if (type === "ai") {

            content.innerHTML =
                message
                    ? formatAIResponse(message)
                    : "";

        } else {

            content.textContent =
                message;
        }


        messageWrapper.appendChild(
            avatar
        );

        messageWrapper.appendChild(
            content
        );

        chatMessages.appendChild(
            messageWrapper
        );


        scrollToBottom();


        return messageWrapper;
    }


    // ============================================================
    // FORMAT AI RESPONSE
    // ============================================================

    function formatAIResponse(text) {

        let safeText =
            escapeHtml(text);


        // PHP code blocks
        safeText =
            safeText.replace(
                /```php\s*([\s\S]*?)```/gi,
                '<pre class="chat-code"><code>$1</code></pre>'
            );


        // Generic code blocks
        safeText =
            safeText.replace(
                /```\s*([\s\S]*?)```/g,
                '<pre class="chat-code"><code>$1</code></pre>'
            );


        // Bold
        safeText =
            safeText.replace(
                /\*\*(.*?)\*\*/g,
                "<strong>$1</strong>"
            );


        // Inline code
        safeText =
            safeText.replace(
                /`([^`]+)`/g,
                "<code>$1</code>"
            );


        // New lines
        safeText =
            safeText.replace(
                /\n/g,
                "<br>"
            );


        return safeText;
    }


    // ============================================================
    // ESCAPE HTML
    // ============================================================

    function escapeHtml(text) {

        const div =
            document.createElement("div");

        div.textContent =
            text ?? "";

        return div.innerHTML;
    }


    // ============================================================
    // SCROLL
    // ============================================================

    function scrollToBottom() {

        chatMessages.scrollTop =
            chatMessages.scrollHeight;
    }


    // ============================================================
    // SEND BUTTON
    // ============================================================

    sendButton?.addEventListener(
        "click",
        function () {

            sendMessage(
                chatInput.value
            );
        }
    );


    // ============================================================
    // ENTER TO SEND
    // SHIFT + ENTER = NEW LINE
    // ============================================================

    chatInput?.addEventListener(
        "keydown",
        function (event) {

            if (
                event.key === "Enter" &&
                !event.shiftKey
            ) {

                event.preventDefault();

                sendMessage(
                    chatInput.value
                );
            }
        }
    );


    // ============================================================
    // QUICK QUESTIONS
    // ============================================================

    quickQuestions.forEach(
        function (item) {

            item.addEventListener(
                "click",
                function () {

                    const question =
                        item.dataset.question;


                    if (!question) {
                        return;
                    }


                    chatInput.value =
                        question;


                    sendMessage(
                        question
                    );
                }
            );
        }
    );

});