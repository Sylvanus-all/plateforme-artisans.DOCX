@props(['product' => null])

@php
    $product = $product ?? [
        'id' => 1,
        'name' => 'Pagne tissé traditionnel',
        'artisan' => 'Atelier Kpodji',
        'price' => 25000,
        'image' => 'https://images.unsplash.com/photo-1594736797933-d0401ba2fe65?w=500',
        'category' => 'Textile',
        'rating' => 5,
        'city' => 'Cotonou',
    ];
@endphp

<div class="product-card" onmousemove="trackMouse(event, this)" onmouseleave="resetMouse(this)">
    <div class="img-wrapper">
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}">
        <div class="category-badge">{{ $product['category'] }}</div>
        <button class="wishlist-btn"><i class="bi bi-heart"></i></button>
    </div>
    <div class="p-3">
        <h5 class="serif mb-1" style="font-size:1.1rem;">{{ $product['name'] }}</h5>
        <p class="small text-muted mb-2 d-flex align-items-center gap-1">
            <i class="bi bi-person-fill" style="color:var(--terracotta);"></i>
            {{ $product['artisan'] }} • {{ $product['city'] }}
        </p>
        <div class="d-flex justify-content-between align-items-center">
            <span style="color:var(--gold); font-size:0.85rem;">
                @for($i = 0; $i < $product['rating']; $i++)★@endfor
            </span>
            <strong style="color:var(--indigo); font-size:1.05rem;">
                {{ number_format($product['price'], 0, ',', ' ') }} F
            </strong>
        </div>
    </div>
</div>

<style>
    .product-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(44, 62, 80, 0.06);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        transform-style: preserve-3d;
        cursor: pointer;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(44, 62, 80, 0.15);
    }

    .product-card .img-wrapper {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4/3;
    }

    .product-card img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }

    .product-card:hover img {
        transform: scale(1.1);
    }

    .product-card .category-badge {
        position: absolute;
        top: 12px; left: 12px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        color: var(--indigo);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .product-card .wishlist-btn {
        position: absolute;
        top: 12px; right: 12px;
        width: 38px; height: 38px;
        border-radius: 50%;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border: none;
        color: var(--terracotta);
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-card .wishlist-btn:hover {
        background: var(--terracotta);
        color: white;
        transform: scale(1.1);
    }

    .product-card::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at var(--mouse-x, 50%) var(--mouse-y, 50%),
                    rgba(201, 169, 97, 0.25), transparent 40%);
        opacity: 0;
        transition: opacity 0.3s;
        pointer-events: none;
        z-index: 1;
    }

    .product-card:hover::after { opacity: 1; }
</style>

<script>
    function trackMouse(e, el) {
        const rect = el.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        el.style.setProperty('--mouse-x', x + '%');
        el.style.setProperty('--mouse-y', y + '%');
    }
    function resetMouse(el) {
        el.style.setProperty('--mouse-x', '50%');
        el.style.setProperty('--mouse-y', '50%');
    }
</script>
