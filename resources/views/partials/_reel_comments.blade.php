<div class="comments-header">
    <h4>Comments ({{ $comments->count() }})</h4>
</div>
<div class="comments-list">
    @forelse($comments as $comment)
    <div class="comment-item">
        <img src="{{ optional($comment->user)->image_url ?? asset('public/assets/img/author-nav.jpg') }}" alt="">
        <div class="comment-content">
            <strong>{{ optional($comment->user)->name }}</strong>
            <p>{{ $comment->content }}</p>
            <small>{{ $comment->created_at->diffForHumans() }}</small>
        </div>
    </div>
    @empty
    <p class="no-comments">No comments yet. Be the first to comment!</p>
    @endforelse
</div>
<div class="comment-form-wrapper">
    <form class="comment-form" action="{{ route(auth()->user()->type == 'admin' ? 'tcw-media.reels.addComment' : 'instructor.tcw-media.reels.addComment', [app()->getLocale(), $reel->id]) }}" method="POST">
        @csrf
        <input type="text" name="content" placeholder="Add a comment..." required autocomplete="off">
        <button type="submit"><i data-lucide="send"></i></button>
    </form>
</div>