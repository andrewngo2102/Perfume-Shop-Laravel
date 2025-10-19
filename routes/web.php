<?php

use Illuminate\Support\Facades\Route;

// ================= FRONTEND =================
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\BrandController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CartCountController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\OrderController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\UserController;


// Trang chủ
Route::get('/', [HomeController::class, 'index'])->name('home');
// Admin

// ...existing code...
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\Backend\DashboardController::class, 'index'])->name('admin.dashboard');
    // ...các route khác...
});
// ...existing code...

// Auth
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'doRegister'])->name('register.post');

Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

Route::get('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'doResetPassword'])->name('password.update');

Route::get('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
Route::post('/change-password', [AuthController::class, 'doChangePassword'])->name('password.change.post');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{bai_viet_id}', [BlogController::class, 'detail'])->name('blog.show');
Route::post('/blog/comment', [BlogController::class, 'addComment'])->name('blog.comment');
Route::get('/blog/search', [BlogController::class, 'search'])->name('blog.search');
Route::get('/blog/category/{danh_muc_id}', [BlogController::class, 'category'])->name('blog.category');

// Brand
Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
Route::get('/brands/{id}', [BrandController::class, 'detail'])->name('brands.detail');
Route::get('/brand/search', [BrandController::class, 'search'])->name('brands.search');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/data', [CartController::class, 'data'])->name('cart.data');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.removeCoupon');

// Cart count (AJAX)
Route::get('/cart/count', [CartCountController::class, 'getCount']);

// Category
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
Route::get('/thank-you', [CheckoutController::class, 'thankYou'])->name('checkout.thankYou');
Route::post('/checkout/get-address', [CheckoutController::class, 'getAddress'])->name('checkout.getAddress');
Route::post('/checkout/get-shipping-fee', [CheckoutController::class, 'getShippingFee'])->name('checkout.getShippingFee');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Orders
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

// Pages
Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
Route::get('/page/{key}', [PageController::class, 'show'])->name('pages.show');

// Products
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

// Debug route for testing search
Route::get('/debug-search', function () {
    $products = \App\Models\Product::with(['brand', 'images', 'variants'])
        ->where('trang_thai', 1)
        ->limit(5)
        ->get();

    return response()->json([
        'total_products' => $products->count(),
        'products' => $products->map(function ($product) {
            return [
                'id'            => $product->san_pham_id,
                'name'          => $product->ten_san_pham,
                'brand'         => $product->brand->ten_thuong_hieu ?? 'N/A',
                'has_images'    => $product->images->count(),
                'has_variants'  => $product->variants->count(),
                'variants_count' => $product->variants->count(),
                'min_price'     => $product->variants->min('gia'),
                'max_price'     => $product->variants->max('gia')
            ];
        })
    ]);
});

// Debug route for testing authentication
Route::match(['GET', 'POST'], '/debug-auth', function (\Illuminate\Http\Request $request) {
    if ($request->isMethod('post')) {
        $action = $request->input('action');
        $email = $request->input('email');

        switch ($action) {
            case 'findByEmail':
                $user = \App\Models\User::findByEmail($email);
                return response()->json([
                    'action'     => $action,
                    'email'      => $email,
                    'user_found' => $user ? true : false,
                    'user_data'  => $user ? [
                        'id'            => $user->nguoi_dung_id,
                        'name'          => $user->ho_ten,
                        'email'         => $user->email,
                        'status'        => $user->trang_thai,
                        'password_hash' => substr($user->mat_khau_hash, 0, 20) . '...'
                    ] : null
                ]);

            case 'testPassword':
                $password = $request->input('password', '123456');
                $user = \App\Models\User::findByEmail($email);
                if ($user) {
                    $isValid = \Illuminate\Support\Facades\Hash::check($password, $user->mat_khau_hash);
                    return response()->json([
                        'action'         => $action,
                        'email'          => $email,
                        'password'       => $password,
                        'password_valid' => $isValid,
                        'hash_method'    => 'bcrypt'
                    ]);
                }
                return response()->json(['error' => 'User not found']);

            default:
                return response()->json(['error' => 'Invalid action']);
        }
    }

    return response()->json(['message' => 'Use POST method with action parameter']);
});

// User
Route::prefix('user')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/update-profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/change-password', [UserController::class, 'changePassword'])->name('user.password.change');
    Route::post('/address/add', [UserController::class, 'addAddress'])->name('user.address.add');
    Route::post('/user/avatar/upload', [UserController::class, 'uploadAvatar'])->name('user.avatar.upload');
    Route::delete('/address/{id}/delete', [UserController::class, 'deleteAddress'])->name('user.address.delete');
    Route::get('/address/{id}/edit', [UserController::class, 'editAddress'])->name('user.address.edit');
    Route::put('/address/{id}', [UserController::class, 'updateAddress'])->name('user.address.update');
    Route::get('/wishlist', [UserController::class, 'wishlist'])->name('user.wishlist');
    Route::post('/wishlist/toggle', [UserController::class, 'toggleWishlist'])->name('user.wishlist.toggle');
    Route::post('/order/create', [UserController::class, 'createOrder'])->name('user.order.create');
    Route::post('/review/submit', [UserController::class, 'submitReview'])->name('user.review.submit');
    Route::get('/orders', [UserController::class, 'orders'])->name('user.orders');
});


