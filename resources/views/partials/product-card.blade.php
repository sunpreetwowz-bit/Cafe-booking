{{-- One product card — used on Menu page and homepage --}}
<article class="product-card group">
    <div class="product-card-image-wrap">
        @if($product->is_featured)
            <span class="product-card-badge">Featured</span>
        @endif
        @if($product->image)
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="product-card-image" loading="lazy" decoding="async">
        @else
            <div class="product-card-placeholder">
                <span class="font-display text-6xl text-espresso/10">{{ substr($product->name, 0, 1) }}</span>
            </div>
        @endif
    </div>

    <div class="product-card-body">
        <p class="product-card-category">{{ $product->category->name ?? 'Specialty' }}</p>
        <h3 class="product-card-title">{{ $product->name }}</h3>
        @if($product->description)
            <p class="product-card-desc">{{ $product->description }}</p>
        @endif
        <div class="product-card-footer">
            <span class="product-card-price">{{ format_inr($product->price) }}</span>
            <form action="/cart/add" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn-gold product-card-btn">Add</button>
            </form>
        </div>
    </div>
</article>
