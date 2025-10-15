<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Index View
    public function index()
    {
        $students = Student::latest()->paginate(5);
        return view('index', compact('students'));
    }

    // Create Student
    public function studentCreate(Request $request)
    {
        // Form Validaton
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required',
            'address' => 'nullable|string',
            'message' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Image Upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '-' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('media'), $photoName);
            $data['photo'] = 'media/' . $photoName; // store relative path
        } else {
            $data['photo'] = null; // default if no image
        }


        // Get Value Data
        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['address'] = $request->address;
        $data['message'] = $request->message;

        Student::create($data);

        return response()->json([
            'status' => 'success',
            'success' => 'Student Created Successfully',
        ]);
    }

    // Show Student
    public function studentShow(Request $request)
    {
        $student = Student::find($request->id);

        if (!$student) {
            return response()->json(['status' => 'error', 'message' => 'Employee not found']);
        }

        return response()->json([
            'status' => 'success',
            'data' => $student
        ]);
    }


    // Edit Student
    public function studentEdit(Request $request)
    {
        $student = Student::find($request->id);

        return response()->json([
            'status' => 'success',
            'data' => $student
        ]);
    }

    // Update Student
    public function studentUpdate(Request $request)
    {

        $request->validate([
            'update_id' => 'required|exists:students,id',
            'edit_name' => 'required|string|max:255',
            'edit_email' => 'required|email|unique:students,email,' . $request->update_id,
            'edit_phone' => 'required',
            'edit_address' => 'nullable|string',
            'edit_message' => 'nullable|string',
            'edit_photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Find the student record
        $student = Student::findOrFail($request->update_id);

        // Initialize data array
        $data = [
            'name' => $request->edit_name,
            'email' => $request->edit_email,
            'phone' => $request->edit_phone,
            'address' => $request->edit_address,
            'message' => $request->edit_message,
        ];

        // Handle image upload
        if ($request->hasFile('edit_photo')) {
            // Remove old image if exists
            $photoPath = str_replace(url('/') . '/', '', $student->photo);
            if ($student->photo && file_exists(public_path($photoPath))) {
                unlink(public_path($photoPath));
            }

            // Upload new image
            $photo = $request->file('edit_photo');
            $photoName = time() . '-' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('media'), $photoName);

            // Save new photo path
            $data['photo'] = 'media/' . $photoName;
        } else {
            // Keep existing photo if not uploaded
            $data['photo'] = $student->photo;
        }

        // Update the student record
        $student->update($data);

        return response()->json([
            'status' => 'success',
            'success' => 'Student Updated Successfully',
        ]);
    }

    // Student Delete
    public function studentDelete(Request $request)
    {
        $student = Student::find($request->id);

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Student not found',
            ]);
        }

        // Delete old photo if exists
        if ($student->photo && file_exists(public_path($student->photo))) {
            unlink(public_path($student->photo));
        }

        // Delete student record
        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Student deleted successfully',
        ]);
    }
}