// ================= BACKEND (ADMIN) =================
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\UserAdminController;
use App\Http\Controllers\Backend\ProductAdminController;
use App\Http\Controllers\Backend\CategoryAdminController;
use App\Http\Controllers\Backend\BrandAdminController;
use App\Http\Controllers\Backend\BlogAdminController;
use App\Http\Controllers\Backend\BannerAdminController;
use App\Http\Controllers\Backend\OrderAdminController;
use App\Http\Controllers\Backend\PageAdminController;
use App\Http\Controllers\Backend\PromotionAdminController;

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Users
    Route::get('/users', [UserAdminController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [UserAdminController::class, 'create'])->name('admin.users.create');
    Route::post('/users/store', [UserAdminController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}', [UserAdminController::class, 'show'])->name('admin.users.show');
    Route::get('/users/{id}/edit', [UserAdminController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}/update', [UserAdminController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{id}/block', [UserAdminController::class, 'block'])->name('admin.users.block');
    Route::post('/users/{id}/unblock', [UserAdminController::class, 'unblock'])->name('admin.users.unblock');
    Route::delete('/users/{id}/delete', [UserAdminController::class, 'delete'])->name('admin.users.delete');
    Route::post('/users/{id}/reset-password', [UserAdminController::class, 'resetPassword'])->name('admin.users.resetPassword');

    // Products
    Route::get('/products', [ProductAdminController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [ProductAdminController::class, 'create'])->name('admin.products.create');
    Route::post('/products/store', [ProductAdminController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [ProductAdminController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}/update', [ProductAdminController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}/delete', [ProductAdminController::class, 'delete'])->name('admin.products.delete');
    Route::patch('/products/{id}/toggle', [ProductAdminController::class, 'toggle'])->name('admin.products.toggle');

    // Categories
    Route::get('/categories', [CategoryAdminController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryAdminController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories/store', [CategoryAdminController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [CategoryAdminController::class, 'edit'])->name('admin.categories.edit');
    Route::post('/categories/{id}/update', [CategoryAdminController::class, 'update'])->name('admin.categories.update');
    Route::post('/categories/{id}/delete', [CategoryAdminController::class, 'delete'])->name('admin.categories.delete');

    // Brands
    Route::get('/brands', [BrandAdminController::class, 'index'])->name('admin.brands.index');
    Route::get('/brands/create', [BrandAdminController::class, 'create'])->name('admin.brands.create');
    Route::post('/brands/store', [BrandAdminController::class, 'store'])->name('admin.brands.store');
    Route::get('/brands/{id}/edit', [BrandAdminController::class, 'edit'])->name('admin.brands.edit');
    Route::post('/brands/{id}/update', [BrandAdminController::class, 'update'])->name('admin.brands.update');
    Route::post('/brands/{id}/delete', [BrandAdminController::class, 'delete'])->name('admin.brands.delete');

    // Blog
    Route::get('/posts', [BlogAdminController::class, 'index'])->name('admin.posts.index');
    Route::get('/posts/create', [BlogAdminController::class, 'create'])->name('admin.posts.create');
    Route::post('/posts/store', [BlogAdminController::class, 'store'])->name('admin.posts.store');
    Route::get('/posts/{id}/edit', [BlogAdminController::class, 'edit'])->name('admin.posts.edit');
    Route::post('/posts/{id}/update', [BlogAdminController::class, 'update'])->name('admin.posts.update');
    Route::post('/posts/{id}/delete', [BlogAdminController::class, 'delete'])->name('admin.posts.delete');
    Route::post('/posts/{id}/toggle', [BlogAdminController::class, 'toggle'])->name('admin.posts.toggle');
    Route::get('/comments', [BlogAdminController::class, 'comments'])->name('admin.comments.index');
    Route::post('/comments/{id}/approve', [BlogAdminController::class, 'approveComment'])->name('admin.comments.approve');
    Route::post('/comments/{id}/hide', [BlogAdminController::class, 'hideComment'])->name('admin.comments.hide');
    Route::post('/comments/{id}/delete', [BlogAdminController::class, 'deleteComment'])->name('admin.comments.delete');

    // Banners
    Route::get('/banners', [BannerAdminController::class, 'index'])->name('admin.banners.index');
    Route::get('/banners/create', [BannerAdminController::class, 'create'])->name('admin.banners.create');
    Route::post('/banners/store', [BannerAdminController::class, 'store'])->name('admin.banners.store');
    Route::get('/banners/{id}/edit', [BannerAdminController::class, 'edit'])->name('admin.banners.edit');
    Route::post('/banners/{id}/update', [BannerAdminController::class, 'update'])->name('admin.banners.update');
    Route::post('/banners/{id}/delete', [BannerAdminController::class, 'delete'])->name('admin.banners.delete');

    // Orders
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [OrderAdminController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/update-status', [OrderAdminController::class, 'updateStatus'])->name('admin.orders.updateStatus');
    Route::post('/orders/update-payment', [OrderAdminController::class, 'updatePayment'])->name('admin.orders.updatePayment');
    Route::post('/orders/cancel', [OrderAdminController::class, 'cancel'])->name('admin.orders.cancel');

    // Pages
    Route::get('/pages', [PageAdminController::class, 'index'])->name('admin.pages.index');
    Route::get('/pages/create', [PageAdminController::class, 'create'])->name('admin.pages.create');
    Route::post('/pages/store', [PageAdminController::class, 'store'])->name('admin.pages.store');
    Route::get('/pages/{id}/edit', [PageAdminController::class, 'edit'])->name('admin.pages.edit');
    Route::post('/pages/{id}/update', [PageAdminController::class, 'update'])->name('admin.pages.update');
    Route::post('/pages/{id}/delete', [PageAdminController::class, 'delete'])->name('admin.pages.delete');
    Route::post('/pages/{id}/toggle', [PageAdminController::class, 'toggle'])->name('admin.pages.toggle');

    // Promotions - Coupons
    Route::get('/coupons', [PromotionAdminController::class, 'couponsIndex'])->name('admin.coupons.index');
    Route::get('/coupons/create', [PromotionAdminController::class, 'couponsCreate'])->name('admin.coupons.create');
    Route::post('/coupons/store', [PromotionAdminController::class, 'couponsStore'])->name('admin.coupons.store');
    Route::get('/coupons/{id}/edit', [PromotionAdminController::class, 'couponsEdit'])->name('admin.coupons.edit');
    Route::post('/coupons/{id}/update', [PromotionAdminController::class, 'couponsUpdate'])->name('admin.coupons.update');
    Route::post('/coupons/{id}/delete', [PromotionAdminController::class, 'couponsDelete'])->name('admin.coupons.delete');
    Route::post('/coupons/{id}/toggle', [PromotionAdminController::class, 'couponsToggle'])->name('admin.coupons.toggle');

    // Promotions - Campaigns
    Route::get('/campaigns', [PromotionAdminController::class, 'campaignsIndex'])->name('admin.campaigns.index');
    Route::get('/campaigns/create', [PromotionAdminController::class, 'campaignsCreate'])->name('admin.campaigns.create');
    Route::post('/campaigns/store', [PromotionAdminController::class, 'campaignsStore'])->name('admin.campaigns.store');
    Route::get('/campaigns/{id}/edit', [PromotionAdminController::class, 'campaignsEdit'])->name('admin.campaigns.edit');
    Route::post('/campaigns/{id}/update', [PromotionAdminController::class, 'campaignsUpdate'])->name('admin.campaigns.update');
    Route::post('/campaigns/{id}/delete', [PromotionAdminController::class, 'campaignsDelete'])->name('admin.campaigns.delete');
    Route::post('/campaigns/{id}/toggle', [PromotionAdminController::class, 'campaignsToggle'])->name('admin.campaigns.toggle');
    Route::post('/campaigns/attach-products', [PromotionAdminController::class, 'campaignsAttachProducts'])->name('admin.campaigns.attachProducts');
});
