<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    private function filtered(Request $request)
    {
        return Enquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when(trim((string) $request->q), function ($q, $s) {
                $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%")->orWhere('city', 'like', "%$s%"));
            })
            ->latest();
    }

    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'items' => $this->filtered($request)->paginate(20)->withQueryString(),
            'counts' => Enquiry::selectRaw('status, COUNT(*) c')->groupBy('status')->pluck('c', 'status'),
            'total' => Enquiry::count(),
        ]);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', ['e' => $enquiry]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate([
            'status' => 'required|in:'.implode(',', array_keys(Enquiry::STATUSES)),
            'notes' => 'nullable|string|max:5000',
        ]));

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function export(Request $request)
    {
        $rows = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['ID', 'Date', 'Name', 'Phone', 'Email', 'Event Type', 'Event Date', 'City', 'Budget', 'Message', 'Status', 'Notes', 'Source']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->id, $r->created_at->format('Y-m-d H:i'), $r->name, $r->phone, $r->email, $r->event_type,
                    $r->event_date?->format('Y-m-d'), $r->city, $r->budget, $r->message, $r->status, $r->notes, $r->source]);
            }
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
