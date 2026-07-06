@php
    $activeCategory = $categories->firstWhere('id', $activeCategoryId);
    $activeCategoryName = $activeCategory->name ?? 'Menu';
    $previewItems = $allProducts->where('category_id', $activeCategoryId)->take(5);
@endphp

<section class="menu-preview-section site-section" id="menu-preview">
    <div class="mx-auto max-w-7xl px-4 py-24 md:px-8 md:py-32 lg:py-40">
        <div class="text-center">
            <p class="section-subtitle">Taste the Selection</p>
            <h2 class="section-title">Menu Preview</h2>
        </div>

        <div class="menu-board mx-auto mt-14 max-w-3xl">
            <div class="menu-board-frame" aria-hidden="true"></div>

            <div class="menu-board-tabs">
                @foreach($categories as $cat)
                    <a href="/?menu_cat={{ $cat->id }}#menu-preview"
                       class="menu-board-tab {{ $activeCategoryId === $cat->id ? 'menu-board-tab-active' : '' }}">
                        {{ strtoupper(collect(explode(' ', $cat->name))->last()) }}
                    </a>
                @endforeach
            </div>

            <div class="menu-board-header">
                <span class="menu-board-ornament">✦</span>
                <h3 class="menu-board-title">{{ $activeCategoryName }}</h3>
                <span class="menu-board-ornament">✦</span>
            </div>

            <ul class="menu-board-list">
                @forelse($previewItems as $item)
                    <li class="menu-board-item">
                        <div class="menu-board-item-row">
                            <span class="menu-board-item-name">{{ $item->name }}</span>
                            <span class="menu-board-item-dots"></span>
                            <span class="menu-board-item-price">{{ format_inr($item->price) }}</span>
                        </div>
                        @if($item->description)
                            <p class="menu-board-item-desc">{{ $item->description }}</p>
                        @endif
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-cream/50">No items in this category yet.</li>
                @endforelse
            </ul>
        </div>

        <div class="mt-12 text-center">
            <a href="/menu" class="btn-gold">View Full Menu</a>
        </div>
    </div>
</section>
