@if(session('success'))
    <div class="mx-auto max-w-7xl px-4 pt-4 md:px-8">
        <div class="rounded-xl border border-sage/30 bg-sage/10 px-4 py-3 text-sm text-espresso">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="mx-auto max-w-7xl px-4 pt-4 md:px-8">
        <div class="rounded-xl border border-burgundy/30 bg-burgundy/10 px-4 py-3 text-sm text-burgundy">{{ session('error') }}</div>
    </div>
@endif
@if($errors->any())
    <div class="mx-auto max-w-7xl px-4 pt-4 md:px-8">
        <div class="rounded-xl border border-burgundy/30 bg-burgundy/10 px-4 py-3 text-sm text-burgundy">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
@endif
