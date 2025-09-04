<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support AI - Your Intelligent Agent</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1c1c3a, #0c0c1e);
            color: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .support-ui-container {
            width: 95%;
            max-width: 800px;
            height: 95vh;
            max-height: 900px;
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(20px) saturate(180%);
            border-radius: 30px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            padding: 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-weight: 600;
            font-size: 1.6rem;
            color: #8e8eec;
        }

        /* Scrollable chat area */
        .chat-history {
            flex-grow: 1;
            padding: 20px 30px;
            overflow-y: auto;
            scroll-behavior: smooth;
        }
        .chat-history::-webkit-scrollbar { display: none; }

        .message-container {
            display: flex;
            margin-bottom: 15px;
            align-items: flex-end;
        }

        .message-container.agent { justify-content: flex-start; }
        .message-container.user { justify-content: flex-end; }

        .message-bubble {
            max-width: 75%;
            padding: 12px 18px;
            border-radius: 20px;
            line-height: 1.5;
        }

        .message-container.user .message-bubble {
            background-color: #8e8eec;
            color: white;
            border-bottom-right-radius: 5px;
        }

        .message-container.agent .message-bubble {
            background-color: rgba(255, 255, 255, 0.08);
            color: #e0e0e0;
            border-bottom-left-radius: 5px;
        }

        /* Fixed input area */
        .chat-input-area {
            padding: 20px 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            gap: 15px;
            background: rgba(255, 255, 255, 0.05);
        }

        .chat-input {
            flex-grow: 1;
            padding: 12px 20px;
            border-radius: 25px;
            border: 1px solid rgba(255,255,255,0.15);
            background: rgba(255,255,255,0.08);
            color: #e0e0e0;
            outline: none;
        }

        .action-icon-button {
            background: #8e8eec;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="support-ui-container">
        <div class="header">AI Support</div>

        <div class="chat-history" id="chat-history">
            <div class="message-container agent">
                <div class="message-bubble">Hello! I am Support AI, your intelligent assistant. How can I help you today?</div>
            </div>
        </div>

        <div class="chat-input-area">
            <input type="text" class="chat-input" id="user-input" placeholder="Type your message...">
            <button class="action-icon-button" id="send-button">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>

    <script>
        const sendButton = document.getElementById('send-button');
        const userInput = document.getElementById('user-input');
        const chatHistory = document.getElementById('chat-history');

        function addUserMessage(message) {
            const userMsg = document.createElement('div');
            userMsg.className = 'message-container user';
            userMsg.innerHTML = `<div class="message-bubble">${message}</div>`;
            chatHistory.appendChild(userMsg);
            chatHistory.scrollTop = chatHistory.scrollHeight;
        }

        // Event listeners are attached in the script below via handleSend
    </script>

<script>
    const CHAT_URL = '{{ route('chat') }}';
    function addAgentMessage(message) {
        const agentMsg = document.createElement('div');
        agentMsg.className = 'message-container agent';
        agentMsg.innerHTML = `<div class="message-bubble">${message}</div>`;
        chatHistory.appendChild(agentMsg);
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    function sendMessageToAI(message) {
        fetch(CHAT_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') 
                    ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                    : ''
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.message) {
                addAgentMessage(data.message);
            } else {
                addAgentMessage("Sorry, I couldn't understand that.");
            }
        })
        .catch(error => {
            addAgentMessage("Error communicating with AI.");
        });
    }

    // Add CSRF token meta if not present (for Laravel)
    if (!document.querySelector('meta[name="csrf-token"]')) {
        const token = '{{ csrf_token() }}';
        const meta = document.createElement('meta');
        meta.name = 'csrf-token';
        meta.content = token;
        document.head.appendChild(meta);
    }

    function handleSend() {
        const message = userInput.value.trim();
        if (message !== '') {
            addUserMessage(message);
            sendMessageToAI(message);
            userInput.value = '';
        }
    }

    sendButton.addEventListener('click', handleSend);

    userInput.addEventListener('keypress', (e) => {
        if(e.key === 'Enter' && userInput.value.trim() !== '') {
            handleSend();
        }
    });
</script>
</body>
</html>
