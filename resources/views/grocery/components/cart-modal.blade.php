<div class="product-modal-sm modal fade" id="producQuickViewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="product-modal">
                <div class="product-modal-wrapper p-relative" x-data>
                    <button type="button" class="close product-modal-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fal fa-times"></i>
                    </button>
                    <div class="modal__inner">
                        <div class="bd__shop-details-inner">
                            <div class="row">
                                <div class="col-xxl-6 col-lg-6">
                                    <div class="product__details-thumb-wrapper d-sm-flex align-items-start">
                                        <div class="product__details-thumb-tab-content">
                                            <img
                                                :src="$store.product?.record?.image"
                                                alt=""
                                                style="height: 400px; width: 400px; object-fit: cover;"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-6 col-lg-6">
                                    <div class="product__details-content">
                                        <div
                                            class="product__details-top d-flex flex-wrap gap-3 align-items-center mb-15">
                                            <template x-if="$store.product?.record?.quantity">
                                                <div class="product__details-review-count">
                                                    <small x-text="`Còn lại ${Number(parseInt($store.product.record.quantity).toFixed()).toLocaleString()} sản phẩm`"></small>
                                                </div>
                                            </template>
                                        </div>
                                        <h3 class="product__details-title" x-text="$store.product?.record?.name"></h3>
                                        <div class="product__details-price">
                                            <template x-if="$store.product?.record?.price">
                                                <span class="old-price" x-text="`${Number(parseInt($store.product.record.price).toFixed()).toLocaleString()} VND`"></span>
                                            </template>
                                            <span class="new-price" x-text="`${Number(parseInt($store.product?.record?.sale_price).toFixed()).toLocaleString()} VND`"></span>
                                        </div>
                                        <p x-text="$store.product?.record?.short"></p>
                                        <div
                                            class="product__details-action mb-35"
                                            x-data="{ quantity: 1 }"
                                            x-init="$watch('$store.product', () => quantity = 1)"
                                        >
                                            <template x-if="$store.product?.record?.quantity > 0">
                                                <form action="{{ route('cart.store') }}" method="POST" class="d-flex justify-content-between gap-4">
                                                    @csrf
                                                    <div class="product__quantity">
                                                        <div class="product-quantity-wrapper">
                                                            <div class="product-quantity">
                                                                <div class="product-quantity-form">
                                                                    <button type="button" class="cart-minus" x-on:click="() => quantity -= (quantity > 1)"><i class="far fa-minus"></i></button>
                                                                    <input class="cart-input" type="text" name="quantity" :value="quantity" />
                                                                    <button type="button" class="cart-plus" x-on:click="() => quantity += 1"><i class="far fa-plus"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="product_id" :value="$store.product?.record?.id">
                                                    <div class="product__add-cart">
                                                        <button type="submit" class="fill-btn cart-btn">
                                                            <span class="fill-btn-inner">
                                                                <span class="fill-btn-normal">Thêm vào giỏ hàng<i class="fa-solid fa-basket-shopping"></i></span>
                                                                <span class="fill-btn-hover">Thêm vào giỏ hàng<i class="fa-solid fa-basket-shopping"></i></span>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </form>
                                            </template>
                                            <template x-if="$store.product?.record?.quantity <= 0">
                                                <button class="border-btn" style="height: 60px">
                                                    <span>Hết hàng</span>
                                                </button>
                                            </template>
                                        </div>
                                        <div class="product__add-wish mb-10" x-data="{ withlist: {{ Js::from($wishlist) }} }">
                                            <template x-if="withlist.includes(Number($store.product?.record?.id).toString())">
                                                <form action="{{ route('wishlist.destroy') }}" method="POST">
                                                    @method('DELETE')
                                                    @csrf
                                                    <input type="hidden" name="product_id" :value="$store.product?.record?.id" />
                                                    <button type="submit" class="product-action-btn bg-danger product__add-wish-btn">
                                                        <i class="fas fa-heart-crack text-white"></i>
                                                        <span class="product-tooltip">Xóa khỏi danh sách yêu thích</span>
                                                    </button>
                                                </form>
                                            </template>
                                            <template x-if="! withlist.includes(Number($store.product?.record?.id).toString())">
                                                <form action="{{ route('wishlist.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" :value="$store.product?.record?.id" />
                                                    <button type="submit" class="product-action-btn product__add-wish-btn">
                                                        <i class="fal fa-heart text-white"></i>
                                                        <span class="product-tooltip">Thêm vào danh sách yêu thích</span>
                                                    </button>
                                                </form>
                                            </template>
                                        </div>
                                        <div class="product__details-meta">
                                            <div class="sku">
                                                <span x-text="`SKU: ${$store.product?.record?.sku}`"></span>
                                            </div>
                                            <div class="categories">
                                                <span>LOẠI SẢN PHẨM:</span>
                                                <p x-text="$store.product?.record?.categories?.map((_) => _.name)?.join(', ')"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
