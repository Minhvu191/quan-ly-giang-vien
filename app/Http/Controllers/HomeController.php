<?php

namespace App\Http\Controllers;

use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;

class HomeController extends Controller
{
    public function index()
    {
        $thongKe = [
            'Tổng giảng viên' => GiangVien::count(),
            'Tổng đơn vị' => DonVi::count(),
            'Tổng bằng cấp' => BangCap::count(),
        ];

        // Lấy các tổ chuyên môn (đơn vị có parent_id != null) kèm số giảng viên
        $theoTo = DonVi::whereNotNull('parent_id')
            ->withCount('giangViens')
            ->get();

        // Lấy các bằng cấp kèm số giảng viên
        $theoBangCap = BangCap::withCount('giangViens')->get();

        return view('home', compact('thongKe', 'theoTo', 'theoBangCap'));
    }
}
