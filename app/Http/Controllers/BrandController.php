<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
class BrandController extends Controller
{
    //
    public function index()
    {
        $brands = Brand::latest()->paginate(10);
        return response()->json([
            'message' => 'Brand API is working',
            'data' => $brands,
            'status' => true,
        ], 200);
    }
    public function store(Request $request)
    {
       try{
       
       }catch(\Exception $e){
        return response()->json([
            'message' => 'Error: '.$e->getMessage(),
            'status' => false,
            'data' => null,
        ], 500);
       }
    }
}
