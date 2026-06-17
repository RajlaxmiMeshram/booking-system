<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WhatsApp Webhook Bot Sandbox | Aura Luxury Spa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        zinc: {
                            850: '#202024',
                            950: '#09090b',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen font-sans">
    <div class="flex flex-col md:flex-row min-h-screen">
        
        <!-- Sidebar -->
        <div class="w-full md:w-80 bg-zinc-900 border-b md:border-b-0 md:border-r border-zinc-800 p-6 flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand -->
                <div class="mb-8">
                    <h1 class="text-2xl font-black bg-gradient-to-r from-amber-400 to-yellow-200 bg-clip-text text-transparent uppercase tracking-wider">
                        AURA ADMIN
                    </h1>
                    <p class="text-[10px] text-zinc-500 uppercase tracking-widest mt-1">Spa Management Platform</p>
                </div>

                <!-- Navigation -->
                <div class="space-y-2 mb-6">
                    <a href="{{ route('admin.appointments.index') }}" class="flex items-center gap-3 px-4 py-2.5 bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white rounded-xl font-medium transition-all text-sm border border-zinc-800/80">
                        <span>📅</span> Calendar Scheduler
                    </a>
                    <a href="{{ route('admin.whatsapp.sandbox') }}" class="flex items-center gap-3 px-4 py-2.5 bg-amber-500 text-zinc-950 rounded-xl font-bold transition-all text-sm">
                        <span>💬</span> WhatsApp Webhook Bot
                    </a>
                    <a href="/booking" class="flex items-center gap-3 px-4 py-2.5 bg-zinc-950/40 text-zinc-300 hover:bg-zinc-850 hover:text-white rounded-xl font-medium transition-all text-sm border border-zinc-800/80" target="_blank">
                        <span>🌐</span> Customer Booking UI
                    </a>
                </div>
                
                <div class="p-4 bg-zinc-950/40 border border-zinc-800/80 rounded-2xl text-xs text-zinc-400 space-y-2">
                    <div class="font-bold text-zinc-200 uppercase mb-1">💡 Sandbox Instructions</div>
                    <p>1. Type <b class="text-amber-400">Hi</b> or <b class="text-amber-400">Start</b> inside the phone simulator to initialize the chatbot booking flow.</p>
                    <p>2. Complete the steps to schedule a new appointment via chat.</p>
                    <p>3. Watch the logs pane on the right: outgoing messages (like Confirmation SMS) will appear in real-time!</p>
                </div>
            </div>

            <!-- Footer Meta -->
            <div class="pt-6 border-t border-zinc-800 text-[10px] text-zinc-500 uppercase tracking-wider">
                WhatsApp Bot Active
            </div>
        </div>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col md:flex-row min-h-screen">
            
            <!-- Left Pane: Smartphone Chat Simulator -->
            <div class="flex-1 p-6 sm:p-8 flex flex-col items-center justify-center bg-zinc-950 border-r border-zinc-900">
                <div class="w-full max-w-sm">
                    <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest mb-4 text-center">📱 WhatsApp Bot Simulator</h3>
                    
                    <!-- Phone Frame -->
                    <div class="bg-zinc-900 border-[6px] border-zinc-800 rounded-[3rem] shadow-2xl overflow-hidden aspect-[9/18.5] flex flex-col w-full max-w-[340px] mx-auto relative">
                        <!-- Top Notch -->
                        <div class="h-6 bg-zinc-900 w-full flex justify-center items-center relative z-20 shrink-0">
                            <div class="w-20 h-4 bg-zinc-850 rounded-b-xl"></div>
                        </div>

                        <!-- Chat Header -->
                        <div class="bg-zinc-850 px-4 py-3 border-b border-zinc-800 flex items-center gap-3 shrink-0">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-green-500 to-emerald-400 flex items-center justify-center text-sm font-black text-zinc-950">A</div>
                            <div>
                                <div class="text-xs font-bold text-zinc-100">Aura Luxury Spa</div>
                                <div class="text-[9px] text-green-400 font-semibold uppercase tracking-wider">Online Bot</div>
                            </div>
                        </div>

                        <!-- Chat Feed -->
                        <div id="chatFeed" class="flex-1 p-4 overflow-y-auto space-y-3 bg-zinc-950 flex flex-col justify-end text-xs">
                            <!-- Welcome bubble -->
                            <div class="max-w-[80%] bg-zinc-900 border border-zinc-800 text-zinc-200 rounded-2xl rounded-tl-none p-3 self-start">
                                Welcome to Aura Luxury Spa sandbox! Send <b class="text-amber-400">Hi</b> to start booking.
                            </div>
                        </div>

                        <!-- Chat Input -->
                        <form id="chatForm" onsubmit="sendChatMessage(event)" class="bg-zinc-900 border-t border-zinc-850 p-3 flex gap-2 shrink-0">
                            <input type="hidden" id="simulatorPhone" value="9876500000">
                            <input type="text" id="chatInput" class="flex-1 bg-zinc-950 border border-zinc-800 focus:border-green-500 rounded-full px-4 py-2 text-zinc-200 text-xs focus:outline-none" placeholder="Type message..." required autocomplete="off">
                            <button type="submit" class="w-8 h-8 rounded-full bg-green-500 hover:bg-green-400 text-zinc-950 flex items-center justify-center font-bold text-sm shrink-0">
                                ➔
                            </button>
                        </form>
                    </div>

                    <!-- Simulator Settings -->
                    <div class="mt-4 p-3 bg-zinc-900/40 border border-zinc-800/80 rounded-xl flex items-center justify-between text-xs max-w-[340px] mx-auto">
                        <span class="text-zinc-500">Phone Number:</span>
                        <input type="text" id="phoneConfig" value="9876500000" class="w-28 bg-zinc-950 border border-zinc-800 rounded px-2 py-0.5 text-zinc-200 text-center font-mono focus:outline-none" onchange="updateSimPhone(this.value)">
                    </div>
                </div>
            </div>

            <!-- Right Pane: Real-time Webhook & Message Logs -->
            <div class="w-full md:w-[480px] p-6 sm:p-8 bg-zinc-950/40 flex flex-col overflow-hidden">
                <div class="flex items-center justify-between mb-4 shrink-0">
                    <h3 class="text-sm font-bold text-zinc-400 uppercase tracking-widest">📋 Outgoing Message Logs</h3>
                    <span class="text-[9px] bg-indigo-500/10 border border-indigo-500/25 text-indigo-400 px-2 py-0.5 rounded uppercase font-bold tracking-wider">Real-time</span>
                </div>

                <!-- Logs List -->
                <div id="logsContainer" class="flex-1 bg-zinc-900/30 border border-zinc-800 rounded-3xl p-4 overflow-y-auto space-y-3 font-mono text-[10px]">
                    <div class="text-zinc-600 text-center py-12">Listening for incoming/outgoing WhatsApp webhooks...</div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scripting for Real-Time Sandbox Simulation -->
    <script>
        let phone = "9876500000";
        let messageHistoryCount = 0;

        function updateSimPhone(val) {
            phone = val.trim();
            document.getElementById('simulatorPhone').value = phone;
        }

        function sendChatMessage(e) {
            e.preventDefault();
            const input = document.getElementById('chatInput');
            const msg = input.value.trim();
            if (!msg) return;

            // Render user message bubble
            appendBubble(msg, 'user');
            input.value = '';

            // Post to simulator endpoint
            axios.post('/admin/whatsapp/simulate', {
                phone: phone,
                message: msg
            })
            .then(res => {
                // Poll logs immediately to fetch bot's reply
                pollMessages();
            })
            .catch(err => {
                console.error(err);
                appendBubble("❌ Connection Error. Webhook simulation failed.", "system");
            });
        }

        function appendBubble(text, sender) {
            const feed = document.getElementById('chatFeed');
            const bubble = document.createElement('div');
            bubble.className = "max-w-[80%] p-3 rounded-2xl ";
            
            if (sender === 'user') {
                bubble.className += "bg-green-600 text-white rounded-tr-none self-end";
            } else if (sender === 'bot') {
                bubble.className += "bg-zinc-900 border border-zinc-800 text-zinc-200 rounded-tl-none self-start";
            } else {
                bubble.className += "bg-red-950/20 border border-red-900/30 text-red-400 rounded-xl self-center text-center w-full";
            }

            bubble.innerHTML = text.replace(/\n/g, '<br>');
            feed.appendChild(bubble);
            feed.scrollTop = feed.scrollHeight;
        }

        // Poll WhatsApp Logs Table
        function pollMessages() {
            axios.get('/admin/whatsapp/messages')
                .then(res => {
                    const messages = res.data;
                    
                    // Render outgoing log entries in right panel
                    const container = document.getElementById('logsContainer');
                    container.innerHTML = '';
                    
                    if (messages.length === 0) {
                        container.innerHTML = '<div class="text-zinc-600 text-center py-12">No logs found in whatsapp_messages.</div>';
                        return;
                    }

                    // Feed update tracking for phone UI simulator
                    let lastSimBotReply = null;
                    
                    messages.forEach(m => {
                        // Create log node
                        const logNode = document.createElement('div');
                        logNode.className = "p-3 border rounded-xl space-y-2 " + 
                            (m.type === 'bot_reply' ? 'bg-zinc-900/50 border-zinc-800/80 text-zinc-300' : 'bg-amber-950/10 border-amber-900/20 text-amber-300');
                        
                        logNode.innerHTML = `
                            <div class="flex justify-between font-bold text-[9px] border-b border-zinc-850 pb-1">
                                <span class="uppercase">${m.type}</span>
                                <span class="text-zinc-500">${new Date(m.created_at).toLocaleTimeString()}</span>
                            </div>
                            <div class="text-[10px]"><b>TO:</b> ${m.to_number}</div>
                            <div class="whitespace-pre-wrap leading-relaxed">${m.message_body}</div>
                            <div class="flex items-center justify-between text-[8px] uppercase tracking-wider font-semibold text-zinc-500 mt-1">
                                <span>ID: ${m.whatsapp_message_id || 'N/A'}</span>
                                <span class="${m.status === 'sent' ? 'text-green-400' : 'text-red-400'}">${m.status}</span>
                            </div>
                        `;
                        container.appendChild(logNode);
                    });

                    // Scroll logs to bottom
                    container.scrollTop = container.scrollHeight;

                    // Automatically update phone view bubble if a new bot_reply is recorded for the session
                    const sessionReplies = messages.filter(m => m.to_number === phone);
                    if (sessionReplies.length > messageHistoryCount) {
                        const newReplies = sessionReplies.slice(messageHistoryCount);
                        newReplies.forEach(r => {
                            // Only display bot_reply and booking confirmations in the chat feed
                            if (r.type === 'bot_reply' || r.type === 'booking_confirm') {
                                appendBubble(r.message_body, 'bot');
                            }
                        });
                        messageHistoryCount = sessionReplies.length;
                    }
                });
        }

        // Initialize polling
        document.addEventListener('DOMContentLoaded', function() {
            pollMessages();
            // Start polling every 3 seconds
            setInterval(pollMessages, 3000);
        });
    </script>
</body>
</html>
