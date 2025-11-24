<x-app-layout>
    <div style="max-width:600px;margin:40px auto;padding:24px;background:#fff;border-radius:8px;box-shadow:0 2px 8px #0001;">
        
        <h2 style="font-size:2rem;font-weight:bold;margin-bottom:8px;">{{ $user->name }}</h2>
        <div style="color:#555;margin-bottom:16px;">Joined {{ $user->created_at->format('F Y') }}</div>
        
        <div style="display:flex;gap:32px;margin-bottom:24px;">
            <div>
                <div style="font-size:1.5rem;font-weight:bold;">{{ $totalTweets }}</div>
                <div style="color:#888;">Tweets</div>
            </div>
            <div>
                <div style="font-size:1.5rem;font-weight:bold;">{{ $totalLikesReceived }}</div>
                <div style="color:#888;">Likes Received</div>
            </div>
        </div>

        <h3 style="font-size:1.2rem;font-weight:bold;margin-bottom:12px;">Tweets</h3>

        @forelse ($tweets as $tweet)
            <div style="border:1px solid #eee;border-radius:6px;padding:12px;margin-bottom:12px;background:#fafbfc;">
                <div style="font-size:1rem;font-weight:bold;color:#222;">{{ $tweet->content }}</div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top:8px;">
                    
                    <div style="font-size:0.9rem;color:#888;">
                        {{ $tweet->created_at->format('M d, Y') }} &middot; Likes: {{ $tweet->likes_count }}
                    </div>

                    @if ($tweet->user->is(auth()->user()))
                        <div>
                            <a href="{{ route('tweets.edit', $tweet) }}" style="color: #2563eb; text-decoration: none; font-weight: 600; font-size: 0.9rem; cursor: pointer;">
                                Edit
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        @empty
            <div style="text-align:center;color:#888;padding:24px;">This user hasn't tweeted yet.</div>
        @endforelse
    </div>
</x-app-layout>