<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        if (!session('student_id')) {
            return redirect('/student/login');
        }

        $complaints = Complaint::where('student_id', session('student_id'))
                              ->orderBy('created_at', 'desc')
                              ->get();

        return view('dashboard', [
            'name' => session('student_name'), 
            'complaints' => $complaints
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ]);

        Complaint::create([
            'student_id' => session('student_id'),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'Pending'
        ]);

        return redirect('/student/dashboard')->with('success', 'Complaint submitted successfully!');
    }

    // EDIT Complaint - Show edit form
    public function edit($id)
    {
        if (!session('student_id')) {
            return redirect('/student/login');
        }

        $complaint = Complaint::where('id', $id)
                             ->where('student_id', session('student_id'))
                             ->first();

        if (!$complaint) {
            return redirect('/student/dashboard')->with('error', 'Complaint not found!');
        }

        return view('edit-complaint', compact('complaint'));
    }

    // UPDATE Complaint
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ]);

        $complaint = Complaint::where('id', $id)
                             ->where('student_id', session('student_id'))
                             ->first();

        if (!$complaint) {
            return redirect('/student/dashboard')->with('error', 'Complaint not found!');
        }

        $complaint->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return redirect('/student/dashboard')->with('success', 'Complaint updated successfully!');
    }

    // DELETE Complaint
    public function destroy($id)
    {
        $complaint = Complaint::where('id', $id)
                             ->where('student_id', session('student_id'))
                             ->first();

        if (!$complaint) {
            return redirect('/student/dashboard')->with('error', 'Complaint not found!');
        }

        $complaint->delete();

        return redirect('/student/dashboard')->with('success', 'Complaint deleted successfully!');
    }
}