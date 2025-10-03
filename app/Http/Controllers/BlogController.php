<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Blog;
use Illuminate\Support\Facades\Session;

class BlogController extends Controller
{
    //

public function store(Request $request)
{
    if (!session()->has('user')) {
        return redirect('/login')->withErrors(['access' => 'You must log in to post a blog.']);
    }

    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:20240',
        'country' => 'required|string|max:100',
        'title' => 'required|string|max:150',
        'content' => 'required|string',
    ]);

    $imagePath = $request->file('image')->store('images', 'public');

    Blog::create([
        'image' => $imagePath,
        'country' => $request->country,
        'title' => $request->title,
        'content' => $request->content,
        'user_id' => session('user')->id,  // get user ID from session
    ]);

    return redirect('/')->with('success', 'Blog posted!');
}
public function index()
{
   $blogs = Blog::with('user')->latest()->paginate(6); // ✅ fixed
    return view('homepage', compact('blogs'));
}

public function showHomePage(){
    $blogs = Blog::with('user')->latest()->get();
    return view('homepage', compact('blogs'));
}

public function profile(Request $request)
{
    $user = session('user'); // or $request->session()->get('user');

    if (!$user) {
        return redirect()->route('login');
    }

    $blogs = Blog::with('user')
        ->where('user_id', $user->id)   // ✅ use session user id
        ->latest()
        ->paginate(6);

    return view('profile', compact('blogs'));
}



public function like($id)
{
    $user = session('user'); // ✅ instead of auth()->user()

    if (!$user) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    $blog = Blog::findOrFail($id);

    // Manual like toggle using pivot table
    $alreadyLiked = \DB::table('likes')
        ->where('blog_id', $blog->id)
        ->where('user_id', $user->id)
        ->first();

    if ($alreadyLiked) {
        \DB::table('likes')
            ->where('blog_id', $blog->id)
            ->where('user_id', $user->id)
            ->delete();
        return response()->json(['status' => 'unliked']);
    } else {
        \DB::table('likes')->insert([
            'blog_id' => $blog->id,
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return response()->json(['status' => 'liked']);
    }
}


    public function unlike($id)
    {
        auth()->user()->likedBlogs()->detach($id);
        return back();
    }

  public function save($id)
{
    $user = session('user'); // ✅ DO NOT use auth()->user()

    if (!$user) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }

    $blog = Blog::findOrFail($id);

    $alreadySaved = \DB::table('saves')
        ->where('blog_id', $blog->id)
        ->where('user_id', $user->id)
        ->first();

    if ($alreadySaved) {
        \DB::table('saves')
            ->where('blog_id', $blog->id)
            ->where('user_id', $user->id)
            ->delete();

        return response()->json(['status' => 'unsaved']);
    } else {
        \DB::table('saves')->insert([
            'blog_id' => $blog->id,
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'saved']);
    }
}



public function mostLiked()
{
    if (!session()->has('user')) {
        return redirect('/login')->withErrors(['access' => 'Please log in to view popular blogs.']);
    }

    $blogs = Blog::with('user')
        ->withCount('likes')
        ->orderByDesc('likes_count')
        ->paginate(6);

    return view('mostliked', compact('blogs'));
}

}
