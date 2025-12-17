<!DOCTYPE html>
<html>
<head>
    <title>Delickate DB assistant</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial; padding: 40px; background: #f8f9fa; }
        .chat-box { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 8px; display: flex; flex-direction: column; height: 80vh; }
        #chatHistory { overflow-y: auto; flex-grow: 1; padding-bottom: 20px; }
        .msg { margin-bottom: 15px; padding: 10px 15px; border-radius: 6px; max-width: 75%; }
        .user { background: #eceae8; color: black; margin-left: auto; }
        .ai { background: #28282812; color: #000; }
        textarea { width: 100%; height: 80px; margin-top: 10px; padding: 10px; }
        .btn { padding: 10px 20px; background: #28282812; color: black; border: none; cursor: pointer; border-radius: 4px; margin-top: 5px; }
        .loading { color: #777; padding: 10px; }
    </style>
</head>

<body>
<div class="chat-box">
    <h2>Delickate DB assistant</h2>

    <div id="chatHistory"></div>

    <div id="loading" class="loading" style="display:none;">Thinking...</div>

    <textarea id="message" placeholder="Type your message..."></textarea>
    <button class="btn" id="sendBtn">Send</button>
</div>

<script>
document.getElementById('sendBtn').addEventListener('click', sendMessage);

async function sendMessage() {
    let message = document.getElementById('message').value;
    let csrf = document.querySelector('meta[name="csrf-token"]').content;

    if (!message.trim()) return;

    appendMessage(message, "user");
    document.getElementById('message').value = "";
    appendMessage("", "ai");  // create empty AI bubble
    const aiBubble = document.querySelector(".msg.ai:last-child");

    document.getElementById('loading').style.display = 'block';

    const response = await fetch("{{ route('chat.send') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrf
        },
        body: JSON.stringify({ message })
    });

    const reader = response.body.getReader();
    const decoder = new TextDecoder();

    while (true) {
        const { done, value } = await reader.read();
        if (done) break;
        aiBubble.innerText += decoder.decode(value);
        autoScroll();
    }

    document.getElementById('loading').style.display = 'none';
}

function appendMessage(text, sender) {
    let box = document.getElementById('chatHistory');
    let div = document.createElement('div');
    div.classList.add('msg', sender);
    div.innerText = text;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

function autoScroll() {
    const box = document.getElementById("chatHistory");
    box.scrollTop = box.scrollHeight;
}

</script>
</body>
</html>
