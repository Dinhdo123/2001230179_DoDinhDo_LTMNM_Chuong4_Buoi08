<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Student;
use Illuminate\View\View;

class ReportController extends Controller
{
    // Bài tập 8: Báo cáo với Eloquent Query Builder
    public function index(): View
    {
        // a) Tìm tất cả sản phẩm có giá > 100,000
        $expensiveProducts = Product::where('price', '>', 100000)
            ->with('category')
            ->orderBy('price', 'asc')
            ->get();

        // b) Đếm số sản phẩm trong từng danh mục (sử dụng withCount)
        $categoriesWithCount = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();

        // c) Lấy danh sách sinh viên kèm số lượng môn học đã đăng ký (withCount)
        $studentsWithCount = Student::withCount('courses')
            ->orderBy('courses_count', 'desc')
            ->get();

        return view('reports.index', compact(
            'expensiveProducts',
            'categoriesWithCount',
            'studentsWithCount'
        ));
    }
}

