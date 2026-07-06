<section class="signature-brews-section site-section">
    <div class="mx-auto max-w-7xl px-4 py-20 md:px-8 md:py-28">
        <div class="text-center">
            <p class="section-subtitle">Handcrafted Daily</p>
            <h2 class="section-title">Our Signature Brews</h2>
            <p class="mx-auto mt-4 max-w-lg text-espresso/60">Featured drinks from our menu — update them in Admin → Products.</p>
        </div>
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($featuredProducts as $product)
                @php $image = $product->image ?: 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=600&q=80'; @endphp
                <article class="signature-brew-card group">
                    <div class="signature-brew-image-wrap">
                        <img src="{{ $image }}" alt="{{ $product->name }}" class="signature-brew-image" loading="lazy" decoding="async" width="400" height="208">
                    </div>
                    <div class="signature-brew-body">
                        <h3 class="font-display text-xl text-espresso">{{ $product->name }}</h3>
                        @if($product->is_featured)
                            <p class="mt-1 text-xs text-gold">★ Featured</p>
                        @endif
                        <div class="mt-4 flex items-center justify-between">
                            <span class="font-display text-2xl text-espresso">{{ format_inr($product->price) }}</span>
                            <form action="/cart/add" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn-gold !px-4 !py-2 text-xs">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-espresso/50">No featured products yet. Mark items as Featured in admin.</p>
            @endforelse
        </div>
    </div>
</section>
