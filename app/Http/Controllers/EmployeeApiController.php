<?php

namespace App\Http\Controllers;

use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;



class EmployeeApiController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource. test
     */
    public function index()
    {
        $data = Employee::all();
        $formattedData = EmployeeResource::collection($data);
        return $this->successResponse($formattedData, 'Employees retrieved', 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required',
            'telephone' => 'required',
            'address' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(),'Validation Error', 400);
        }
        Employee::create($request->all());
        return $this->successResponse([], 'Employees created', 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Employee::findOrFail($id);
        $formattedData = new EmployeeResource($data);
        return $this->successResponse($formattedData, 'Employees retrieved', 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Employee::findOrFail($id);
        $data->fill($request->all())->save();
        return $this->successResponse([], 'Employees update', 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Employee::findOrFail($id);
        $data->delete();
        return $this->successResponse([], 'Employees deleted', 200);

    }
}
