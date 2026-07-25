<?php

namespace App\Http\Controllers\Categories;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Categories\Categories;
use App\Models\Departments\Departments;

class GetCategories extends Controller
{
    public function getCategories(Request $request)
    {
        $categories = Categories::get();
        if ($categories->isEmpty()) {
            return response()->json(['message' => 'No categories found'], 404);
        }
        return response()->json([
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ]);
    }

    /**
     * Create a new department.
     */
    public function createDepartment(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
        ]);

        // get the last department id and increment it by 1
        $lastDepartment = Departments::orderBy('id', 'desc')->first();
        if ($lastDepartment) {
            $request->merge(['id' => $lastDepartment->id + 1]);
        } else {
            $request->merge(['id' => 1]);
        }

        $department = Departments::create([
            'id' => $request->id,
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return response()->json([
            'message' => 'Department created successfully',
            'data' => $department
        ], 201);
    }

    public function createCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string',
            'department_id' => 'required|integer|exists:departments,id',
        ]);

        $category = Categories::create([
            'name' => $request->name,
            'code' => $request->code,
            'departament_id' => $request->department_id,
        ]);

        return response()->json([
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    /**
     * Get all the departments.
     */
    public function getDepartments(Request $request)
    {
        $departments = Departments::get();
        if ($departments->isEmpty()) {
            return response()->json(['message' => 'No departments found'], 404);
        }
        return response()->json([
            'message' => 'Departments retrieved successfully',
            'data' => $departments
        ]);
    }

}
