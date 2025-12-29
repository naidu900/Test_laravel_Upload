<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
//use Illuminate\Contracts\Filesystem\Filesystem;

class UploadController extends Controller
{
    public function upload(){
       return view('test_upload.product');
    }


    //&manual FILE UPLOAD WITHOUT SPATIE MEDIA LIBRARY
// public function store(Request $request)
// {
//     $request->validate([
//         'name'        => 'required|string|max:255',
//         'description' => 'nullable|string',
//         'file'        => 'required|file|mimes:jpg,png,pdf,docx|max:2048',
//     ]);

//     $data = new Product();
//     // File upload
//     $file = $request->file('file');
//     $filename = time() . '.' . $file->getClientOriginalExtension();
//     // $file->storeAs('uploads', $filename, 'public');
//     $file->addMedia($request->file('file'))->toMediaCollection();


//     // Save data
//     $data->name = $request->name;
//     $data->description = $request->description;
//     $data->file = $filename;   //  missing line
//     $data->save();             //  was $date->save()

//     return redirect('show')->with('success', 'File uploaded successfully');
// }

//^USING SPATE MEDIA LIBRARY
public function store(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string',
       // 'file'        => 'required|file|mimes:jpg,png,pdf,docx|max:2048',
    ]);

    // Save product
    $product = Product::create([
        'name'        => $request->name,
        'description' => $request->description,
    ]);

    // Attach file using Spatie
    $product
        ->addMedia($request->file('file'))
        ->toMediaCollection('files'); // collection name

    return redirect('show')
        ->with('success', 'File uploaded successfully');
}


public function show(){
    $data=Product::all();
    return view('test_upload.showProduct',compact('data'));
}

//&manual DOWNLOAD WITHOUT SPATIE MEDIA LIBRARY
// public function downloadFile($file)
// {
//     $path = 'uploads/' . $file;

//     if (!Storage::disk('public')->exists($path)) {
//         abort(404, 'File not found');
//     }

//     return Storage::disk('public')->download($path);
// }


//^DOWNLOAD USING SPATIE MEDIA LIBRARY

public function download(Media $media)
{
    return response()->download($media->getPath(), $media->file_name);
}

}
