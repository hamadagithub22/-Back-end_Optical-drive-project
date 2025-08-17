<?php

namespace App\Http\Controllers;

use App\Models\Drive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;



class DriveController extends Controller implements HasMiddleware
{
    /**
     * Middleware
     */
   public static function middleware(): array
    {
        return [
            new Middleware('teacher', except: ['index']),
        ];
    }

    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $drives = Drive::with('user');
        $drives = Drive::with('user')->where('status','public')->get();
        // return $drives;

        return view('drive.index', compact('drives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('drive.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $max_size = 5 * 1024;
        $request->validate([
            'title'=>'required|string|min:3|max:50',
            'description'=>'required|string|min:3',
            'file'=>"required|file|max:$max_size|mimes:,pdf,docx,jpg,pdf,mp4,png "

        ]);
        $file=$request->file('file');
        $file_name = "drive.com_"  . time() . rand(1, 2000) . '.' . $file->extension();
        $file_type= $file->extension();
       Drive::create([
          'title'       => $request->title,
          'description' => $request->description,
         'file_name'   => $file_name,         // استخدم المتغير
         'file_type'   => $file_type,         // استخدم المتغير
          'user_id'     => Auth::user()->id
]);

        $location=public_path('drives');
        $file->move($location, $file_name);
        return redirect()->back()->with('success',"file has been uploaded successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(Drive $drive)
    {
          if($drive->status == 'private' && $drive->user_id != Auth::user()->id){
            return redirect()->route('drive.index')->with('fail', "you don't 'have permission to preview the file");

        }
         $drive->load('user:id,name');
        return view('drive.show',compact('drive'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Drive $drive)
    {
        if($drive->user_id != Auth::user()->id){
            return redirect()->route('drive.index')->with('fail', "you don't 'have permission to edit");
        }
        return view('drive.edit',compact('drive'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Drive $drive)
    {
          $max_size = 5 * 1024;
        $request->validate([
            'title'=>'required|string|min:3|max:50',
            'description'=>'required|string|min:3',
            'file'=>"nullable|file|max:$max_size|mimes:,pdf,docx,jpg,pdf,mp4,png "

        ]);

        $file=$request->file('file');
        if($file){
            $old_file=$drive->file_name;
             $file_name = "drive.com_"  . time() . rand(1, 2000) . '.' . $file->extension();
            $file_type= $file->extension();
           $drive->update([
          'title'       => $request->title,
          'description' => $request->description,
         'file_name'   => $file_name,         // استخدم المتغير
         'file_type'   => $file_type,         // استخدم المتغير

]);

        $location=public_path('drives');
        $file->move($location, $file_name);
         unlink(public_path('drives\\'.$old_file));
        }else{
                  $drive->update([
          'title'       => $request->title,
          'description' => $request->description,


]);

        }
        return redirect()->route('drive.index')->with('success','file has been updaed successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Drive $drive)
    {

        if($drive->user_id != Auth::user()->id){
            return redirect()->route('drive.index')->with('fail', "you don't 'have permission to delete");
        }
        $file=$drive->file_name;
        $drive->delete();
        unlink(public_path('drives\\'.$file));
        return redirect()->back()->with('success','file has been deleted succeessfully');
    }

    // دي داله جديدة من عندنا نهنااي مش من الدوال الاساسية الموجودة
    public function personalFiles(){
        // $drives = Drive::where('user_id', auth()->user()->id)->get();

        $drives = Drive::where('user_id', Auth::user()->id)->get();
        return view('drive.personalFiles', compact('drives'));

    }
    // دالة جديدة
    public function status(Drive $drive){
        if($drive->status == 'public'){
            $drive->status = 'private';
        }else{
            $drive->status = 'public';
        }
        $drive->save();
        return redirect()->back()->with('success',"$drive->title's status has been changed to ' $drive->status' successfully ");

    }
    // داله جديدة للتحميل
    public function download(Drive $drive){
        if($drive->status == 'private' && $drive->user_id != Auth::user()->id){
            return redirect()->route('drive.index')->with('fail', "you don't 'have permission to download the file");

        }
        $file = public_path('drives\\') . $drive->file_name;
        return response()->download($file);


    }
}





