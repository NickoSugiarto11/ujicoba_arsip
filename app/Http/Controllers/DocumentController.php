<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $query = Document::with('category','uploader')->orderBy('created_at','desc');

        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('title','like','%'.$keyword.'%')
                  ->orWhere('summary','like','%'.$keyword.'%')
                  ->orWhere('tags','like','%'.$keyword.'%');
            });
        }

        $documents = $query->paginate(10)->withQueryString();
        return view('documents.index', compact('documents','keyword'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'file'=>'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'category_id'=>'required|exists:categories,id',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $newName = time().'_'.Str::random(8).'_'.preg_replace('/[^A-Za-z0-9.\-_]/','', $originalName);

        $path = $file->storeAs('documents', $newName, 'public');

        $document = Document::create([
            'title'=>$request->title,
            'filename'=>$newName,
            'original_filename'=>$originalName,
            'category_id'=>$request->category_id,
            'doc_number'=>$request->doc_number,
            'sender'=>$request->sender,
            'recipient'=>$request->recipient,
            'doc_date'=>$request->doc_date,
            'summary'=>$request->summary,
            'tags'=>$request->tags,
            'uploaded_by'=>auth()->id()
        ]);

        return redirect()->route('documents.index')->with('success','Dokumen berhasil diupload');
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function download(Document $document)
    {
        $path = storage_path('app/public/documents/'.$document->filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $document->original_filename);
    }

    public function destroy(Document $document)
    {
        if(auth()->user()->role !== 'admin') {
            abort(403);
        }
        Storage::disk('public')->delete('documents/'.$document->filename);
        $document->delete();
        return redirect()->route('documents.index')->with('success','Dokumen dihapus');
    }
}
