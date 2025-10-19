@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.promotions.index') }}">Khuyến mãi</a></li>
        <li class="breadcrumb-item active">Sửa chiến dịch</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Sửa chiến dịch khuyến mãi
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.campaigns.update', $campaign->chien_dich_id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ten_chien_dich" class="form-label">Tên chiến dịch *</label>
                            <input type="text" class="form-control" id="ten_chien_dich" name="ten_chien_dich" value="{{ old('ten_chien_dich', $campaign->ten_chien_dich) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="hinh_anh" class="form-label">Hình ảnh</label>
                            <input type="file" class="form-control" id="hinh_anh" name="hinh_anh" accept="image/*">
                            @if($campaign->hinh_anh)
                                <img src="{{ asset('uploads/campaigns/' . $campaign->hinh_anh) }}" alt="" style="max-width: 100px; margin-top: 10px;">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu</label>
                            <input type="datetime-local" class="form-control" id="ngay_bat_dau" name="ngay_bat_dau" value="{{ old('ngay_bat_dau', $campaign->ngay_bat_dau ? date('Y-m-d\TH:i', strtotime($campaign->ngay_bat_dau)) : '') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc</label>
                            <input type="datetime-local" class="form-control" id="ngay_ket_thuc" name="ngay_ket_thuc" value="{{ old('ngay_ket_thuc', $campaign->ngay_ket_thuc ? date('Y-m-d\TH:i', strtotime($campaign->ngay_ket_thuc)) : '') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control" id="mo_ta" name="mo_ta" rows="3">{{ old('mo_ta', $campaign->mo_ta) }}</textarea>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="trang_thai" name="trang_thai" value="1" {{ old('trang_thai', $campaign->trang_thai) ? 'checked' : '' }}>
                        <label class="form-check-label" for="trang_thai">Kích hoạt</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật chiến dịch</button>
                <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-list me-1"></i>
            Sản phẩm tham gia chiến dịch
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.campaigns.attachProducts') }}">
                @csrf
                <input type="hidden" name="chien_dich_id" value="{{ $campaign->chien_dich_id }}">
                <div class="mb-3">
                    <label class="form-label">Chọn sản phẩm</label>
                    <select class="form-control" name="san_pham_id[]" multiple style="height: 200px;">
                        @foreach(\App\Models\Product::all() as $product)
                        <option value="{{ $product->san_pham_id }}" {{ $attached->contains('san_pham_id', $product->san_pham_id) ? 'selected' : '' }}>{{ $product->ten_san_pham }}</option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">Giữ Ctrl để chọn nhiều sản phẩm.</small>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật sản phẩm</button>
            </form>
        </div>
    </div>
</div>
@endsection
