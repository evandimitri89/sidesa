<?php

namespace App\Http\Controllers;

use App\Models\Role;

use App\Models\User;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Notifications\ComplaintStatusChanged;

class ComplaintController extends Controller
{
    public function index()
    {
        $residentId = Auth::user()->resident->id ?? null;
        $complaints = Complaint::when(Auth::user()->role_id == Role::ROLE_USER, function ($query) use ($residentId) {
            return $query->where('resident_id', $residentId);
        })->paginate(5);

        return view('pages.complaint.index', compact('complaints'));
    }

    public function create()
    {
        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda tidak terhubung dengan data penduduk');
        }
        return view('pages.complaint.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:225'],
            'content' => ['required', 'min:3', 'max:2000'],
            'photo_proof' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda tidak terhubung dengan data penduduk');
        }
        $complaint = new Complaint();
        $complaint->resident_id = $resident->id;
        $complaint->title = $request->input('title');
        $complaint->content = $request->input('content');

        if ($request->hasFile('photo_proof')) {
            $filePath = $request->file('photo_proof')->store('public/uploads');
            $complaint->photo_proof = $filePath;
        }

        $complaint->save();
        return redirect('/complaint')->with('success', 'Pengaduan berhasil dikirim');
    }

    public function edit($id)
    {
        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda tidak terhubung dengan data penduduk');
        }
        $complaint = Complaint::findOrFail($id);
        return view('pages.complaint.edit', compact('complaint'));

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => ['required', 'min:3', 'max:225'],
            'content' => ['required', 'min:3', 'max:2000'],
            'photo_proof' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);
        $resident = Auth::user()->resident;
        if (!$resident) {
            return redirect('/complaint')->with('error', 'Akun anda tidak terhubung dengan data penduduk');
        }

        $complaint = Complaint::findOrFail($id);

        if ($complaint->status != 'new') {
            return redirect('/complaint')->with('error', 'Pengaduan tidak dapat diubah karena sudah diproses');
        }

        $complaint->resident_id = $resident->id;
        $complaint->title = $request->input('title');
        $complaint->content = $request->input('content');

        if ($request->hasFile('photo_proof')) {
            if (isset($complaint->photo_proof)) {
                Storage::delete($complaint->photo_proof);
            }
            $filePath = $request->file('photo_proof')->store('public/uploads');
            $complaint->photo_proof = $filePath;
        }

        $complaint->save();
        return redirect('/complaint')->with('success', 'Pengaduan berhasil Diubah');
    }

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        if ($complaint->status != 'new') {
            return redirect('/complaint')->with('error', 'Pengaduan tidak dapat dihapus karena sudah diproses');
        }
        $complaint->delete();
        return redirect()->back()->with('success', 'Pengaduan berhasil dihapus');
    }

    public function update_status(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(['new', 'processing', 'completed'])],
        ]);

        $resident = Auth::user()->resident;
        if (Auth::user()->role_id == Role::ROLE_USER && !$resident) {
            return redirect('/complaint')->with('error', 'Akun anda tidak terhubung dengan data penduduk');
        }

        $complaint = Complaint::findOrFail($id);
        $oldStatus = $complaint->status_label;
        $complaint->status = $request->input('status');
        $complaint->save();
        $newStatus = $complaint->status_label;

        User::where('id', $complaint->resident->user_id)->firstOrFail()->notify(new ComplaintStatusChanged($complaint, $oldStatus, $newStatus));

        return redirect('/complaint')->with('success', 'Status Pengaduan Diubah');
    }

}


