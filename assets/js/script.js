document.addEventListener('DOMContentLoaded', () => {
    // --- UI Elements ---
    const userInput = document.getElementById('userInput');
    const sendBtn = document.getElementById('sendBtn');
    const messagesBox = document.getElementById('messagesBox');
    const typingIndicator = document.getElementById('typingIndicator');

    // Sidebar & Navigation
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const navItems = document.querySelectorAll('.nav-item');
    const viewSections = document.querySelectorAll('.view-section');

    // Actions
    const clearChatBtn = document.getElementById('clearChatBtn');
    const addFavBtn = document.getElementById('addFavBtn');
    const factoryResetBtn = document.getElementById('factoryResetBtn');
    const settingNickname = document.getElementById('settingNickname');

    // State
    let chatHistory = [];
    let favorites = JSON.parse(localStorage.getItem('bolaBro_favorites')) || [];
    let userNickname = localStorage.getItem('bolaBro_nickname') || 'Bro';

    // --- INITIALIZATION ---
    function init() {
        userInput.focus();
        updateNicknameUI();
        renderFavorites();
        loadSettings();
    }

    init();

    // --- EVENT LISTENERS ---

    // 1. Navigation Logic
    navItems.forEach(item => {
        item.addEventListener('click', () => {
            const targetId = item.getAttribute('data-target');
            if (targetId) {
                switchView(targetId);
                // Update specific header titles based on view if needed, 
                // but we have separate headers in HTML now.
            }

            // Mobile: Close sidebar on click
            if (window.innerWidth <= 900) {
                sidebar.classList.remove('active');
            }
        });
    });

    function switchView(viewId) {
        // Update Nav State
        navItems.forEach(nav => {
            if (nav.getAttribute('data-target') === viewId) {
                nav.classList.add('active');
            } else {
                nav.classList.remove('active');
            }
        });

        // Update Section Visibility
        viewSections.forEach(section => {
            if (section.id === viewId) {
                section.classList.add('active');
            } else {
                section.classList.remove('active');
            }
        });
    }

    // 2. Chat Logic
    sendBtn.addEventListener('click', () => sendMessage());
    userInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    // Mobile Menu
    if (mobileMenuBtn && sidebar) {
        mobileMenuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 900) {
                if (!sidebar.contains(e.target) && !mobileMenuBtn.contains(e.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });
    }

    // Clear Chat
    if (clearChatBtn) {
        clearChatBtn.addEventListener('click', () => {
            if (confirm('Yakin mau hapus semua chat bro?')) {
                chatHistory = [];
                // Remove all dynamic messages (keep welcome)
                const messages = messagesBox.querySelectorAll('.message');
                messages.forEach((msg, index) => {
                    if (index > 0) msg.remove();
                });
            }
        });
    }

    // 3. Stats Quick Prompts
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('click', () => {
            const prompt = card.getAttribute('data-prompt');
            if (prompt) {
                switchView('chat-view'); // Go to chat
                userInput.value = prompt; // Set input (optional, or just send directly)
                sendMessage(); // Auto send
            }
        });
    });

    // 4. Favorites Logic
    if (addFavBtn) {
        addFavBtn.addEventListener('click', () => {
            const team = prompt("Masukkan nama Tim Favorit lo:");
            if (team && team.trim() !== "") {
                favorites.push(team.trim());
                saveFavorites();
                renderFavorites();
            }
        });
    }

    function saveFavorites() {
        localStorage.setItem('bolaBro_favorites', JSON.stringify(favorites));
    }

    function renderFavorites() {
        const list = document.getElementById('favoritesList');
        const emptyState = document.getElementById('emptyFavState');

        if (!list) return;
        list.innerHTML = '';

        if (favorites.length === 0) {
            emptyState.style.display = 'block';
        } else {
            emptyState.style.display = 'none';
            favorites.forEach((team, index) => {
                const card = document.createElement('div');
                card.className = 'fav-card';
                card.innerHTML = `
                    <button class="delete-fav-btn" onclick="removeFavorite(${index})"><i class="fa-solid fa-xmark"></i></button>
                    <i class="fa-solid fa-shirt team-icon"></i>
                    <h3>${team}</h3>
                `;
                // Note: inline onclick needs global function, better to add listener here
                const delBtn = card.querySelector('.delete-fav-btn');
                delBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    removeFavorite(index);
                });

                list.appendChild(card);
            });
        }
    }

    function removeFavorite(index) {
        if (confirm('Hapus tim ini dari favorit?')) {
            favorites.splice(index, 1);
            saveFavorites();
            renderFavorites();
        }
    }

    // 5. Settings Logic
    function loadSettings() {
        if (settingNickname) {
            settingNickname.value = userNickname;
            settingNickname.addEventListener('input', (e) => {
                userNickname = e.target.value;
                localStorage.setItem('bolaBro_nickname', userNickname);
                updateNicknameUI();
            });
        }
    }

    function updateNicknameUI() {
        // Optional: Update Welcome message dynamically if we want
        // const welcomeMsg = document.querySelector('.message.ai strong');
        // if(welcomeMsg) welcomeMsg.innerText = userNickname; 
        // But the welcome message says "Gw Bola Bro", not the user's name.
        // Maybe we just store it for the prompt context.
    }

    if (factoryResetBtn) {
        factoryResetBtn.addEventListener('click', () => {
            if (confirm("WARNING: Ini bakal hapus SEMUA data lo (Chat, Favorit, Setting). Yakin?")) {
                localStorage.clear();
                window.location.reload();
            }
        });
    }

    // --- CORE MESSAGING FUNCTION ---
    async function sendMessage() {
        const text = userInput.value.trim();
        if (!text) return;

        // Add User Message
        appendMessage('user', text);

        // Add nickname to context if it's the first message or implicitly
        // We actally prepend the system prompt in PHP, but lets add user name in the content if needed?
        // Let's just update the local history.
        chatHistory.push({ role: "user", content: `[User: ${userNickname}] ${text}` });

        userInput.value = '';

        // Show Typing
        showTyping(true);

        try {
            const response = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ messages: chatHistory })
            });

            const data = await response.json();

            showTyping(false);

            if (data.status === 'success') {
                const aiReply = data.reply;
                appendMessage('ai', aiReply);
                chatHistory.push({ role: "assistant", content: aiReply });
            } else {
                appendMessage('ai', 'Error: ' + (data.message || 'Unknown error'));
            }

        } catch (error) {
            showTyping(false);
            appendMessage('ai', 'Koneksi error bro. Cek internet lo.');
            console.error(error);
        }
    }

    function appendMessage(sender, text) {
        const msgDiv = document.createElement('div');
        msgDiv.classList.add('message', sender);

        if (sender === 'ai') {
            if (typeof marked !== 'undefined') {
                msgDiv.innerHTML = marked.parse(text);
                if (typeof hljs !== 'undefined') {
                    msgDiv.querySelectorAll('pre code').forEach((block) => {
                        hljs.highlightElement(block);
                    });
                }
            } else {
                msgDiv.innerHTML = text.replace(/\n/g, '<br>');
            }
        } else {
            msgDiv.textContent = text;
        }

        messagesBox.insertBefore(msgDiv, typingIndicator);
        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    function showTyping(show) {
        if (show) {
            typingIndicator.style.display = 'flex';
            messagesBox.scrollTop = messagesBox.scrollHeight;
        } else {
            typingIndicator.style.display = 'none';
        }
    }
});
