<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->bigIncrements('ma_giam_gia_id');
            $table->string('ma_code')->unique();
            $table->string('mo_ta')->nullable();
            $table->enum('loai_giam_gia', ['phan_tram', 'so_tien']);
            $table->decimal('gia_tri_giam', 15, 2);
            $table->integer('so_luong_phat_hanh')->default(0);
            $table->integer('da_su_dung')->default(0);
            $table->dateTime('ngay_bat_dau')->nullable();
            $table->dateTime('ngay_ket_thuc')->nullable();
            $table->string('dieu_kien_ap_dung')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coupons');
    }
}
