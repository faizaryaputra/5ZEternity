<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>5Zeternity</title>
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-[#1f1f1f] text-gray-200 font-sans flex h-screen overflow-hidden relative">

    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-black bg-opacity-90 p-4 flex flex-col justify-between transition-all duration-300 ease-in-out z-20">
        <div>
            <div class="flex items-center justify-between mb-6">
                <img src="{{ asset('images/5Z.png') }}" alt="5Zeternity Logo" class="w-10 h-10 object-contain shadow-xl" />
                <button onclick="toggleSidebar()" class="text-yellow-400 hover:text-yellow-300 text-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 12l18-12v24z" />
                    </svg>
                </button>
            </div>

            <button class="bg-yellow-500 hover:bg-yellow-400 text-black px-4 py-2 rounded w-full mb-4 transition">+ Chat Baru</button>
            <div class="text-sm text-gray-400">Belum ada riwayat.</div>
        </div>
        <footer class="text-sm text-gray-500 mt-4">
            © 2025 5Zeternity
        </footer>
    </aside>

    <!-- Mini Sidebar -->
    <div id="miniSidebar" class="hidden w-16 bg-black h-full flex items-center justify-center cursor-pointer z-40" onclick="toggleSidebar()">
        <img src="{{ asset('images/5Z.png') }}" alt="Open Sidebar" class="w-10 h-10 object-contain hover:scale-110 transition" />
    </div>

    <!-- Chat Section -->
    <main class="flex-1 flex flex-col justify-between bg-[#2d2d2d] relative">
        <!-- Header -->
        <div class="border-b border-[#444654] p-4 flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-yellow-500">5Zeternity</h1>
        </div>

        <!-- Chat Box -->
        <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4 scroll-smooth">
            <div class="flex items-start gap-3">
                <img src="{{ asset('images/icons-ai-48.png') }}" class="w-8 h-8 rounded-full" alt="AI" />
                <div class="bg-[#3b3b3b]/60 backdrop-blur-md p-4 rounded-lg max-w-2xl shadow-md">
                    <strong class="text-yellow-400">5Zeternity:</strong> Halo! Ada yang bisa saya bantu hari ini?
                </div>
            </div>
        </div>

        <!-- Chat Form -->
        <form id="chat-form" class="border-t border-[#444654] p-4 bg-[#1f1f1f] z-10">
            @csrf
            <div class="flex gap-2">
                <input type="text" name="message" placeholder="Tanyakan apa saja..." class="flex-1 px-4 py-3 rounded-md bg-[#3a3a3c] text-white focus:outline-none focus:ring focus:ring-yellow-500" />
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-400 text-black px-4 py-2 rounded font-semibold transition-all">Kirim</button>
            </div>
        </form>
    </main>

    <!-- Script -->
    <script>
        const chatBox = document.getElementById('chat-box');

        document.getElementById('chat-form').addEventListener('submit', async function (e) {
            e.preventDefault();

            const input = document.querySelector('input[name="message"]');
            const message = input.value.trim();
            if (message === '') return;

            // User bubble
            const userWrap = document.createElement('div');
            userWrap.className = "flex items-start gap-3 justify-end";
            userWrap.innerHTML = `
                <div class="bg-[#4b4b4b] p-4 rounded-lg max-w-2xl text-right">
                    <strong class="text-gray-300">Kamu:</strong> ${message}
                </div>
                <img src="{{ asset('images/icons-user-48.png') }}" class="w-8 h-8 rounded-full" alt="User" />
            `;
            chatBox.appendChild(userWrap);

            // Reset input
            input.value = '';
            chatBox.scrollTop = chatBox.scrollHeight;

            // Typing indicator
            const typingWrap = document.createElement('div');
            typingWrap.className = "flex items-start gap-3 typing-indicator";
            typingWrap.innerHTML = `
                <img src="{{ asset('images/icons-ai-48.png') }}" class="w-8 h-8 rounded-full" alt="AI" />
                <div class="bg-[#2f2f2f] p-4 rounded-lg max-w-2xl italic text-gray-400">
                    <strong class="text-yellow-400">5Zeternity:</strong> sedang mengetik...
                </div>
            `;
            chatBox.appendChild(typingWrap);
            chatBox.scrollTop = chatBox.scrollHeight;

            // Fetch AI
            try {
                const res = await fetch("{{ url('/chat/ask') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message })
                });

                const data = await res.json();
                chatBox.removeChild(typingWrap);

                const botWrap = document.createElement('div');
                botWrap.className = "flex items-start gap-3";
                botWrap.innerHTML = `
                    <img src="{{ asset('images/icons-ai-48.png') }}" class="w-8 h-8 rounded-full" alt="AI" />
                    <div class="bg-[#3b3b3b]/60 backdrop-blur-md p-4 rounded-lg max-w-2xl shadow-md">
                        <strong class="text-yellow-400">5Zeternity:</strong> ${data.reply}
                    </div>
                `;
                chatBox.appendChild(botWrap);
                chatBox.scrollTop = chatBox.scrollHeight;
            } catch (err) {
                chatBox.removeChild(typingWrap);
                alert("Gagal terhubung ke AI.");
            }
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const miniSidebar = document.getElementById('miniSidebar');
            sidebar.classList.toggle('hidden');
            miniSidebar.classList.toggle('hidden');
        }
    </script>
</body>
</html>
