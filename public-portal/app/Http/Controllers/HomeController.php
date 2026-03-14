<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Student;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch completed projects (status = 1) with relationships
        $projects = Project::where('status', '=', 1)
            ->with(['lecturer', 'projectStudent', 'uploads' => function($query) {
                $query->where('category', 7); // Category ID 7 is ABSTRACT
            }])
            ->paginate(10);
        return view('welcome', compact('projects'));
    }

    public function download($id)
    {
        $upload = \App\Models\Upload::findOrFail($id);
        
        // Construct the file path based on the main app's storage structure
        // From Student.php: $uploadDir = str_replace('/','', $upl['reg_no']).'/'.$upl['category_id'].'/';
        $reg_no = str_replace('/', '', $upload->project->projectStudent->reg_no);
        $category_id = $upload->category;
        $fileName = $upload->name;
        
        $filePath = base_path('../student/uploads/' . $reg_no . '/' . $category_id . '/' . $fileName);

        if (file_exists($filePath)) {
            return response()->download($filePath);
        }

        return redirect()->back()->with('error', 'File not found on server.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        if (isset($query) && !empty($query)){
            $projects = Project::where('status', '=', 1)
                ->where('title', 'LIKE','%'.$query.'%')
                ->with(['lecturer', 'projectStudent', 'uploads' => function($query) {
                    $query->where('category', 7);
                }])
                ->paginate(10);
            return view('welcome', compact('query', 'projects')); // Reuse welcome view for search results
        }

        return redirect()->route('index');
    }
}

