<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Post;

class HomeController extends Controller
{
    public function index(){
        $posts = PostController::all()->take(6);
        return view('home')->with('posts',$posts);
    }
    public function search(Request $req){
        return redirect()->route('posts.view.search',$req->search);
    }
    public function blog(Request $req){
        $category = Category::where('name', '=', 'blogs')->first();
        
        if (!$category) {
            // If blogs category doesn't exist, show all posts or handle gracefully
            $posts = Post::with('category', 'user')
                ->orderBy('id', 'desc')
                ->paginate(5);
        } else {
            $posts = Post::with('category', 'user')
                ->where('fr_category_id', '=', $category->id)
                ->orderBy('id', 'desc')
                ->paginate(5);
        }

        return view('blog')->with('posts',$posts);
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }

    public function faq()
    {
        return view('faq');
    }

    public function notifications()
    {
        $notifs = \App\Models\Notification::with('userNotifier', 'user')
            ->where('fr_notifier_user_id', session()->get('id'))
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('notifications.index')->with('notifs', $notifs);
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required'
        ]);

        // Here you would normally save to DB or send email
        // For now we'll just return with a success message
        return back()->with('msg', 'Thank you for contacting us! We will get back to you soon.');
    }
}
