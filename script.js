function sendMessage() {
    let inputField = document.getElementById("user-input");
    let chatBox = document.getElementById("chat-box");
    let message = inputField.value.trim();

    if (message === "") return;

    // User Message
    let userDiv = document.createElement("div");
    userDiv.className = "user-message";
    userDiv.textContent = message;
    chatBox.appendChild(userDiv);
    
    inputField.value = "";
    chatBox.scrollTop = chatBox.scrollHeight;

    // Loading Effect (Optional: Typing...)
    let loadingDiv = document.createElement("div");
    loadingDiv.className = "bot-message";
    loadingDiv.textContent = "Typing... 💖";
    loadingDiv.id = "loading-msg";
    chatBox.appendChild(loadingDiv);

    // Send to PHP
    let formData = new FormData();
    formData.append("message", message);

    fetch("chat.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json()) // දැන් අපි JSON බලාපොරොත්තු වෙනවා
    .then(data => {
        // Remove loading message
        let loadingMsg = document.getElementById("loading-msg");
        if (loadingMsg) loadingMsg.remove();

        // Bot Response
        let botDiv = document.createElement("div");
        botDiv.className = "bot-message";
        botDiv.textContent = data.reply;
        chatBox.appendChild(botDiv);
        chatBox.scrollTop = chatBox.scrollHeight;
    })
    .catch(error => {
        console.error("Error:", error);
        let loadingMsg = document.getElementById("loading-msg");
        if (loadingMsg) loadingMsg.textContent = "Error: Check Console 😢";
    });
}