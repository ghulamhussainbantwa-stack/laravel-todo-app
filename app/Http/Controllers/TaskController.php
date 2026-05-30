<?php
namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Saare tasks dikhane ke liye
    public function index() {
        $tasks = Task::all(); // Model se database ka data uthaya
        return view('tasks', compact('tasks')); // View ko data bhej diya
    }

    // Naya task add karne ke liye  
    public function store(Request $request) {
        Task::create(['title' => $request->title]); // Model ne database mein save kar diya
        return redirect('/'); // Wapis home page pe bhej diya
    }
};