<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationRecipient;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = Invitation::with('recipients')->latest()->get();
        return view('admin.invitations.index', compact('invitations'));
    }

    public function create()
    {
        return view('admin.invitations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'letter_number_format' => 'nullable|string',
            'start_number'         => 'nullable|integer|min:1',
            'excel_file'           => 'nullable|file|mimes:xlsx,xls,csv',
            'recipient'            => 'nullable|string',
            'subject'              => 'required|string',
            'event_date'           => 'required|date',
            'location'             => 'required|string',
            'description'          => 'required|string',
            'footer'               => 'nullable|string',
            'signature_name'       => 'required|string|max:255',
            'signature_nip'        => 'nullable|string|max:255',
        ]);

        // Pull kop surat & logo from settings (set once, reused for every letter)
        $setting = \App\Models\Setting::first();
        $validated['logo']       = $setting?->logo_path;
        $validated['letterhead'] = $setting?->letterhead ?? 'Instansi Belum Diatur';

        // Set default start_number if null
        $validated['start_number'] = $validated['start_number'] ?? 1;

        $invitation = Invitation::create($validated);

        // Handle Excel Import
        if ($request->hasFile('excel_file')) {
            $data = Excel::toArray(new \stdClass, $request->file('excel_file'));
            
            // Assume the first sheet and first column or column named "Nama Penerima"
            // For simplicity, let's take the first column of each row after header
            if (!empty($data) && isset($data[0])) {
                $sheet = $data[0];
                $isHeader = true;
                $currentNumber = $invitation->start_number;
                
                foreach ($sheet as $row) {
                    // Skip header row
                    if ($isHeader) {
                        $isHeader = false;
                        continue;
                    }
                    
                    $name = $row[0]; // Assuming first column is Name
                    if (!empty($name)) {
                        $letterNumber = null;
                        if ($invitation->letter_number_format) {
                            $paddedNumber = str_pad($currentNumber, 3, '0', STR_PAD_LEFT);
                            $letterNumber = str_replace('{NO}', $paddedNumber, $invitation->letter_number_format);
                        }

                        InvitationRecipient::create([
                            'invitation_id' => $invitation->id,
                            'name' => $name,
                            'letter_number' => $letterNumber,
                        ]);
                        
                        $currentNumber++;
                    }
                }
            }
        } else if ($request->filled('recipient')) {
            // Manual recipient
            $letterNumber = null;
            if ($invitation->letter_number_format) {
                $paddedNumber = str_pad($invitation->start_number, 3, '0', STR_PAD_LEFT);
                $letterNumber = str_replace('{NO}', $paddedNumber, $invitation->letter_number_format);
            }

            InvitationRecipient::create([
                'invitation_id' => $invitation->id,
                'name' => $request->recipient,
                'letter_number' => $letterNumber,
            ]);
        }

        return redirect()->route('invitations.show', $invitation->id)
            ->with('success', 'Undangan berhasil dibuat!');
    }

    public function show(Invitation $invitation)
    {
        $invitation->load('recipients');
        return view('invitations.show', compact('invitation'));
    }

    public function edit(Invitation $invitation)
    {
        return view('admin.invitations.edit', compact('invitation'));
    }

    public function update(Request $request, Invitation $invitation)
    {
        $validated = $request->validate([
            'letter_number_format' => 'nullable|string',
            'start_number'         => 'nullable|integer|min:1',
            'subject'              => 'required|string',
            'event_date'           => 'required|date',
            'location'             => 'required|string',
            'description'          => 'required|string',
            'footer'               => 'nullable|string',
            'signature_name'       => 'required|string|max:255',
            'signature_nip'        => 'nullable|string|max:255',
        ]);

        // Note: Letterhead, logo, and signature stay the same as when it was created, 
        // or we could refresh them from settings. The user asked for "fitur edit surat". 
        // Usually, editing updates the event details. We'll leave the logo/kop as is, 
        // or update them if the user changes settings. 
        // To be safe, we just update the validated fields.
        
        $invitation->update($validated);

        return redirect()->route('invitations.show', $invitation->id)
            ->with('success', 'Undangan berhasil diperbarui!');
    }

    public function printAll(Invitation $invitation)
    {
        $invitation->load('recipients');
        return view('invitations.print_all', compact('invitation'));
    }

    public function printSingle(Invitation $invitation, InvitationRecipient $recipient)
    {
        return view('invitations.print', compact('invitation', 'recipient'));
    }

    public function printAttendance(Invitation $invitation)
    {
        $invitation->load(['recipients' => function ($query) {
            $query->orderBy('name', 'asc');
        }]);
        return view('invitations.print_attendance', compact('invitation'));
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\RecipientTemplateExport, 'Template_Daftar_Penerima.xlsx');
    }

    public function scanner(Invitation $invitation)
    {
        return view('invitations.scanner', compact('invitation'));
    }

    public function markAttendance(Request $request, Invitation $invitation)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        $recipient = $invitation->recipients()->where('token', $request->token)->first();

        if (!$recipient) {
            return response()->json(['success' => false, 'message' => 'QR Code tidak valid untuk undangan ini!'], 404);
        }

        if ($recipient->attended_at) {
            return response()->json([
                'success' => false, 
                'message' => 'Tamu atas nama ' . $recipient->name . ' sudah tercatat hadir pada ' . $recipient->attended_at->format('H:i:s')
            ], 400);
        }

        $recipient->update(['attended_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Kehadiran berhasil dicatat!',
            'data' => [
                'name' => $recipient->name,
                'time' => $recipient->attended_at->format('H:i:s')
            ]
        ]);
    }
}
