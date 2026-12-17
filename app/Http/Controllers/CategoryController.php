<?php
declare(strict_types=1);
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
   public function index():View
   {
       $categories = User::query()
//           ->whereNull('parent_id')
//           ->where('is_active', true)
//           ->withCount([
//               'products' => fn ($query) => $query
//                   ->where('is_active', true),
//           ])
//           ->orderBy('sort_order')
           ->get();

       return view('pages.categories.index',compact('categories'));
   }

   public function show(Request $request, Category $category):View
   {
       dd($category);
//       abort_unless($category->is_active, 404);

       $products = $category->products()
           ->where('is_active', true)
           ->latest()
           ->paginate(12)
           ->withQueryString();

       dd($products,$category);

       return view('pages.categories.show', compact('category', 'products'));
   }
}
