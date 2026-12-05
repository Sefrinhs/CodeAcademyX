<?php
// app/Http/Controllers/PartnershipRequestController.php
namespace App\Http\Controllers;

use App\Models\PartnershipRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PartnershipRequestController extends Controller
{
    public function index(Request $req)
    {
        $q = PartnershipRequest::query()
            ->when($req->search, fn($s)=>$s->where(function($w) use($req){
                $w->where('applicant_name','like',"%{$req->search}%")
                  ->orWhere('company','like',"%{$req->search}%")
                  ->orWhere('contact','like',"%{$req->search}%");
            }))
            ->when($req->status, fn($s)=>$s->where('status',$req->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('partnerships.index', compact('q'));
    }

    public function create()
    {
        return view('partnerships.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'applicant_name'   => ['required','string','max:120'],
            'company'          => ['nullable','string','max:120'],
            'contact'          => ['required','string','max:120'],
            'partnership_type' => ['required', Rule::in(['sponsorship','distributor','reseller','co-branding','training','lainnya'])],
            'status'           => ['required', Rule::in(['pending','approved','rejected'])],
            'notes'            => ['nullable','string'],
            'proposal_file'    => ['nullable','file','mimes:pdf,doc,docx','max:5120'],
        ]);

        if ($request->hasFile('proposal_file')) {
            $data['proposal_file'] = $request->file('proposal_file')->store('proposals','public');
        }

        PartnershipRequest::create($data);
        return redirect()->route('partnerships.index')->with('ok','Pengajuan tersimpan.');
    }

    public function show(PartnershipRequest $partnership)
    {
        return view('partnerships.show', compact('partnership'));
    }

    public function edit(PartnershipRequest $partnership)
    {
        return view('partnerships.edit', compact('partnership'));
    }

    public function update(Request $request, PartnershipRequest $partnership)
    {
        $data = $request->validate([
            'applicant_name'   => ['required','string','max:120'],
            'company'          => ['nullable','string','max:120'],
            'contact'          => ['required','string','max:120'],
            'partnership_type' => ['required', Rule::in(['sponsorship','distributor','reseller','co-branding','training','lainnya'])],
            'status'           => ['required', Rule::in(['pending','approved','rejected'])],
            'notes'            => ['nullable','string'],
            'proposal_file'    => ['nullable','file','mimes:pdf,doc,docx','max:5120'],
        ]);

        if ($request->hasFile('proposal_file')) {
            if ($partnership->proposal_file) Storage::disk('public')->delete($partnership->proposal_file);
            $data['proposal_file'] = $request->file('proposal_file')->store('proposals','public');
        }

        $partnership->update($data);
        return redirect()->route('partnerships.index')->with('ok','Pengajuan diperbarui.');
    }

    public function destroy(PartnershipRequest $partnership)
    {
        if ($partnership->proposal_file) Storage::disk('public')->delete($partnership->proposal_file);
        $partnership->delete();
        return back()->with('ok','Pengajuan dihapus.');
    }

    public function download(PartnershipRequest $partnership)
    {
        abort_unless($partnership->proposal_file && Storage::disk('public')->exists($partnership->proposal_file), 404);
        return Storage::disk('public')->download($partnership->proposal_file);
    }
}
