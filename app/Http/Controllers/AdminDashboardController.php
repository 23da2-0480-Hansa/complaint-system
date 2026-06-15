<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!session('admin')) {
            return redirect('/admin/login');
        }

        $complaints = Complaint::with('student')->orderBy('created_at', 'desc')->get();
        return view('admin-dashboard', compact('complaints'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'complaint_id' => 'required',
            'status' => 'required|in:Pending,In Progress,Resolved'
        ]);

        $complaint = Complaint::find($request->complaint_id);
        
        if ($complaint) {
            $complaint->update(['status' => $request->status]);
            return redirect('/admin/dashboard')->with('success', 'Status updated successfully!');
        }

        return redirect('/admin/dashboard')->with('error', 'Complaint not found!');
    }

    // DELETE Complaint by Admin
    public function delete($id)
    {
        $complaint = Complaint::find($id);
        
        if ($complaint) {
            $complaint->delete();
            return redirect('/admin/dashboard')->with('success', 'Complaint deleted successfully!');
        }

        return redirect('/admin/dashboard')->with('error', 'Complaint not found!');
    }
}