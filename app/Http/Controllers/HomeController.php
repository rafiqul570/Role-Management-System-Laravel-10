<?php

namespace App\Http\Controllers;

use App\Http\Controllers\appointmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{

    public function index(){                                    
        $categories = Category::all();
        $posts = Post::all();
        return view('home', compact('categories', 'posts'));
        }



    public function project_details(){

        return view('frontend.projects.show');
    }
    
}

