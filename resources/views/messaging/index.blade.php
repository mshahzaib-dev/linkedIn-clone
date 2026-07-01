@extends('layouts.app')
@section('title', 'Messaging - LinkedIn Clone')

@section('styles')
<style>
body { overflow: hidden; }
.messaging-layout {
    height: calc(100vh - 52px);
    display: flex;
}
.chat-list-panel {
    width: 336px;
    min-width: 336px;
    border-right: 1px solid #e0dfdc;
    background: #fff;
    display: flex;
    flex-direction: column;
}
.chat-main-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    background: #fff;
}
.chat-thread {
    display: flex;
    gap: 12px;
    padding: 12px 16px;
    cursor: pointer;
    border-bottom: 1px solid #f3f2ef;
    transition: background 0.1s;
}
.chat-thread:hover { background: #f3f2ef; }
.chat-thread.active { background: #eef3f8; }
.chat-thread.unread .chat-thread-name { font-weight: 700; }
.chat-thread.unread .chat-thread-preview { font-weight: 600; color: #333; }
.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 16px 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.chat-message-row { display: flex; align-items: flex-end; gap: 8px; }
.chat-message-row.sent { flex-direction: row-reverse; }
.msg-time { font-size: 11px; color: #999; padding: 0 4px; }
.chat-input-area {
    padding: 12px 16px;
    border-top: 1px solid #e0dfdc;
}
.chat-input {
    border: 1.5px solid #b0b0b0;
    border-radius: 20px;
    padding: 10px 16px;
    font-size: 14px;
    resize: none;
    width: 100%;
    outline: none;
    max-height: 120px;
}
.chat-input:focus { border-color: #0a66c2; }
.chat-search { background: #eef3f8; border: none; border-radius: 4px; padding: 8px 12px 8px 36px; width: 100%; font-size: 14px; }
.chat-search:focus { outline: none; background: #fff; box-shadow: 0 0 0 1.5px #0a66c2; }
</style>
@endsection

@section('content')
<div class="messaging-layout">

    <!-- CHAT LIST PANEL -->
    <div class="chat-list-panel">
        <!-- Header -->
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Messaging</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-link text-li-muted p-0"><i class="bi bi-sliders fs-5"></i></button>
                <button class="btn btn-link text-li-muted p-0"><i class="bi bi-pencil-square fs-5"></i></button>
            </div>
        </div>

        <!-- Search -->
        <div class="p-3 border-bottom">
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:10px;top:50%;transform:translateY(-50%);color:#888;"></i>
                <input type="text" class="chat-search" placeholder="Search messages">
            </div>
        </div>

        <!-- Tabs -->
        <div class="d-flex border-bottom">
            <button class="btn btn-link text-dark fw-bold fs-13 px-3 py-2 border-bottom border-2 border-dark rounded-0">Focused</button>
            <button class="btn btn-link text-li-muted fs-13 px-3 py-2 rounded-0">Other</button>
        </div>

        <!-- Chat Threads -->
        <div class="overflow-auto flex-grow-1">
            @php
            $threads = [
                ['name' => 'Ali Hassan', 'avatar' => 'AH', 'preview' => 'Sure, let\'s catch up tomorrow!', 'time' => '2m', 'unread' => 2, 'online' => true, 'active' => true],
                ['name' => 'Fatima Khan', 'avatar' => 'FK', 'preview' => 'The project looks great btw 👍', 'time' => '1h', 'unread' => 1, 'online' => true, 'active' => false],
                ['name' => 'Sarah Johnson', 'avatar' => 'SJ', 'preview' => 'You: Thanks for connecting!', 'time' => '3h', 'unread' => 0, 'online' => false, 'active' => false],
                ['name' => 'TechCorp HR', 'avatar' => 'TC', 'preview' => 'We\'d love to schedule an interview', 'time' => '1d', 'unread' => 0, 'online' => false, 'active' => false],
                ['name' => 'Usman Malik', 'avatar' => 'UM', 'preview' => 'You: Check the GitHub link', 'time' => '2d', 'unread' => 0, 'online' => true, 'active' => false],
                ['name' => 'Omar Siddiqui', 'avatar' => 'OS', 'preview' => 'Absolutely agree with that!', 'time' => '3d', 'unread' => 0, 'online' => false, 'active' => false],
            ];
            @endphp
            @foreach($threads as $thread)
            <div class="chat-thread {{ $thread['active'] ? 'active' : '' }} {{ $thread['unread'] ? 'unread' : '' }}"
                 onclick="document.querySelectorAll('.chat-thread').forEach(t=>t.classList.remove('active'));this.classList.add('active');">
                <div class="position-relative flex-shrink-0">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($thread['avatar']) }}&background=random&size=48"
                         class="avatar avatar-md" alt="">
                    @if($thread['online'])
                    <span class="position-absolute bottom-0 end-0" style="width:12px;height:12px;background:#57b85a;border:2px solid #fff;border-radius:50%;"></span>
                    @endif
                </div>
                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="chat-thread-name" style="font-size:14px;">{{ $thread['name'] }}</span>
                        <span class="text-li-muted" style="font-size:12px;white-space:nowrap;">{{ $thread['time'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="chat-thread-preview text-li-muted text-truncate" style="font-size:12px;max-width:200px;">
                            {{ $thread['preview'] }}
                        </span>
                        @if($thread['unread'] > 0)
                        <span class="badge rounded-pill bg-danger" style="font-size:10px;">{{ $thread['unread'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- MAIN CHAT PANEL -->
    <div class="chat-main-panel">
        <!-- Chat Header -->
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="position-relative">
                    <img src="https://ui-avatars.com/api/?name=AH&background=random&size=40"
                         class="avatar" style="width:40px;height:40px;" alt="">
                    <span class="position-absolute bottom-0 end-0" style="width:12px;height:12px;background:#57b85a;border:2px solid #fff;border-radius:50%;"></span>
                </div>
                <div>
                    <div class="fw-bold" style="font-size:15px;">Ali Hassan</div>
                    <div class="text-success fs-12">Active now</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-link text-li-muted p-1"><i class="bi bi-telephone fs-5"></i></button>
                <button class="btn btn-link text-li-muted p-1"><i class="bi bi-camera-video fs-5"></i></button>
                <button class="btn btn-link text-li-muted p-1"><i class="bi bi-info-circle fs-5"></i></button>
                <button class="btn btn-link text-li-muted p-1"><i class="bi bi-three-dots fs-5"></i></button>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="chat-messages" id="messagesArea">

            <!-- Date label -->
            <div class="text-center">
                <span class="badge bg-light text-li-muted" style="font-size:12px;border:1px solid #e0dfdc;">Today</span>
            </div>

            <!-- Messages -->
            <div class="chat-message-row">
                <img src="https://ui-avatars.com/api/?name=AH&background=random&size=32" class="avatar avatar-sm" alt="">
                <div>
                    <div class="chat-message-bubble received">Hey! How's the LinkedIn clone project going?</div>
                    <div class="msg-time">10:32 AM</div>
                </div>
            </div>

            <div class="chat-message-row sent">
                <img src="https://ui-avatars.com/api/?name=JD&background=0a66c2&color=fff&size=32" class="avatar avatar-sm" alt="">
                <div class="text-end">
                    <div class="chat-message-bubble sent">It's going really well! Building it with Laravel and Bootstrap 5. The UI is looking very clean 🔥</div>
                    <div class="msg-time">10:35 AM</div>
                </div>
            </div>

            <div class="chat-message-row">
                <img src="https://ui-avatars.com/api/?name=AH&background=random&size=32" class="avatar avatar-sm" alt="">
                <div>
                    <div class="chat-message-bubble received">Nice! Are you covering all the features? Like notifications, profiles etc?</div>
                    <div class="msg-time">10:36 AM</div>
                </div>
            </div>

            <div class="chat-message-row sent">
                <img src="https://ui-avatars.com/api/?name=JD&background=0a66c2&color=fff&size=32" class="avatar avatar-sm" alt="">
                <div class="text-end">
                    <div class="chat-message-bubble sent">Yes! Authentication, profiles, experience, education, skills, posts, comments, likes, connections, notifications, search and chat — all covered!</div>
                    <div class="msg-time">10:38 AM</div>
                </div>
            </div>

            <div class="chat-message-row">
                <img src="https://ui-avatars.com/api/?name=AH&background=random&size=32" class="avatar avatar-sm" alt="">
                <div>
                    <div class="chat-message-bubble received">That's amazing! Sure, let's catch up tomorrow!</div>
                    <div class="msg-time">10:40 AM</div>
                </div>
            </div>

            <!-- Typing indicator -->
            <div class="chat-message-row" id="typingIndicator" style="display:none;">
                <img src="https://ui-avatars.com/api/?name=AH&background=random&size=32" class="avatar avatar-sm" alt="">
                <div class="chat-message-bubble received" style="padding:12px 16px;">
                    <div class="d-flex gap-1">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="chat-input-area">
            <div class="d-flex gap-2 align-items-end">
                <div class="d-flex gap-1">
                    <button class="btn btn-link text-li-muted p-1"><i class="bi bi-image fs-5"></i></button>
                    <button class="btn btn-link text-li-muted p-1"><i class="bi bi-paperclip fs-5"></i></button>
                    <button class="btn btn-link text-li-muted p-1"><i class="bi bi-emoji-smile fs-5"></i></button>
                </div>
                <textarea class="chat-input" id="messageInput" rows="1"
                          placeholder="Write a message..."
                          onkeydown="handleSend(event)"></textarea>
                <button class="btn bg-li-blue text-white rounded-circle d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;flex-shrink:0;" onclick="sendMessage()">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<style>
.typing-dot {
    width: 7px; height: 7px;
    background: #999; border-radius: 50%;
    animation: typing 1.2s infinite;
}
.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }
@keyframes typing { 0%,60%,100%{transform:translateY(0)} 30%{transform:translateY(-6px)} }
</style>
<script>
function handleSend(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
}

function sendMessage() {
    const input = document.getElementById('messageInput');
    const text = input.value.trim();
    if (!text) return;

    const area = document.getElementById('messagesArea');
    const now = new Date();
    const time = now.toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});

    const row = document.createElement('div');
    row.className = 'chat-message-row sent';
    row.innerHTML = `
        <img src="https://ui-avatars.com/api/?name=JD&background=0a66c2&color=fff&size=32" class="avatar avatar-sm" alt="">
        <div class="text-end">
            <div class="chat-message-bubble sent">${escapeHtml(text)}</div>
            <div class="msg-time">${time}</div>
        </div>`;
    area.insertBefore(row, document.getElementById('typingIndicator'));
    input.value = '';
    area.scrollTop = area.scrollHeight;
}

function escapeHtml(text) {
    const d = document.createElement('div');
    d.appendChild(document.createTextNode(text));
    return d.innerHTML;
}
</script>
@endsection
