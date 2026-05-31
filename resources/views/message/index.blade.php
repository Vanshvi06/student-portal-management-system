@include('header')
@if (session()->get('uname') !== null)
    @yield('header-main-logged')
@else
    @yield('header-main')
@endif

<div class="container my-4">
    <div class="row">
        <div class="col-md-9 mx-auto border border-2 shadow-lg rounded p-0 bg-white">

            <div class="bg-primary text-white p-3 rounded-top d-flex align-items-center">
                <h5 class="mb-0"><i class="fas fa-comment-dots me-2"></i> Chat with {{ $rcvUser->uname }}</h5>
            </div>

            <div class="chat-history p-4" id="chatWindow" style="height: 400px; overflow-y: auto; background-color: #f8f9fa;">
                @if(count($msgs) > 0)
                    @foreach ($msgs as $msg)
                        @if($msg->fr_sender_id == session()->get('id'))
                            <!-- Sent message -->
                            <div class="d-flex justify-content-end mb-3">
                                <div class="bg-primary text-white shadow-sm rounded-3" style="max-width: 75%; padding: 10px 15px; word-wrap: break-word;">
                                    {{$msg->msg}}
                                </div>
                            </div>
                        @else
                            <!-- Received message -->
                            <div class="d-flex justify-content-start mb-3">
                                <div class="bg-white shadow-sm rounded-3" style="max-width: 75%; padding: 10px 15px; border: 1px solid #dee2e6; word-wrap: break-word;">
                                    {{$msg->msg}}
                                </div>
                            </div>
                        @endif
                    @endforeach
                @else
                    <div class="text-center text-muted mt-5">
                        <i class="far fa-comments fa-3x mb-3 opacity-50"></i>
                        <p>No messages yet. Start the conversation with {{ $rcvUser->uname }}!</p>
                    </div>
                @endif
            </div>

            <div class="p-3 bg-white rounded-bottom border-top">
                <form action="{{ route('msg.send') }}" method="POST" class="d-flex align-items-center">
                    @csrf
                    <input type="hidden" name="rcv_id" value="{{ $rcvUser->id }}">
                    <input type="text" name="msg" class="form-control form-control-lg me-2 bg-light border-0 px-3" placeholder="Type your message..." required autocomplete="off" autofocus>
                    <button type="submit" class="btn btn-primary btn-lg px-4 rounded-3 shadow-sm d-flex align-items-center justify-content-center" style="gap: 8px;">
                        <span class="d-none d-sm-inline">Send</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    // Auto-scroll to bottom of chat window
    document.addEventListener("DOMContentLoaded", function() {
        var chatWindow = document.getElementById("chatWindow");
        if (chatWindow) {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }
    });
</script>

@include('footer')
