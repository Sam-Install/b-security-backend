<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('created_at', 'DESC')->get();
        return response()->json([
            'status' => true,
            'data' => $services
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required|unique:services,description',
            'imageId' => 'required|integer|exists:temp_images,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $service = new Service();
        $service->title = $request->title;
        $service->description = $request->description;
        $service->save();

        if ($request->imageId) {
        $tempImage = TempImage::find($request->imageId);
        if ($tempImage) {
            $oldPath = public_path('uploads/temp/' . $tempImage->name);
            $newPath = public_path('uploads/services/' . uniqid() . '_' . $tempImage->name); // rename uniquely

            if (file_exists($oldPath)) {
                rename($oldPath, $newPath);
            }

            $service->image = basename($newPath); 
            $service->save();

            // Optionally delete temp image row
            $tempImage->delete();
        }
    }

        return response()->json([
            'status' => true,
            'message' => 'Service Added Successfully',
            'data' => $service
        ]);
    }

    public function show($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json([
                'status' => false,
                'message' => 'Service Not found'
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => $service
        ]);
    }

    public function update(Request $request, $id)
    {
        


        
    $service = Service::find($id);

    if (!$service) {
        return response()->json([
            'status' => false,
            'message' => 'Service not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'description' => 'required|unique:services,description,' . $id,
        'imageId' => 'nullable|integer|exists:temp_images,id' // allow null if not changing image
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    $service->title = $request->title;
    $service->description = $request->description;

    
    if ($request->imageId) {
        $tempImage = TempImage::find($request->imageId);
        if ($tempImage) {
            $oldPath = public_path('uploads/temp/' . $tempImage->name);
            $newPath = public_path('uploads/services/' . uniqid() . '_' . $tempImage->name); // unique filename

            if (file_exists($oldPath)) {
                rename($oldPath, $newPath);
            }

            
            if ($service->image && file_exists(public_path('uploads/services/' . $service->image))) {
                unlink(public_path('uploads/services/' . $service->image));
            }

            $service->image = basename($newPath); 
            $tempImage->delete(); 
        }
    }

    $service->save();

    return response()->json([
        'status' => true,
        'message' => 'Service Updated Successfully',
        'data' => $service
    ]);
    }

    public function destroy($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json([
                'status' => false,
                'message' => 'Service Not Found'
            ]);
        }

        
        if ($service->image && file_exists(public_path('uploads/services/' . $service->image))) {
            unlink(public_path('uploads/services/' . $service->image));
        }

        $service->delete();

        return response()->json([
            'status' => true,
            'message' => 'Service deleted Successfully'
        ]);
    }
}
