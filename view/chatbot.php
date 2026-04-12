<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot | Sahtek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d6efd; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; flex-direction: column; height: 100vh; }
        .navbar { background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,.05); z-index: 1030; }
        .navbar-brand { font-weight: 600; color: var(--primary-blue) !important; }
        .chat-container { flex-grow: 1; overflow-y: auto; padding: 20px; padding-top: 100px; padding-bottom: 90px; }
        .message-bubble { max-width: 75%; padding: 12px 18px; border-radius: 20px; margin-bottom: 15px; font-size: 0.95rem; }
        .msg-bot { background-color: white; border: 1px solid #e9ecef; color: #333; border-bottom-left-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,.02); }
        .msg-user { background-color: var(--primary-blue); color: white; border-bottom-right-radius: 4px; margin-left: auto; }
        .chat-input-area { position: fixed; bottom: 0; width: 100%; background: white; padding: 15px; box-shadow: 0 -2px 10px rgba(0,0,0,.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand text-primary fw-bold d-flex align-items-center gap-2" href="patient_dashboard.php"><i class="bi bi-heart-pulse-fill"></i> Sahtek 🤖</a>
        </div>
    </nav>

    <div class="container chat-container" id="chatBox">
        <div class="message-bubble msg-bot">
            Hello! I'm your virtual medical assistant. I can help you with general health inquiries or guide you on how to book an appointment. How can I assist you today?
        </div>
    </div>

    <div class="chat-input-area">
        <div class="container">
            <form class="d-flex align-items-center" onsubmit="sendMessage(event)">
                <input type="text" class="form-control rounded-pill me-2 px-4 py-2" id="messageInput" placeholder="Type your message here..." required>
                <button type="submit" class="btn btn-primary rounded-circle" style="width: 45px; height: 45px;">
                    ➤
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function sendMessage(e) {
            e.preventDefault();
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            if(!message) return;

            const chatBox = document.getElementById('chatBox');
            
            // Add User Message
            const userDiv = document.createElement('div');
            userDiv.className = 'message-bubble msg-user';
            userDiv.textContent = message;
            chatBox.appendChild(userDiv);

            input.value = '';
            window.scrollTo(0, document.body.scrollHeight);

            // TODO: Connect to backend logic for chatbot response
            // Mock Bot Response
            setTimeout(() => {
                const botDiv = document.createElement('div');
                botDiv.className = 'message-bubble msg-bot';
                botDiv.innerHTML = 'I am a simple demo bot. You said: "<em>' + message + '</em>". To connect me to AI, update the backend API!';
                chatBox.appendChild(botDiv);
                window.scrollTo(0, document.body.scrollHeight);
            }, 1000);
        }
    </script>
</body>
</html>
