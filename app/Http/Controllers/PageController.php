<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        return redirect()->route('dashboard', ['username' => $request->username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan()
    {
        $items = [
            ['id' => 1, 'nama' => 'Laptop ASUS TUF', 'kategori' => 'Elektronik', 'stok' => 5, 'harga' => 15000000],
            ['id' => 2, 'nama' => 'Headset Logitech', 'kategori' => 'Elektronik', 'stok' => 10, 'harga' => 450000],
            ['id' => 3, 'nama' => 'Monitor Samsung 24"', 'kategori' => 'Elektronik', 'stok' => 4, 'harga' => 2100000],
            ['id' => 4, 'nama' => 'Keyboard Mechanical Rexus', 'kategori' => 'Elektronik', 'stok' => 8, 'harga' => 550000],
            ['id' => 5, 'nama' => 'Mouse Wireless Logitech M331', 'kategori' => 'Elektronik', 'stok' => 12, 'harga' => 350000],
            ['id' => 6, 'nama' => 'Smartphone Xiaomi Redmi Note 13', 'kategori' => 'Elektronik', 'stok' => 6, 'harga' => 3299000],
            ['id' => 7, 'nama' => 'Smart TV LG 43 inch', 'kategori' => 'Elektronik', 'stok' => 3, 'harga' => 4899000],
            ['id' => 8, 'nama' => 'Speaker Bluetooth JBL Go 3', 'kategori' => 'Elektronik', 'stok' => 9, 'harga' => 799000],
            ['id' => 9, 'nama' => 'Kamera Canon EOS M50', 'kategori' => 'Elektronik', 'stok' => 2, 'harga' => 9500000],
            ['id' => 10, 'nama' => 'Printer Epson L3210', 'kategori' => 'Elektronik', 'stok' => 7, 'harga' => 2100000],
        ];

        return view('pengelolaan', compact('items'));
    }

   public function profile(Request $request)
   {
    $username = $request->query('username'); 

    $profile = [
        'status' => 'Aktif',
        'telepon' => '0812-0000-0000',
        'usia' => 20,
        'bergabung' => '2025',
    ];

    return view('profile', compact('profile', 'username'));
    }
}