<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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
        try {
            $validatedData = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
                'description' => ['nullable', 'string'],
                'status' => ['nullable','boolean'],
            ]);
            $imageName = null;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $imageName = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/brands'), $imageName);
                $validatedData['image'] = $imageName;
            }
            $brand = Brand::create($validatedData);
            return response()->json([
                'message' => 'Brand created successfully',
                'data' => $brand,
                'status' => true,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'data' => null,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage(),
                'status' => false,
                'data' => null,
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            return response()->json([
                'message' => 'Brand retrieved successfully',
                'data' => $brand,
                'status' => true,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Brand not found',
                'status' => false,
                'data' => null,
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $validatedData = $request->validate([
                'name' => ['sometimes', 'required', 'string', 'max:255'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
                'description' => ['nullable', 'string'],
                'status' => ['sometimes', 'nullable', 'boolean'],
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $imageName = time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('images/brands'), $imageName);
                $validatedData['image'] = $imageName;
            }

            $brand->update([
                'name' => $validatedData['name'] ?? $brand->name,
                'image' => $validatedData['image'] ?? $brand->image,
                'description' => $validatedData['description'] ?? $brand->description,
                'status' => $validatedData['status'] ?? $brand->status,
            ]);
            return response()->json([
                'message' => 'Brand updated successfully',
                'data' => $brand,
                'status' => true,
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => false,
                'data' => null,
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error: ' . $e->getMessage(),
                'status' => false,
                'data' => null,
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $brand = Brand::findOrFail($id);
            $brand->delete();
            return response()->json([
                'message' => 'Brand deleted successfully',
                'data' => null,
                'status' => true,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Brand not found',
                'status' => false,
                'data' => null,
            ], 404);
        }
    }
}
