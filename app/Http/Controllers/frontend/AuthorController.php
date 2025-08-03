<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Post;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    //
    public function index($id)
    {
        $author = Admin::findOrFail($id);

        if ($author->id == 1) {
            abort(404);
        }

        $authorPosts = Post::where('status', 'public')
            ->where('admin_id', $author->id)
            ->latest()
            ->paginate(12);

        $roles = $author->getRoleNames();
        $nameRoles = '';
        foreach ($roles as $role) {
            if ($nameRoles == '') {
                $nameRoles .= $role;
                continue;
            }
            $nameRoles .= ' - ' . $role;

        }

        return view('frontend.author', compact('author', 'authorPosts', 'nameRoles'));
    }
}
