<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Import Model Post

class BlogController extends Controller
{
    /**
     * Menampilkan halaman Home (Welcome) dengan data Franchise dari Model Post.
     */
    public function home()
    {
        // Mengambil data dari Model Post
        $franchise_data = Post::getAllFranchiseData();

        // Data tambahan
        $nama_programmer = "Nama Programmer 1 dan Nim";
        $group_name = "Group";
        $total_franchise = count($franchise_data);

        return view('home', [
            'nama_programmer' => $nama_programmer,
            'group_name' => $group_name,
            'franchise_data' => $franchise_data,
            'total_franchise' => $total_franchise
        ]);
    }

    /**
     * Menampilkan halaman About Us dengan data Programmer dari Model Post.
     */
    public function about()
    {
        // Mengambil data dari Model Post
        $data_programmer = Post::getProgrammerData();

        return view('about', compact('data_programmer'));
    }
}
