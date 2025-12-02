<div class="product-item grocery__product">
    <div class="product-badge">
        @if ($product->sale_off)
            <span class="product-trending">Giảm giá {{$product->sale_off}}%</span>
        @endif
    </div>
    <div class="product-thumb theme-bg-2">
        <a href="{{ route('product.show', $product->slug ?? '') }}">
            <img src="{{ $product->image }}" alt="">
        </a>
        <div class="product-action-item">
            <form action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}" />
                <button type="submit" class="product-action-btn">
                    <i class="fal fa-cart-shopping text-white"></i>
                    <span class="product-tooltip">Thêm vào giỏ hàng</span>
                </button>
            </form>
            <button
                x-data
                type="button"
                class="product-action-btn"
                data-bs-toggle="modal"
                @click="$store.product?.hold({{ Js::from($product) }})"
                data-bs-target="#producQuickViewModal"
            >
                <i class="fal fa-eye text-white"></i>
                <span class="product-tooltip">Xem nhanh</span>
            </button>
            @if ($wishlist->contains($product->id))
                <form action="{{ route('wishlist.destroy') }}" method="POST">
                    @method('DELETE')
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                    <button type="submit" class="product-action-btn bg-danger">
                        <i class="fas fa-heart-crack text-white"></i>
                        <span class="product-tooltip">Xóa khỏi danh sách yêu thích</span>
                    </button>
                </form>
            @else
                <form action="{{ route('wishlist.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                    <button type="submit" class="product-action-btn">
                        <i class="fal fa-heart text-white"></i>
                        <span class="product-tooltip">Thêm vào danh sách yêu thích</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
    <div class="product-content">
        <h4 class="product-title" style="height: 75px;">
            <a href="{{ route('product.show', $product->slug ?? '') }}">{{ $product->name }}</a>
        </h4>
        <div class="product-price d-flex align-items-center gap-3">
            <span class="product-new-price">{{ number_format($product->sale_price).' VND' }}</span>
            @if ($product->price)
                <span class="product-old-price stretched-link">{{ number_format($product->price).' VND' }}</span>
            @endif
        </div>
    </div>
</div>
