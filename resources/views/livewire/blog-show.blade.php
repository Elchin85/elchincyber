<div>

    <div class="container my-5">

        {{-- Geri qayıt düyməsi --}}
        <div class="mb-4">
            <a href="{{ route('livewire.home') }}" class="btn btn-secondary">← Geri</a>
        </div>

        <div style="color: aliceblue" class="card p-4">
            {{-- Şəkil --}}
            @if ($blog->image_path)
                <img src="{{ Storage::url($blog->image_path) }}" alt="{{ $blog->title }}" class="img-fluid rounded mb-4"
                    style="max-width: 70%; height: auto; max-height: 450px; object-fit: cover;">
            @endif

            {{-- Başlıq --}}
            <h1 class="mb-3">{{ $blog->title }}</h1>

            {{-- Tarix və saat --}}
            <p class="">
                {{ $blog->published_at?->format('d M Y, H:i') }}
            </p>

            {{-- Kontent --}}
            <div class="mt-4">
                {!! $blog->content !!}
            </div>

            {{-- Bəyən düyməsi --}}
            <div class="mt-4">
                <button wire:click="like" style="color: aliceblue" class="btn btn-outline">
                    <i class="fa-solid fa-thumbs-up"></i> ({{ $blog->likes }})</i>
                </button>
            </div>


            <div class="mt-5">
                <h4>Rəylər</h4>

                <form wire:submit.prevent="addComment" class="mb-3">
                    <textarea wire:model.defer="commentText" class="form-control" rows="3" placeholder="Rəyinizi yazın..."></textarea>
                    @error('commentText')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <button type="submit" class="btn btn-success mt-2">Göndər</button>
                </form>

                @foreach ($comments as $index => $comment)
                    <div style="color: aliceblue" class="border rounded p-3 mb-2">
                        <strong>
                            {{ $comment->user->name ?? 'İstifadəçi ' . ($index + 1) }}
                        </strong>
                        <small style="color: aliceblue"
                            class="">{{ $comment->created_at->format('d M Y, H:i') }}</small>
                        <p class="mb-0">{{ $comment->content }}</p>
                    </div>
                @endforeach

            </div>
        </div>
    </div>


</div>
