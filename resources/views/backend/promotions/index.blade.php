@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">{{ $title }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="/admin">Dashboard</a></li>
        <li class="breadcrumb-item active">Khuyến mãi</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-tags me-1"></i>
            Quản lý khuyến mãi
        </div>
        <div class="card-body">
            <!-- Tabs -->
            <ul class="nav nav-tabs" id="promotionTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="coupons-tab" data-bs-toggle="tab" data-bs-target="#coupons" type="button" role="tab" aria-controls="coupons" aria-selected="true">Mã giảm giá</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="campaigns-tab" data-bs-toggle="tab" data-bs-target="#campaigns" type="button" role="tab" aria-controls="campaigns" aria-selected="false">Chiến dịch</button>
                </li>
            </ul>
            <div class="tab-content" id="promotionTabsContent">
                <!-- Coupons Tab -->
                <div class="tab-pane fade show active" id="coupons" role="tabpanel" aria-labelledby="coupons-tab">
                    <div class="mt-3">
                        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm mb-3">Thêm mã giảm giá</a>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Mã code</th>
                                        <th>Giá trị giảm</th>
                                        <th>Loại</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày bắt đầu</th>
                                        <th>Ngày kết thúc</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($coupons ?? [] as $coupon)
                                    <tr>
                                        <td>{{ $coupon->ma_code }}</td>
                                        <td>{{ $coupon->loai_giam_gia == 'phan_tram' ? $coupon->gia_tri_giam . '%' : number_format($coupon->gia_tri_giam) . ' VND' }}</td>
                                        <td>{{ $coupon->loai_giam_gia == 'phan_tram' ? 'Phần trăm' : 'Số tiền' }}</td>
                                        <td>
                                            <span class="badge {{ $coupon->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                                {{ $coupon->trang_thai ? 'Hoạt động' : 'Tạm dừng' }}
                                            </span>
                                        </td>
                                        <td>{{ $coupon->ngay_bat_dau }}</td>
                                        <td>{{ $coupon->ngay_ket_thuc }}</td>
                                        <td>
                                            <a href="{{ route('admin.coupons.edit', $coupon->ma_giam_gia_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                            <form method="POST" action="{{ route('admin.coupons.toggle', $coupon->ma_giam_gia_id) }}" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-secondary btn-sm">{{ $coupon->trang_thai ? 'Tắt' : 'Bật' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.coupons.delete', $coupon->ma_giam_gia_id) }}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa mã này?')">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7">Không có mã giảm giá nào.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Campaigns Tab -->
                <div class="tab-pane fade" id="campaigns" role="tabpanel" aria-labelledby="campaigns-tab">
                    <div class="mt-3">
                        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm mb-3">Thêm chiến dịch</a>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tên chiến dịch</th>
                                        <th>Mô tả</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày bắt đầu</th>
                                        <th>Ngày kết thúc</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($campaigns ?? [] as $campaign)
                                    <tr>
                                        <td>{{ $campaign->ten_chien_dich }}</td>
                                        <td>{{ Str::limit($campaign->mo_ta, 50) }}</td>
                                        <td>
                                            <span class="badge {{ $campaign->trang_thai ? 'bg-success' : 'bg-danger' }}">
                                                {{ $campaign->trang_thai ? 'Hoạt động' : 'Tạm dừng' }}
                                            </span>
                                        </td>
                                        <td>{{ $campaign->ngay_bat_dau }}</td>
                                        <td>{{ $campaign->ngay_ket_thuc }}</td>
                                        <td>
                                            <a href="{{ route('admin.campaigns.edit', $campaign->chien_dich_id) }}" class="btn btn-warning btn-sm">Sửa</a>
                                            <form method="POST" action="{{ route('admin.campaigns.toggle', $campaign->chien_dich_id) }}" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-secondary btn-sm">{{ $campaign->trang_thai ? 'Tắt' : 'Bật' }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.campaigns.delete', $campaign->chien_dich_id) }}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Xóa chiến dịch này?')">Xóa</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6">Không có chiến dịch nào.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
